"""End-to-end recovery HTTP + TLS SMTP fixture. No real emails or production DB."""
import email
import email.policy
import html
import http.cookiejar
import os
from pathlib import Path
import re
import socket
import socketserver
import ssl
import subprocess
import tempfile
import threading
import time
import urllib.error
import urllib.parse
import urllib.request

ROOT = Path(__file__).resolve().parents[1]
assert os.environ.get("DB_NAME") == "devin_recovery_ci"
assert os.environ.get("DB_HOST") == "127.0.0.1"
assert not (ROOT / ".env").exists(), "Run only in a disposable checkout"
MESSAGES = []

class SMTP(socketserver.StreamRequestHandler):
    def reply(self, text):
        self.wfile.write((text + "\r\n").encode("ascii"))
        self.wfile.flush()

    def handle(self):
        self.reply("220 localhost fixture SMTP")
        auth = 0
        data = None
        while True:
            raw = self.rfile.readline()
            if not raw:
                return
            if data is not None:
                if raw == b".\r\n":
                    MESSAGES.append(email.message_from_bytes(b"".join(data), policy=email.policy.default))
                    data = None
                    self.reply("250 queued in fixture")
                else:
                    data.append(raw[1:] if raw.startswith(b"..") else raw)
                continue
            cmd = raw.decode("ascii", errors="replace").strip().upper()
            if auth == 1:
                auth = 2
                self.reply("334 UGFzc3dvcmQ6")
            elif auth == 2:
                auth = 0
                self.reply("235 authentication successful")
            elif cmd.startswith(("EHLO ", "HELO ")):
                self.reply("250-localhost")
                self.reply("250 AUTH LOGIN")
            elif cmd.startswith("AUTH LOGIN"):
                auth = 2 if len(cmd.split()) > 2 else 1
                self.reply("334 UGFzc3dvcmQ6" if auth == 2 else "334 VXNlcm5hbWU6")
            elif cmd.startswith(("MAIL FROM:", "RCPT TO:", "RSET", "NOOP")):
                self.reply("250 OK")
            elif cmd == "DATA":
                data = []
                self.reply("354 End data with dot")
            elif cmd == "QUIT":
                self.reply("221 bye")
                return
            else:
                self.reply("500 unsupported fixture command")

class TLS_SMTP(socketserver.ThreadingTCPServer):
    daemon_threads = True
    def get_request(self):
        sock, addr = super().get_request()
        return self.context.wrap_socket(sock, server_side=True), addr

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None

def http_client():
    jar = http.cookiejar.CookieJar()
    return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar), NoRedirect()), jar

def request(client, url, data=None):
    body = urllib.parse.urlencode(data).encode() if data is not None else None
    try:
        response = client.open(urllib.request.Request(url, data=body), timeout=15)
    except urllib.error.HTTPError as exc:
        response = exc
    with response:
        return response.status, response.headers, response.read().decode("utf-8", errors="replace")

def form(client, url):
    status, _, body = request(client, url)
    assert status == 200, "Expected form"
    match = re.search(r'name="csrf_token"\s+value="([^"]+)"', body)
    assert match, "Missing CSRF"
    return html.unescape(match.group(1))

def redirect(result, filename):
    status, headers, _ = result
    assert status in (302,303) and headers["Location"].split("/")[-1] == filename, "Unexpected redirect: " + str(headers["Location"])

def main():
    # Seed only the CI database. Existing account names are never used.
    subprocess.run(["php", "-r", """
require 'php/config/database.php';
$db=getDatabaseConnection();
foreach (['pessoa'=>'id_pessoa','empresa'=>'id_empresa','administrador'=>'id_administrador'] as $table=>$id) {
    $db->query("CREATE TABLE $table ($id INT PRIMARY KEY,nome VARCHAR(100),email VARCHAR(190),senha_hash VARCHAR(255),token_recuperacao VARCHAR(64) NULL,token_expiracao DATETIME NULL)");
    if ($table === 'administrador') continue;
    $name='Fixture '.$table;
    $email=$table.'@example.test';
    $hash=password_hash('OldFixture!123',PASSWORD_DEFAULT);
    $stmt=$db->prepare("INSERT INTO $table ($id,nome,email,senha_hash) VALUES (1,?,?,?)");
    $stmt->bind_param('sss',$name,$email,$hash);$stmt->execute();
}
"""], cwd=ROOT, check=True)
    with tempfile.TemporaryDirectory() as directory:
        tmp = Path(directory)
        cert, key = tmp / "cert.pem", tmp / "key.pem"
        subprocess.run(["openssl","req","-x509","-newkey","rsa:2048","-nodes","-days","1","-subj","/CN=localhost",
                        "-addext","subjectAltName=DNS:localhost,IP:127.0.0.1","-keyout",str(key),"-out",str(cert)],
                       check=True,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
        smtp = TLS_SMTP(("127.0.0.1",0), SMTP)
        smtp.context = ssl.SSLContext(ssl.PROTOCOL_TLS_SERVER)
        smtp.context.load_cert_chain(cert,key)
        thread = threading.Thread(target=smtp.serve_forever, daemon=True)
        thread.start()
        with socket.socket() as s:
            s.bind(("127.0.0.1",0))
            port=s.getsockname()[1]
        base=f"http://127.0.0.1:{port}"
        # Use a test router for the dashboard's first authentication boundary;
        # all recovery pages and processar.php run unchanged from the checkout.
        router=tmp/"router.php"
        router.write_text("""<?php
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if ($path==='/php/pessoa.php' || $path==='/php/empresa.php') {
    require '""" + str(ROOT) + """/php/middlewares/auth.php';
    $role=$path==='/php/pessoa.php'?'pessoa':'empresa';
    $user=requireWebAuth($role);
    header('Content-Type: application/json');
    echo json_encode(['role'=>$user['tipo'],'id'=>$user['id'],
        'success'=>$_SESSION['sucesso_login']??null,
        'auth_time'=>$_SESSION['auth_time']??0,'last_activity'=>$_SESSION['last_activity']??0,
        'recovery_left'=>isset($_SESSION['recuperacao_verificada']) || isset($_SESSION['codigo_recuperacao_hash']),
        'jwt'=>authUser()['tipo']??null]);
    return true;
}
return false;
""")
        env=dict(os.environ, APP_URL=base, APP_ENV="development", DEVIN_SMTP_HOST="127.0.0.1",
                 DEVIN_SMTP_PORT=str(smtp.server_address[1]), DEVIN_SMTP_ENCRYPTION="ssl",
                 DEVIN_SMTP_USERNAME="smtp@example.test", DEVIN_SMTP_PASSWORD="fixture-only",
                 DEVIN_SMTP_FROM_EMAIL="smtp@example.test", DEVIN_LGPD_AUDIT_ENABLED="0")
        with open(tmp/"php.log","w+") as log:
            server=subprocess.Popen(["php","-d","openssl.cafile="+str(cert),"-S",f"127.0.0.1:{port}","-t",str(ROOT),str(router)],cwd=ROOT,env=env,stdout=log,stderr=log)
            try:
                for _ in range(60):
                    try:
                        with socket.create_connection(("127.0.0.1",port),timeout=.2):
                            break
                    except OSError:
                        time.sleep(.1)
                import json
                for role in ("pessoa","empresa"):
                    client, jar=http_client()
                    csrf=form(client,base+"/php/recuperacao.php")
                    sid_before=next(c.value for c in jar if c.name=="PHPSESSID")
                    count=len(MESSAGES)
                    redirect(request(client,base+"/php/processar.php",{"acao":"solicitar_recuperacao","csrf_token":csrf,"email":role+"@example.test"}),"codigo-senha.php")
                    assert len(MESSAGES)==count+1, "Recovery email not delivered to TLS SMTP fixture"
                    mail=MESSAGES[-1]
                    assert role+"@example.test" in str(mail["To"])
                    code_body=mail.get_body(preferencelist=("html",)).get_content()
                    match=re.search(r">\s*([A-Z0-9]{3}) ([A-Z0-9]{3})\s*</span>",code_body)
                    assert match, "Recovery code absent in fixture email"
                    code="".join(match.groups())
                    csrf=form(client,base+"/php/codigo-senha.php")
                    redirect(request(client,base+"/php/processar.php",{"acao":"validar_codigo","csrf_token":csrf,"codigo":code}),"redefinir.php")
                    # The used code cannot be accepted a second time.
                    redirect(request(client,base+"/php/processar.php",{"acao":"validar_codigo","csrf_token":csrf,"codigo":code}),"codigo-senha.php")
                    csrf=form(client,base+"/php/redefinir.php")
                    new_password="NewFixture!456"
                    payload={"acao":"redefinir_senha","csrf_token":csrf,"nova_senha":new_password,"confirmar_senha":new_password}
                    redirect(request(client,base+"/php/processar.php",payload),role+".php")
                    assert len(MESSAGES)==count+2, "Password notice not delivered"
                    assert next(c.value for c in jar if c.name=="PHPSESSID")!=sid_before, "Session ID did not rotate"
                    assert any(c.name=="devin_token" for c in jar), "Missing login JWT"
                    status,_,body=request(client,base+"/php/"+role+".php")
                    assert status==200, "First protected access failed"
                    state=json.loads(body)
                    assert state["role"]==role and state["id"]==1 and state["jwt"]==role
                    assert state["success"]=="Senha alterada com sucesso."
                    assert 0<=time.time()-state["auth_time"]<60 and 0<=time.time()-state["last_activity"]<60
                    assert not state["recovery_left"]
                    redirect(request(client,base+"/php/processar.php",payload),"recuperacao.php")
                    fresh,_=http_client()
                    login_csrf=form(fresh,base+"/php/login.php")
                    redirect(request(fresh,base+"/php/login.php",{"email":role+"@example.test","senha":new_password,"csrf_token":login_csrf}),role+".php")
                    assert request(fresh,base+"/php/"+role+".php")[0]==200
                    print(role+": recovery TLS SMTP, code single-use, new password, rotated session, JWT and first protected access OK",flush=True)
            finally:
                server.terminate()
                server.wait(timeout=10)
                smtp.shutdown()
                smtp.server_close()

if __name__=="__main__":
    main()
