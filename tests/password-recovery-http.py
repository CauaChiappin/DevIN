"""End-to-end recovery HTTP + TLS SMTP fixture. No real emails or production DB.""" # Inicia ou encerra bloco de texto/documentação literal Python.
import email # Importa módulo, nome ou função que será utilizado neste script Python.
import email.policy # Importa módulo, nome ou função que será utilizado neste script Python.
import html # Importa módulo, nome ou função que será utilizado neste script Python.
import http.cookiejar # Importa módulo, nome ou função que será utilizado neste script Python.
import os # Importa módulo, nome ou função que será utilizado neste script Python.
from pathlib import Path # Importa módulo, nome ou função que será utilizado neste script Python.
import re # Importa módulo, nome ou função que será utilizado neste script Python.
import socket # Importa módulo, nome ou função que será utilizado neste script Python.
import socketserver # Importa módulo, nome ou função que será utilizado neste script Python.
import ssl # Importa módulo, nome ou função que será utilizado neste script Python.
import subprocess # Importa módulo, nome ou função que será utilizado neste script Python.
import tempfile # Importa módulo, nome ou função que será utilizado neste script Python.
import threading # Importa módulo, nome ou função que será utilizado neste script Python.
import time # Importa módulo, nome ou função que será utilizado neste script Python.
import urllib.error # Importa módulo, nome ou função que será utilizado neste script Python.
import urllib.parse # Importa módulo, nome ou função que será utilizado neste script Python.
import urllib.request # Importa módulo, nome ou função que será utilizado neste script Python.

ROOT = Path(__file__).resolve().parents[1] # Atribui resultado à variável Python ROOT.
assert os.environ.get("DB_NAME") == "devin_recovery_ci" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
assert os.environ.get("DB_HOST") == "127.0.0.1" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
assert not (ROOT / ".env").exists(), "Run only in a disposable checkout" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
MESSAGES = [] # Atribui resultado à variável Python MESSAGES.

class SMTP(socketserver.StreamRequestHandler): # Declara classe Python SMTP.
    def reply(self, text): # Declara função Python reply, com seus argumentos e lógica.
        self.wfile.write((text + "\r\n").encode("ascii")) # Continua expressão ou bloco Python pertencente a função reply.
        self.wfile.flush() # Continua expressão ou bloco Python pertencente a função reply.

    def handle(self): # Declara função Python handle, com seus argumentos e lógica.
        self.reply("220 localhost fixture SMTP") # Continua expressão ou bloco Python pertencente a função handle.
        auth = 0 # Atribui resultado à variável Python auth.
        data = None # Atribui resultado à variável Python data.
        while True: # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
            raw = self.rfile.readline() # Atribui resultado à variável Python raw.
            if not raw: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                return # Entrega resultado ou encerra a função Python.
            if data is not None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                if raw == b".\r\n": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    MESSAGES.append(email.message_from_bytes(b"".join(data), policy=email.policy.default)) # Continua expressão ou bloco Python pertencente a função handle.
                    data = None # Atribui resultado à variável Python data.
                    self.reply("250 queued in fixture") # Continua expressão ou bloco Python pertencente a função handle.
                else: # Define o caminho alternativo de uma condição anterior.
                    data.append(raw[1:] if raw.startswith(b"..") else raw) # Continua expressão ou bloco Python pertencente a função handle.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            cmd = raw.decode("ascii", errors="replace").strip().upper() # Atribui resultado à variável Python cmd.
            if auth == 1: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                auth = 2 # Atribui resultado à variável Python auth.
                self.reply("334 UGFzc3dvcmQ6") # Continua expressão ou bloco Python pertencente a função handle.
            elif auth == 2: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                auth = 0 # Atribui resultado à variável Python auth.
                self.reply("235 authentication successful") # Continua expressão ou bloco Python pertencente a função handle.
            elif cmd.startswith(("EHLO ", "HELO ")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                self.reply("250-localhost") # Continua expressão ou bloco Python pertencente a função handle.
                self.reply("250 AUTH LOGIN") # Continua expressão ou bloco Python pertencente a função handle.
            elif cmd.startswith("AUTH LOGIN"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                auth = 2 if len(cmd.split()) > 2 else 1 # Atribui resultado à variável Python auth.
                self.reply("334 UGFzc3dvcmQ6" if auth == 2 else "334 VXNlcm5hbWU6") # Continua expressão ou bloco Python pertencente a função handle.
            elif cmd.startswith(("MAIL FROM:", "RCPT TO:", "RSET", "NOOP")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                self.reply("250 OK") # Continua expressão ou bloco Python pertencente a função handle.
            elif cmd == "DATA": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                data = [] # Atribui resultado à variável Python data.
                self.reply("354 End data with dot") # Continua expressão ou bloco Python pertencente a função handle.
            elif cmd == "QUIT": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                self.reply("221 bye") # Continua expressão ou bloco Python pertencente a função handle.
                return # Entrega resultado ou encerra a função Python.
            else: # Define o caminho alternativo de uma condição anterior.
                self.reply("500 unsupported fixture command") # Continua expressão ou bloco Python pertencente a função handle.

class TLS_SMTP(socketserver.ThreadingTCPServer): # Declara classe Python TLS_SMTP.
    daemon_threads = True # Atribui resultado à variável Python daemon_threads.
    def get_request(self): # Declara função Python get_request, com seus argumentos e lógica.
        sock, addr = super().get_request() # Continua expressão ou bloco Python pertencente a função get_request.
        return self.context.wrap_socket(sock, server_side=True), addr # Entrega resultado ou encerra a função Python.

class NoRedirect(urllib.request.HTTPRedirectHandler): # Declara classe Python NoRedirect.
    def redirect_request(self, *args, **kwargs): # Declara função Python redirect_request, com seus argumentos e lógica.
        return None # Entrega resultado ou encerra a função Python.

def http_client(): # Declara função Python http_client, com seus argumentos e lógica.
    jar = http.cookiejar.CookieJar() # Atribui resultado à variável Python jar.
    return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar), NoRedirect()), jar # Entrega resultado ou encerra a função Python.

def request(client, url, data=None): # Declara função Python request, com seus argumentos e lógica.
    body = urllib.parse.urlencode(data).encode() if data is not None else None # Atribui resultado à variável Python body.
    try: # Inicia bloco Python que pode gerar uma exceção.
        response = client.open(urllib.request.Request(url, data=body), timeout=15) # Atribui resultado à variável Python response.
    except urllib.error.HTTPError as exc: # Captura exceção para tratamento de falhas do bloco anterior.
        response = exc # Atribui resultado à variável Python response.
    with response: # Abre contexto que administra um recurso durante o bloco.
        return response.status, response.headers, response.read().decode("utf-8", errors="replace") # Entrega resultado ou encerra a função Python.

def form(client, url): # Declara função Python form, com seus argumentos e lógica.
    status, _, body = request(client, url) # Continua expressão ou bloco Python pertencente a função form.
    assert status == 200, "Expected form" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
    match = re.search(r'name="csrf_token"\s+value="([^"]+)"', body) # Atribui resultado à variável Python match.
    assert match, "Missing CSRF" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
    return html.unescape(match.group(1)) # Entrega resultado ou encerra a função Python.

def redirect(result, filename): # Declara função Python redirect, com seus argumentos e lógica.
    status, headers, _ = result # Continua expressão ou bloco Python pertencente a função redirect.
    assert status in (302,303) and headers["Location"].split("/")[-1] == filename, "Unexpected redirect: " + str(headers["Location"]) # Verifica condição obrigatória; caso falhe, dispara AssertionError.

def main(): # Declara função Python main, com seus argumentos e lógica.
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
    with tempfile.TemporaryDirectory() as directory: # Abre contexto que administra um recurso durante o bloco.
        tmp = Path(directory) # Atribui resultado à variável Python tmp.
        cert, key = tmp / "cert.pem", tmp / "key.pem" # Continua expressão ou bloco Python pertencente a função main.
        subprocess.run(["openssl","req","-x509","-newkey","rsa:2048","-nodes","-days","1","-subj","/CN=localhost", # Invoca utilitário de execução de comandos do sistema por subprocesso.
                        "-addext","subjectAltName=DNS:localhost,IP:127.0.0.1","-keyout",str(key),"-out",str(cert)], # Continua expressão ou bloco Python pertencente a função main.
                       check=True,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL) # Atribui resultado à variável Python check.
        smtp = TLS_SMTP(("127.0.0.1",0), SMTP) # Atribui resultado à variável Python smtp.
        smtp.context = ssl.SSLContext(ssl.PROTOCOL_TLS_SERVER) # Continua expressão ou bloco Python pertencente a função main.
        smtp.context.load_cert_chain(cert,key) # Continua expressão ou bloco Python pertencente a função main.
        thread = threading.Thread(target=smtp.serve_forever, daemon=True) # Atribui resultado à variável Python thread.
        thread.start() # Continua expressão ou bloco Python pertencente a função main.
        with socket.socket() as s: # Abre contexto que administra um recurso durante o bloco.
            s.bind(("127.0.0.1",0)) # Continua expressão ou bloco Python pertencente a função main.
            port=s.getsockname()[1] # Atribui resultado à variável Python port.
        base=f"http://127.0.0.1:{port}" # Atribui resultado à variável Python base.
        # Use a test router for the dashboard's first authentication boundary;
        # all recovery pages and processar.php run unchanged from the checkout.
        router=tmp/"router.php" # Atribui resultado à variável Python router.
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
        env=dict(os.environ, APP_URL=base, APP_ENV="development", DEVIN_SMTP_HOST="127.0.0.1", # Atribui resultado à variável Python env.
                 DEVIN_SMTP_PORT=str(smtp.server_address[1]), DEVIN_SMTP_ENCRYPTION="ssl", # Atribui resultado à variável Python DEVIN_SMTP_PORT.
                 DEVIN_SMTP_USERNAME="smtp@example.test", DEVIN_SMTP_PASSWORD="fixture-only", # Atribui resultado à variável Python DEVIN_SMTP_USERNAME.
                 DEVIN_SMTP_FROM_EMAIL="smtp@example.test", DEVIN_LGPD_AUDIT_ENABLED="0") # Atribui resultado à variável Python DEVIN_SMTP_FROM_EMAIL.
        with open(tmp/"php.log","w+") as log: # Abre contexto que administra um recurso durante o bloco.
            server=subprocess.Popen(["php","-d","openssl.cafile="+str(cert),"-S",f"127.0.0.1:{port}","-t",str(ROOT),str(router)],cwd=ROOT,env=env,stdout=log,stderr=log) # Atribui resultado à variável Python server.
            try: # Inicia bloco Python que pode gerar uma exceção.
                for _ in range(60): # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
                    try: # Inicia bloco Python que pode gerar uma exceção.
                        with socket.create_connection(("127.0.0.1",port),timeout=.2): # Abre contexto que administra um recurso durante o bloco.
                            break # Controla a execução do laço ou define bloco intencionalmente vazio.
                    except OSError: # Captura exceção para tratamento de falhas do bloco anterior.
                        time.sleep(.1) # Continua expressão ou bloco Python pertencente a função main.
                import json # Importa módulo, nome ou função que será utilizado neste script Python.
                for role in ("pessoa","empresa"): # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
                    client, jar=http_client() # Continua expressão ou bloco Python pertencente a função main.
                    csrf=form(client,base+"/php/recuperacao.php") # Atribui resultado à variável Python csrf.
                    sid_before=next(c.value for c in jar if c.name=="PHPSESSID") # Atribui resultado à variável Python sid_before.
                    count=len(MESSAGES) # Atribui resultado à variável Python count.
                    redirect(request(client,base+"/php/processar.php",{"acao":"solicitar_recuperacao","csrf_token":csrf,"email":role+"@example.test"}),"codigo-senha.php") # Continua expressão ou bloco Python pertencente a função main.
                    assert len(MESSAGES)==count+1, "Recovery email not delivered to TLS SMTP fixture" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    mail=MESSAGES[-1] # Atribui resultado à variável Python mail.
                    assert role+"@example.test" in str(mail["To"]) # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    code_body=mail.get_body(preferencelist=("html",)).get_content() # Atribui resultado à variável Python code_body.
                    match=re.search(r">\s*([A-Z0-9]{3}) ([A-Z0-9]{3})\s*</span>",code_body) # Atribui resultado à variável Python match.
                    assert match, "Recovery code absent in fixture email" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    code="".join(match.groups()) # Atribui resultado à variável Python code.
                    csrf=form(client,base+"/php/codigo-senha.php") # Atribui resultado à variável Python csrf.
                    redirect(request(client,base+"/php/processar.php",{"acao":"validar_codigo","csrf_token":csrf,"codigo":code}),"redefinir.php") # Continua expressão ou bloco Python pertencente a função main.
                    # The used code cannot be accepted a second time.
                    redirect(request(client,base+"/php/processar.php",{"acao":"validar_codigo","csrf_token":csrf,"codigo":code}),"codigo-senha.php") # Continua expressão ou bloco Python pertencente a função main.
                    csrf=form(client,base+"/php/redefinir.php") # Atribui resultado à variável Python csrf.
                    new_password="NewFixture!456" # Atribui resultado à variável Python new_password.
                    payload={"acao":"redefinir_senha","csrf_token":csrf,"nova_senha":new_password,"confirmar_senha":new_password} # Atribui resultado à variável Python payload.
                    redirect(request(client,base+"/php/processar.php",payload),role+".php") # Continua expressão ou bloco Python pertencente a função main.
                    assert len(MESSAGES)==count+2, "Password notice not delivered" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    assert next(c.value for c in jar if c.name=="PHPSESSID")!=sid_before, "Session ID did not rotate" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    assert any(c.name=="devin_token" for c in jar), "Missing login JWT" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    status,_,body=request(client,base+"/php/"+role+".php") # Continua expressão ou bloco Python pertencente a função main.
                    assert status==200, "First protected access failed" # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    state=json.loads(body) # Atribui resultado à variável Python state.
                    assert state["role"]==role and state["id"]==1 and state["jwt"]==role # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    assert state["success"]=="Senha alterada com sucesso." # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    assert 0<=time.time()-state["auth_time"]<60 and 0<=time.time()-state["last_activity"]<60 # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    assert not state["recovery_left"] # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    redirect(request(client,base+"/php/processar.php",payload),"recuperacao.php") # Continua expressão ou bloco Python pertencente a função main.
                    fresh,_=http_client() # Continua expressão ou bloco Python pertencente a função main.
                    login_csrf=form(fresh,base+"/php/login.php") # Atribui resultado à variável Python login_csrf.
                    redirect(request(fresh,base+"/php/login.php",{"email":role+"@example.test","senha":new_password,"csrf_token":login_csrf}),role+".php") # Continua expressão ou bloco Python pertencente a função main.
                    assert request(fresh,base+"/php/"+role+".php")[0]==200 # Verifica condição obrigatória; caso falhe, dispara AssertionError.
                    print(role+": recovery TLS SMTP, code single-use, new password, rotated session, JWT and first protected access OK",flush=True) # Escreve informação na saída do terminal Python.
            finally: # Executa instruções de finalização após a tentativa e seu tratamento.
                server.terminate() # Continua expressão ou bloco Python pertencente a função main.
                server.wait(timeout=10) # Continua expressão ou bloco Python pertencente a função main.
                smtp.shutdown() # Continua expressão ou bloco Python pertencente a função main.
                smtp.server_close() # Continua expressão ou bloco Python pertencente a função main.

if __name__=="__main__": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
    main() # Continua expressão ou bloco Python pertencente a função main.
