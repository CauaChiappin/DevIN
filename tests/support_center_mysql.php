<?php // Explicação DevIN: Abre código PHP interpretado no servidor.
declare(strict_types=1); // Explicação DevIN: Habilita a verificação estrita de tipos no PHP.

/**
 * Integração de suporte em banco DESCARTÁVEL, nunca no MySQL da Hostinger.
 * Testa isolamento entre candidatos/empresas, categorias, limites, resposta
 * administrativa, encerramento e entrega idempotente via chat/e-mail simulados.
 */
if (getenv('SUPPORT_TEST_DB') !== 'devin_support_ci') { // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    throw new RuntimeException('Banco de teste de suporte não autorizado.'); // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$db = new mysqli(getenv('SUPPORT_TEST_HOST') ?: '127.0.0.1', // Explicação DevIN: Atribui um valor à variável PHP $db.
    getenv('SUPPORT_TEST_USER') ?: 'root', // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    getenv('SUPPORT_TEST_PASSWORD') ?: '', // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'devin_support_ci'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
$db->set_charset('utf8mb4'); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

// Simulações intencionais: testes não entregam dados a SMTP ou a usuários reais.
$chatEvents = []; // Explicação DevIN: Atribui um valor à variável PHP $chatEvents.
$mailEvents = []; // Explicação DevIN: Atribui um valor à variável PHP $mailEvents.
function appendPlatformChatNotification(string $key, string $type, int $id, string $message): void // Explicação DevIN: Declara função/método appendPlatformChatNotification, com seus parâmetros e comportamento.
{ // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    global $chatEvents; // Explicação DevIN: Continua expressão ou bloco pertencente a função appendPlatformChatNotification.
    $chatEvents[$key] = compact('type','id','message'); // Explicação DevIN: Atribui propriedade, resultado ou associação de chave e valor.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
final class MailerHelper // Explicação DevIN: Declara o tipo MailerHelper e inicia sua estrutura.
{ // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    public static function enviar(string $email, string $name, string $subject, string $html): bool // Explicação DevIN: Declara função/método enviar, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        global $mailEvents; // Explicação DevIN: Continua expressão ou bloco pertencente a função enviar.
        $mailEvents[] = compact('email','name','subject','html'); // Explicação DevIN: Atribui propriedade, resultado ou associação de chave e valor.
        return true; // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
require_once dirname(__DIR__) . '/php/controllers/SupportDesk.php'; // Explicação DevIN: Inclui dependência PHP necessária à execução do módulo.
require_once dirname(__DIR__) . '/php/controllers/Jarvis/JarvisCaseDesk.php'; // Explicação DevIN: Inclui dependência PHP necessária à execução do módulo.

// Falhar com mensagem clara se qualquer requisito deixar de ser atendido.
function supportAssert(bool $condition, string $why): void // Explicação DevIN: Declara função/método supportAssert, com seus parâmetros e comportamento.
{ // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!$condition) throw new RuntimeException('SupportDesk: ' . $why); // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
function supportDenied(callable $operation, string $why): void // Explicação DevIN: Declara função/método supportDenied, com seus parâmetros e comportamento.
{ // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    try { // Explicação DevIN: Inicia bloco de operação com tratamento de possíveis falhas.
        $operation(); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    } catch (DomainException|InvalidArgumentException $expected) { // Explicação DevIN: Captura exceção ou erro para tratar a falha de execução.
        return; // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    throw new RuntimeException('SupportDesk aceitou ação proibida: ' . $why); // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$db->query('CREATE TABLE pessoa(id_pessoa INT PRIMARY KEY,nome VARCHAR(130),email VARCHAR(190))'); // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
$db->query('CREATE TABLE empresa(id_empresa INT PRIMARY KEY,nome VARCHAR(130),email VARCHAR(190))'); // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
$db->query("INSERT INTO pessoa VALUES (10,'Candidata Ana','ana@example.test'),
    (11,'Candidata Bia','bia@example.test')"); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
$db->query("INSERT INTO empresa VALUES (20,'Empresa Teste','empresa@example.test')"); // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
SupportDesk::requireSchema($db); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.

// O cliente não informa nome/e-mail: o servidor resolve os valores da conta.
$ana = ['tipo'=>'pessoa','id'=>10,'nome'=>'Falsificado','email'=>'fake@example.net']; // Explicação DevIN: Atribui um valor à variável PHP $ana.
$bia = ['tipo'=>'pessoa','id'=>11]; // Explicação DevIN: Atribui um valor à variável PHP $bia.
$empresa = ['tipo'=>'empresa','id'=>20]; // Explicação DevIN: Atribui um valor à variável PHP $empresa.
$first = SupportDesk::create($db,$ana,'erro','A página não exibe o formulário corretamente.',null); // Explicação DevIN: Atribui um valor à variável PHP $first.
supportAssert($first > 0,'criar chamado de pessoa'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
$row = SupportDesk::detail($db,$first,$ana); // Explicação DevIN: Atribui um valor à variável PHP $row.
supportAssert($row['ticket']['requester_name'] === 'Candidata Ana','nome confiável'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert($row['ticket']['requester_email'] === 'ana@example.test','e-mail confiável'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert($row['ticket']['attachment_name'] === null,'anexo opcional'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(count(SupportDesk::listOwn($db,$ana)) === 1,'listar próprios'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(SupportDesk::listOwn($db,$bia) === [],'outras contas não veem chamados'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportDenied(static fn()=>SupportDesk::detail($db,$first,$bia),'leitura cruzada de chamados'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportDenied(static fn()=>SupportDesk::detail($db,$first,$empresa),'leitura cruzada entre tipo'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportDenied(static fn()=>SupportDesk::create($db,$ana,'qualquer','Descrição válida.',null), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'categoria fora da lista'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportDenied(static fn()=>SupportDesk::create($db,$ana,'erro','curto',null), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'descrição curta'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportDenied(static fn()=>SupportDesk::create($db,$ana,'erro','Outra solicitação válida.',null), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'limite por minuto'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.

// Um arquivo PHP simulado não é um upload legítimo, mesmo com tamanho baixo.
supportDenied(static fn()=>SupportDesk::upload([ // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'error'=>UPLOAD_ERR_OK,'size'=>100,'tmp_name'=>'/tmp/not-upload', // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
    'name'=>'script.php' // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
]),'arquivo não enviado pelo navegador'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(SupportDesk::MAX_ATTACHMENT_BYTES === 20971520,'limite exato 20 MiB'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.

// O ADM vê a identidade completa e pode responder, mas não se passa pelo cliente.
$all = SupportDesk::listAdmin($db); // Explicação DevIN: Atribui um valor à variável PHP $all.
supportAssert(count($all) === 1 && $all[0]['requester_email'] === 'ana@example.test', // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'lista administrativa com nome e e-mail'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
$sent = SupportDesk::reply($db,101,$first,'Olá, Ana. Nossa equipe verificará o erro.'); // Explicação DevIN: Atribui um valor à variável PHP $sent.
supportAssert($sent['chat_sent'] && $sent['email_sent'],'canais de aviso'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(count($chatEvents) === 1 && count($mailEvents) === 1,'uma notificação por canal'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(str_contains(current($chatEvents)['message'],'Suporte DevIN'),'remetente de suporte'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(str_contains($mailEvents[0]['subject'],'Suporte DevIN'),'assunto de e-mail'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(count(SupportDesk::detail($db,$first,$ana)['replies']) === 1,'histórico retornado ao dono'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
$again = SupportDesk::notify($db,$sent['reply_id']); // Explicação DevIN: Atribui um valor à variável PHP $again.
supportAssert($again['chat_sent'] && $again['email_sent'],'reenvio idempotente'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(count($chatEvents) === 1 && count($mailEvents) === 1,'sem duplicar notificação'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.

SupportDesk::close($db,$first); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(SupportDesk::detail($db,$first,$ana)['ticket']['status'] === 'fechado', // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'status de encerramento'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
// A migração 008 adiciona representante, fila individual e trilha auditável.
supportAssert(SupportRepresentative::ready($db), 'migração 008 pronta'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(SupportRepresentative::myTickets($db,101)[0]['id'] == $first, // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'resposta inicial atribui representante principal'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportAssert(!array_key_exists('assigned_admin_id', SupportDesk::detail($db,$first,$ana)['ticket']), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'id interno do ADM ocultado para o solicitante'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
$db->query('CREATE TABLE administrador(id_administrador INT PRIMARY KEY)'); // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
$db->query('INSERT INTO administrador VALUES (101),(102)'); // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
$other = SupportDesk::create($db,$bia,'duvida','Não consigo consultar meu histórico de candidaturas.',null); // Explicação DevIN: Atribui um valor à variável PHP $other.
$mine = SupportRepresentative::assign($db,$other,101,'claim'); // Explicação DevIN: Atribui um valor à variável PHP $mine.
supportAssert($mine['assigned_admin_id'] === 101 && $mine['assigned_to_me'] === true, // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'ADM 101 assumiu chamado livre'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportAssert(SupportDesk::listAdmin($db,101)[0]['assigned_to_me'] === true // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    || SupportDesk::listAdmin($db,101)[1]['assigned_to_me'] === true, // Explicação DevIN: Continua a expressão lógica, encadeamento ou associação do comando anterior.
    'filtro de atribuição identifica ADM logado'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportDenied(static fn()=>SupportRepresentative::assign($db,$other,102,'claim'), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'outro ADM não pode tomar sem takeover explícito'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportDenied(static fn()=>SupportDesk::reply($db,102,$other,'Tentativa indevida'), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'resposta pública somente pelo representante'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
$transfer = SupportRepresentative::assign($db,$other,102,'takeover'); // Explicação DevIN: Atribui um valor à variável PHP $transfer.
supportAssert($transfer['assigned_admin_id'] === 102,'transferência explícita com auditoria'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
$jarvisB = JarvisCaseDesk::detail($db,102,'support',$other); // Explicação DevIN: Atribui um valor à variável PHP $jarvisB.
supportAssert($jarvisB['assigned_admin_id'] === 102 && $jarvisB['assigned_to_me'] === true, // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'JARVIS reconhece representante atual após a transferência'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
// Global count and individual scope use the same open status as the dashboard.
$openAll = JarvisCaseDesk::openSupport($db,101,'all',true);
supportAssert($openAll['total'] === SupportDesk::countOpen($db) && $openAll['total'] === 1 && $openAll['cases'] === [], 'contagem global de abertos sem retornar conteúdo');
$openMine = JarvisCaseDesk::openSupport($db,101,'mine');
supportAssert($openMine['total'] === 0 && $openMine['cases'] === [], 'ADM com chamado fechado mas nenhum aberto recebe zero');
$openOther = JarvisCaseDesk::openSupport($db,102,'mine');
supportAssert($openOther['total'] === 1 && array_column($openOther['cases'],'id') === [$other], 'combinação responsável e status aberto');
$jarvisA = JarvisCaseDesk::detail($db,101,'support',$other); // Explicação DevIN: Atribui um valor à variável PHP $jarvisA.
supportAssert($jarvisA['assigned_admin_id'] === 102 && $jarvisA['assigned_to_me'] === false, // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'JARVIS mostra o mesmo responsável a outro ADM, sem confundi-lo com o usuário'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
 // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportDenied(static fn()=>SupportRepresentative::close($db,$other,101), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'ADM anterior não pode encerrar após transferência'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportDenied(static fn()=>SupportRepresentative::assign($db,$other,101,'release'), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'ADM anterior não pode liberar caso de outro'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
SupportRepresentative::assign($db,$other,102,'release'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(SupportRepresentative::myTickets($db,102) === [], // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'ADM 102 não retém o chamado liberado'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
SupportRepresentative::assign($db,$other,101,'claim'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportDenied(static fn()=>SupportRepresentative::close($db,$other,101),
    'responsável não pode encerrar sem resposta');
supportDenied(static fn()=>SupportDesk::close($db,$other),
    'encerramento legado também exige resposta');
supportAssert(SupportDesk::detail($db,$other,$bia)['ticket']['status'] !== 'fechado',
    'chamado permanece aberto quando falta resposta');
SupportDesk::reply($db,101,$other,'Olá, Bia. Vamos verificar seu histórico.');
SupportRepresentative::close($db,$other,101); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportAssert(SupportDesk::detail($db,$other,$bia)['ticket']['status'] === 'fechado', // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'responsável pode encerrar'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportDenied(static fn()=>SupportRepresentative::assign($db,$other,102,'takeover'), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'chamado encerrado não pode ser assumido'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
$events = (int) $db->query('SELECT COUNT(*) AS total FROM support_assignment_events') // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
    ->fetch_assoc()['total']; // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
supportAssert($events === 5,'cinco eventos de atribuição e transferência registrados'); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
supportDenied(static fn()=>SupportDesk::reply($db,101,$first,'Resposta tardia'), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'não responder chamado fechado'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
supportDenied(static fn()=>SupportDesk::attachment($db,$first,$bia), // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
    'não permitir baixar anexo de outra conta'); // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
// Existing closed fixtures and a freshly answered fictional ticket, with no real delivery.
$closed = JarvisCaseDesk::supportByStatus($db,101,'all','fechado',true);
supportAssert($closed['total'] === 2 && $closed['cases'] === [], 'contagem fechados sem listar conteúdo');
$mineClosed = JarvisCaseDesk::supportByStatus($db,101,'mine','fechado');
supportAssert($mineClosed['total'] === 2 && count($mineClosed['cases']) === 2, 'fechados do responsável');
supportAssert(JarvisCaseDesk::supportByStatus($db,102,'mine','fechado')['total'] === 0,'outro ADM não recebe fechados alheios');
$answered = SupportDesk::create($db,$empresa,'duvida','Chamado fictício para validar status respondido.',null);
SupportDesk::reply($db,102,$answered,'Resposta fictícia de teste.');
$responded = JarvisCaseDesk::supportByStatus($db,102,'mine','respondido');
supportAssert($responded['total'] === 1 && array_column($responded['cases'],'id') === [$answered],'respondido e responsável');
supportAssert(JarvisCaseDesk::supportByStatus($db,101,'mine','respondido')['total'] === 0,'respondido vazio');
supportDenied(static fn()=>JarvisCaseDesk::supportByStatus($db,101,'all','arquivado'),'status inválido sem ampliação');
// Private temporary storage, synthetic image and document; no production uploads or notifications.
$previewFolder = sys_get_temp_dir() . '/devin-support-preview-' . bin2hex(random_bytes(8));
mkdir($previewFolder, 0700);
$_ENV['DEVIN_SUPPORT_STORAGE_DIR'] = $previewFolder;
$previewToken = bin2hex(random_bytes(24));
$previewFile = $previewFolder . '/' . $previewToken;
$png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6nEAAAAASUVORK5CYII=', true);
try {
    $setAttachment = static function(string $name, string $mime, string $contents) use ($db,$first,$previewToken,$previewFile): void {
        file_put_contents($previewFile, $contents);
        clearstatcache(true, $previewFile);
        $bytes = strlen($contents);
        $stmt = $db->prepare('UPDATE support_tickets SET attachment_token=?,attachment_name=?,attachment_mime=?,attachment_bytes=? WHERE id=?');
        $stmt->bind_param('sssii',$previewToken,$name,$mime,$bytes,$first);
        $stmt->execute();
        $stmt->close();
    };
    $setAttachment('print.png','image/png',$png);
    $adm = ['tipo'=>'adm','id'=>101];
    $validated = SupportDesk::imagePreview($db,$first,$adm);
    supportAssert($validated['mime'] === 'image/png' && $validated['bytes'] === strlen($png),'PNG real validado para prévia ADM');
    supportAssert(SupportDesk::attachment($db,$first,$ana)['name'] === 'print.png','download dono preservado');
    supportDenied(static fn()=>SupportDesk::imagePreview($db,$first,$bia),'prévia proibida a outra conta');
    supportDenied(static fn()=>SupportDesk::imagePreview($db,$first,$ana),'prévia limitada a ADM');
    $setAttachment('notas.txt','text/plain','Documento de teste.');
    supportDenied(static fn()=>SupportDesk::imagePreview($db,$first,$adm),'documento sem prévia');
    supportAssert(SupportDesk::attachment($db,$first,$adm)['name'] === 'notas.txt','documento continua disponível para download');
    $setAttachment('falso.png','image/png','Isto não é uma imagem.');
    supportDenied(static fn()=>SupportDesk::imagePreview($db,$first,$adm),'MIME declarado não permite arquivo falso');
    $setAttachment('print.svg','image/svg+xml','<svg xmlns="http://www.w3.org/2000/svg"/>');
    supportDenied(static fn()=>SupportDesk::imagePreview($db,$first,$adm),'SVG nunca servido inline');
    $setAttachment('print.jpg','image/jpeg',$png);
    supportDenied(static fn()=>SupportDesk::imagePreview($db,$first,$adm),'extensão e conteúdo devem coincidir');
    // JPEG and WebP are independently checked with real raster fixtures.
    $previewFixtures = ['jpg'=>'/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL/wAARCAABAAEDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD3+iiigD//2Q==','webp'=>'UklGRiIAAABXRUJQVlA4IBYAAAAwAQCdASoBAAEAAUAmJaQAA3AA/vuUAAA='];
    foreach (['jpg'=>'image/jpeg','webp'=>'image/webp'] as $extension=>$mime) {
        $fixture = base64_decode($previewFixtures[$extension], true);
        $setAttachment('print.'.$extension,$mime,$fixture);
        supportAssert(SupportDesk::imagePreview($db,$first,$adm)['mime'] === $mime,'prévia '.$extension.' real');
    }
} finally {
    @unlink($previewFile);
    @rmdir($previewFolder);
    unset($_ENV['DEVIN_SUPPORT_STORAGE_DIR']);
}
$db->close(); // Explicação DevIN: Continua expressão ou bloco pertencente a função supportDenied.
echo "SupportDesk MySQL integration: OK\n"; // Explicação DevIN: Produz saída ou conteúdo da resposta do programa.
