<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — tests/jarvis_controlled_actions_mysql.php
 * Finalidade: jarvis controlled actions mysql.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

/** Integração offline em MySQL descartável. NUNCA usar banco real. */
if (getenv('JARVIS_TEST_DB') !== 'devin_jarvis_ci') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    throw new RuntimeException('Banco de teste não autorizado.'); // Interrompe o fluxo atual levantando exceção ou erro.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$db=new mysqli(getenv('JARVIS_TEST_HOST') ?: '127.0.0.1', // Atribui um valor à variável PHP $db.
    getenv('JARVIS_TEST_USER') ?: 'root', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    getenv('JARVIS_TEST_PASSWORD') ?: '', 'devin_jarvis_ci'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$db->set_charset('utf8mb4'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
require_once dirname(__DIR__).'/php/controllers/Jarvis/JarvisAdminActions.php'; // Inclui dependência PHP necessária à execução do módulo.

// Detalhe DevIN: Método prove: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis controlled actions mysql. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function prove(bool $condition,string $why): void { // Declara função/método prove, com seus parâmetros e comportamento.
    if (!$condition) throw new RuntimeException('JARVIS controlled actions: '.$why); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
// Detalhe DevIN: Método forbidden: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis controlled actions mysql. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function forbidden(callable $fn,string $why): void { // Declara função/método forbidden, com seus parâmetros e comportamento.
    try {$fn();} catch(InvalidArgumentException | DomainException $expected) {return;} // Inicia bloco de operação com tratamento de possíveis falhas.
    throw new RuntimeException('Permitido indevidamente: '.$why); // Interrompe o fluxo atual levantando exceção ou erro.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$db->query('CREATE TABLE pessoa (id_pessoa INT PRIMARY KEY,nome VARCHAR(120) NOT NULL)'); // Executa ou lê resultados de uma consulta ao banco.
$db->query('CREATE TABLE empresa (id_empresa INT PRIMARY KEY,nome VARCHAR(120) NOT NULL)'); // Executa ou lê resultados de uma consulta ao banco.
$db->query('CREATE TABLE vagas (id_vaga INT PRIMARY KEY,id_empresa INT NOT NULL,titulo VARCHAR(120),descricao TEXT,salario_mensal DECIMAL(12,2) DEFAULT 0,encerrada_em DATETIME NULL,criterio_encerramento VARCHAR(20) DEFAULT "nenhum",data_encerramento DATETIME NULL,limite_aprovados INT DEFAULT 0)'); // Executa ou lê resultados de uma consulta ao banco.
$db->query('CREATE TABLE reports_vagas (id INT PRIMARY KEY,titulo_vaga VARCHAR(120),motivo VARCHAR(40),status VARCHAR(30),id_vaga INT)'); // Executa ou lê resultados de uma consulta ao banco.
$db->query('CREATE TABLE reports_perfis (id INT PRIMARY KEY,nome_denunciado VARCHAR(120),motivo VARCHAR(40),status VARCHAR(30),tipo_denunciado VARCHAR(20),id_denunciado INT)'); // Executa ou lê resultados de uma consulta ao banco.
$db->query("INSERT INTO pessoa VALUES (11,'Ana Candidata'),(12,'Joana Silva')"); // Executa ou lê resultados de uma consulta ao banco.
$db->query("INSERT INTO empresa VALUES (21,'TechNova')"); // Executa ou lê resultados de uma consulta ao banco.
$db->query("INSERT INTO vagas (id_vaga,id_empresa,titulo,descricao) VALUES (31,21,'Desenvolvedor PHP','Criar aplicação PHP.')"); // Executa ou lê resultados de uma consulta ao banco.
$db->query("INSERT INTO reports_vagas VALUES (41,'Desenvolvedor PHP','spam','pendente',31)"); // Executa ou lê resultados de uma consulta ao banco.
$db->query("INSERT INTO reports_perfis VALUES (51,'Ana Candidata','abuso','pendente','pessoa',11)"); // Executa ou lê resultados de uma consulta ao banco.

$items=JarvisAdminRecords::search($db,'pessoa','Ana Candidata'); // Atribui um valor à variável PHP $items.
prove(count($items)===1 && (int)$items[0]['id']===11,'busca por nome'); // Continua expressão ou bloco pertencente a função forbidden.
prove(count(JarvisAdminRecords::search($db,'vaga','31'))===1,'busca de vaga pelo ID'); // Continua expressão ou bloco pertencente a função forbidden.
prove(count(JarvisAdminRecords::search($db,'reports_vagas','spam'))===0,'busca não pesquisa motivos sensíveis'); // Continua expressão ou bloco pertencente a função forbidden.
prove(JarvisAdminRecords::inspect($db,'vaga',31)['title']==='Desenvolvedor PHP','inspeção somente leitura'); // Continua expressão ou bloco pertencente a função forbidden.
prove(JarvisAdminRecords::inspect($db,'pessoa',11)['name']==='Ana Candidata','nome mínimo de destinatário'); // Continua expressão ou bloco pertencente a função forbidden.
prove(JarvisAdminRecords::inspect($db,'reports_perfis',51)['id_denunciado']===11,'denúncia resumida'); // Continua expressão ou bloco pertencente a função forbidden.
forbidden(static fn()=>JarvisAdminRecords::search($db,'administrador',''), 'acesso à tabela de admin'); // Continua expressão ou bloco pertencente a função forbidden.
forbidden(static fn()=>JarvisAdminRecords::inspect($db,'administrador',1), 'inspeção de administrador'); // Continua expressão ou bloco pertencente a função forbidden.
forbidden(static fn()=>JarvisPlatformOutbox::validateMessage('Envie sua senha agora'), 'mensagens de phishing'); // Continua expressão ou bloco pertencente a função forbidden.
forbidden(static fn()=>JarvisPlatformOutbox::validateMessage('Visite https://site.net'), 'mensagens com links'); // Continua expressão ou bloco pertencente a função forbidden.
forbidden(static fn()=>JarvisPlatformOutbox::validateMessage(''), 'mensagens vazias'); // Continua expressão ou bloco pertencente a função forbidden.

$admin=301; // Atribui um valor à variável PHP $admin.
$other=302; // Atribui um valor à variável PHP $other.
$draft=JarvisPlatformOutbox::create($db,$admin,'pessoa',11,'Olá Ana! Obrigado por usar o DevIN.','ai'); // Atribui um valor à variável PHP $draft.
prove($draft['status']==='draft' && $draft['source']==='ai','IA só cria rascunho'); // Continua expressão ou bloco pertencente a função forbidden.
prove(count(JarvisPlatformOutbox::listOwn($db,$other))===0,'ADM diferente não vê rascunho'); // Continua expressão ou bloco pertencente a função forbidden.
forbidden(static fn()=>JarvisPlatformOutbox::revise($db,$other,$draft['id'],'Texto adulterado'), 'alteração entre ADMs'); // Continua expressão ou bloco pertencente a função forbidden.
forbidden(static fn()=>JarvisPlatformOutbox::send($db,$other,$draft['id']), 'envio entre ADMs'); // Continua expressão ou bloco pertencente a função forbidden.
prove(count(JarvisAdminActivity::latest($db,$admin))===1,'evento de rascunho registrado'); // Continua expressão ou bloco pertencente a função forbidden.

$updated='Olá Ana! Mensagem personalizada revisada pela equipe DevIN.'; // Atribui um valor à variável PHP $updated.
JarvisPlatformOutbox::revise($db,$admin,$draft['id'],$updated); // Continua expressão ou bloco pertencente a função forbidden.
$messagesBefore=acessarArmazenamentoMensagens(static fn(array &$messages):array=>$messages); // Atribui um valor à variável PHP $messagesBefore.
prove(!array_filter($messagesBefore,static fn(array $m):bool=> // Continua expressão ou bloco pertencente a função forbidden.
    ($m['chave_evento']??'')==='jarvis-platform-message:'.$draft['id']), // Continua expressão ou bloco pertencente a função forbidden.
    'rascunho não produz notificação'); // Declara ou continua um valor literal usado pela instrução em andamento.

JarvisPlatformOutbox::send($db,$admin,$draft['id']); // Continua expressão ou bloco pertencente a função forbidden.
$sent=JarvisPlatformOutbox::listOwn($db,$admin); // Atribui um valor à variável PHP $sent.
prove($sent[0]['status']==='sent' && (int)$sent[0]['approved_by']===$admin, // Continua expressão ou bloco pertencente a função forbidden.
    'mensagem enviada com ADM aprovador'); // Declara ou continua um valor literal usado pela instrução em andamento.
$messages=acessarArmazenamentoMensagens(static fn(array &$messages):array=>$messages); // Atribui um valor à variável PHP $messages.
$delivered=array_values(array_filter($messages,static fn(array $m):bool=> // Atribui um valor à variável PHP $delivered.
    ($m['chave_evento']??'')==='jarvis-platform-message:'.$draft['id'])); // Continua expressão ou bloco pertencente a função forbidden.
prove(count($delivered)===1 && $delivered[0]['remetente_tipo']==='sistema' // Continua expressão ou bloco pertencente a função forbidden.
    && (int)$delivered[0]['destinatario_id']===11 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    && $delivered[0]['mensagem']===$updated, 'mensagem no canal Support DevIN'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
forbidden(static fn()=>JarvisPlatformOutbox::send($db,$admin,$draft['id']), 'envio duplicado'); // Continua expressão ou bloco pertencente a função forbidden.
$messages2=acessarArmazenamentoMensagens(static fn(array &$messages):array=>$messages); // Atribui um valor à variável PHP $messages2.
prove(count(array_filter($messages2,static fn(array $m):bool=> // Continua expressão ou bloco pertencente a função forbidden.
    ($m['chave_evento']??'')==='jarvis-platform-message:'.$draft['id']))===1, // Continua expressão ou bloco pertencente a função forbidden.
    'notificação duplicada não aparece'); // Declara ou continua um valor literal usado pela instrução em andamento.

$second=JarvisPlatformOutbox::create($db,$admin,'pessoa',11,'Outra atualização individual.','admin'); // Atribui um valor à variável PHP $second.
JarvisPlatformOutbox::send($db,$admin,$second['id']); // Continua expressão ou bloco pertencente a função forbidden.
$third=JarvisPlatformOutbox::create($db,$admin,'pessoa',11,'Terceira atualização.','ai'); // Atribui um valor à variável PHP $third.
forbidden(static fn()=>JarvisPlatformOutbox::send($db,$admin,$third['id']), // Continua expressão ou bloco pertencente a função forbidden.
    'máximo de duas notificações por destinatário por dia'); // Declara ou continua um valor literal usado pela instrução em andamento.
JarvisPlatformOutbox::cancel($db,$admin,$third['id']); // Continua expressão ou bloco pertencente a função forbidden.
forbidden(static fn()=>JarvisPlatformOutbox::send($db,$admin,$third['id']),'rascunho cancelado'); // Continua expressão ou bloco pertencente a função forbidden.

$events=JarvisAdminActivity::latest($db,$admin); // Atribui um valor à variável PHP $events.
$eventsNames=array_column($events,'event_name'); // Atribui um valor à variável PHP $eventsNames.
prove(in_array('message_sent',$eventsNames,true) // Continua expressão ou bloco pertencente a função forbidden.
    && in_array('draft_revised',$eventsNames,true) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    && in_array('draft_cancelled',$eventsNames,true), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    'histórico de envio, revisão e cancelamento'); // Declara ou continua um valor literal usado pela instrução em andamento.
prove(count(JarvisAdminActivity::latest($db,$other))===0,'histórico por ADM isolado'); // Continua expressão ou bloco pertencente a função forbidden.
$otherDraft=JarvisPlatformOutbox::create($db,$other,'empresa',21,'Olá TechNova. Comunicado individual.','admin'); // Atribui um valor à variável PHP $otherDraft.
prove($otherDraft['id']>0,'outro ADM pode criar rascunho próprio'); // Continua expressão ou bloco pertencente a função forbidden.
$shared=JarvisAdminActivity::latestAll($db); // Atribui um valor à variável PHP $shared.
prove(in_array($admin,array_map('intval',array_column($shared,'admin_id')),true) // Continua expressão ou bloco pertencente a função forbidden.
    && in_array($other,array_map('intval',array_column($shared,'admin_id')),true), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    'trilha compartilhada permite fiscalização entre ADMs'); // Declara ou continua um valor literal usado pela instrução em andamento.
$apiCode=file_get_contents(dirname(__DIR__).'/php/api/jarvis/admin_tools.php'); // Atribui um valor à variável PHP $apiCode.
prove(!preg_match('/\\b(DELETE FROM (pessoa|empresa|vagas)|UPDATE (pessoa|empresa|vagas))\\b/i',$apiCode), // Continua expressão ou bloco pertencente a função forbidden.
    'API da IA não contém SQL de banimento ou exclusão'); // Declara ou continua um valor literal usado pela instrução em andamento.
$logs=json_encode($events,JSON_THROW_ON_ERROR); // Converte dados entre estrutura interna e representação JSON.
prove(!str_contains($logs,'Mensagem personalizada revisada') // Continua expressão ou bloco pertencente a função forbidden.
    && !str_contains($logs,'Ana Candidata'), 'auditoria sem conteúdo pessoal'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$tables=$db->query("SELECT table_name FROM information_schema.tables WHERE table_schema='devin_jarvis_ci'")->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
prove(count($tables)>=11,'migração aplicada no MySQL descartável'); // Continua expressão ou bloco pertencente a função forbidden.
// These fixtures are created only in the disposable CI database guarded at the top.
require_once dirname(__DIR__).'/php/controllers/Jarvis/JarvisReadQueries.php'; // Inclui dependência PHP necessária à execução do módulo.
$db->query("CREATE TABLE candidatura (id_vaga INT, status VARCHAR(20))"); // Executa ou lê resultados de uma consulta ao banco.
$db->query("INSERT INTO empresa VALUES (22,'Google'),(23,'Empresa sem vagas'),(24,'Árvore Tecnologia')"); // Executa ou lê resultados de uma consulta ao banco.
$db->query("INSERT INTO vagas (id_vaga,id_empresa,titulo,descricao,salario_mensal,encerrada_em,criterio_encerramento,data_encerramento,limite_aprovados) VALUES
 (32,22,'Engenharia de Software','Teste',5000,NULL,'nenhum',NULL,0),
 (33,22,'Análise de Sistemas','Teste',3000,NULL,'nenhum',NULL,0),
 (34,21,'Outra empresa','Teste',9000,NULL,'nenhum',NULL,0),
 (35,22,'Encerrada','Teste',12000,NOW(),'nenhum',NULL,0),
 (36,22,'Expirada','Teste',11000,NULL,'prazo',DATE_SUB(NOW(),INTERVAL 1 DAY),0),
 (37,22,'Lotada','Teste',10000,NULL,'limite',NULL,1),
 (38,22,'Sem salário','Teste',0,NULL,'nenhum',NULL,0)"); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$db->query("INSERT INTO candidatura VALUES (37,'aprovado')"); // Executa ou lê resultados de uma consulta ao banco.
prove(array_column(JarvisAdminRecords::search($db,'vaga','Engenharia de Software'),'id') === [32],'busca literal por título'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
prove(array_column(JarvisAdminRecords::search($db,'vaga','Análise de Sistemas'),'id') === [33],'título com acento'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
prove(JarvisAdminRecords::search($db,'vaga','Engenharia Inexistente') === [],'busca sem resultado não sugere vaga incorreta'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
prove(array_column(JarvisAdminRecords::search($db,'vaga','32'),'id') === [32],'busca por ID preservada'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
prove(array_map('intval',array_column(JarvisReadQueries::rankedJobs($db,22),'id')) === [32,33],'ranking filtra empresa, encerramento, prazo, limite e salário antes de ordenar'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
prove(array_map('intval',array_column(JarvisReadQueries::rankedJobs($db),'id')) === [34,32,33],'ranking geral preservado'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$answer = JarvisReadQueries::rankingAnswer($db, JarvisReadQueries::rankingIntent('Qual é a vaga com maior salário da Google?')); // Atribui um valor à variável PHP $answer.
prove(str_contains($answer,'#32') && str_contains($answer,'#33') && !str_contains($answer,'#34'),'ranking da frase real não mistura empresas'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
prove(str_contains(JarvisReadQueries::rankingAnswer($db,['company'=>'desconhecida']),'Nenhum ranking global'),'empresa inexistente sem fallback'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
prove(str_contains(JarvisReadQueries::rankingAnswer($db,['company'=>'empresa sem vagas']),'Não encontrei vagas'),'empresa sem vagas retorna vazio'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
prove(count(JarvisReadQueries::resolveCompany($db,'arvore tecnologia')) === 1,'nome da empresa com variação de acento'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$alternate = JarvisReadQueries::rankingAnswer($db, JarvisReadQueries::rankingIntent('Qual vaga da Google tem o maior salário?')); // Atribui um valor à variável PHP $alternate.
prove($alternate === $answer,'ordem alternativa usa exatamente o mesmo ranking'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$db->close(); // Continua expressão ou bloco pertencente a função forbidden.
echo "JARVIS ações, notificações oficiais e auditoria: OK\n"; // Produz saída ou conteúdo da resposta do programa.
