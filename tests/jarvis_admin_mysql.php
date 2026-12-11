<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — tests/jarvis_admin_mysql.php
 * Finalidade: jarvis admin mysql.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * Integração do JARVIS Admin contra MySQL isolado e descartável de CI.
 * Nunca execute com o banco do portal. Não usa tokens de API nem sessão real.
 */
if (getenv('JARVIS_TEST_DB') !== 'devin_jarvis_ci') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    throw new RuntimeException('Este teste só pode usar o banco descartável devin_jarvis_ci.'); // Interrompe o fluxo atual levantando exceção ou erro.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$db = new mysqli( // Atribui um valor à variável PHP $db.
    (string) (getenv('JARVIS_TEST_HOST') ?: '127.0.0.1'), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    (string) (getenv('JARVIS_TEST_USER') ?: 'root'), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    (string) (getenv('JARVIS_TEST_PASSWORD') ?: ''), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'devin_jarvis_ci' // Declara ou continua um valor literal usado pela instrução em andamento.
); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$db->set_charset('utf8mb4'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
require_once dirname(__DIR__) . '/php/controllers/Jarvis/ConversationRepository.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once dirname(__DIR__) . '/php/controllers/Jarvis/AdminTaskQueue.php'; // Inclui dependência PHP necessária à execução do módulo.

// Detalhe DevIN: Método assertJarvis: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis admin mysql. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function assertJarvis(bool $value, string $message): void // Declara função/método assertJarvis, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!$value) throw new RuntimeException('JARVIS MySQL: ' . $message); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
// Detalhe DevIN: Método expectJarvisRejection: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis admin mysql. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function expectJarvisRejection(callable $operation, string $message): void // Declara função/método expectJarvisRejection, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $operation(); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    } catch (InvalidArgumentException $expected) { // Captura exceção ou erro para tratar a falha de execução.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    throw new RuntimeException('JARVIS não rejeitou: ' . $message); // Interrompe o fluxo atual levantando exceção ou erro.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$admin1 = 101; // Atribui um valor à variável PHP $admin1.
$admin2 = 102; // Atribui um valor à variável PHP $admin2.
$conversationId = ConversationRepository::create($db, $admin1, 'Investigação de vagas'); // Atribui um valor à variável PHP $conversationId.
assertJarvis($conversationId > 0, 'conversa criada'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
assertJarvis(ConversationRepository::belongsTo($db, $admin1, $conversationId), 'dono da conversa'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
assertJarvis(!ConversationRepository::belongsTo($db, $admin2, $conversationId), 'isolamento da conversa'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.

ConversationRepository::append($db, $conversationId, 'user', 'Preciso de um resumo das vagas.'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
ConversationRepository::append($db, $conversationId, 'assistant', 'Use o resumo local do painel.'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
$history = ConversationRepository::latest($db, $admin1, $conversationId); // Atribui um valor à variável PHP $history.
assertJarvis(count($history) === 2 && $history[0]['role'] === 'user' // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    && $history[1]['role'] === 'assistant', 'ordem e conteúdo do histórico'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
assertJarvis(count(ConversationRepository::list($db, $admin1, 'resumo vagas')) === 1, // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'pesquisa por termos independentes no histórico'); // Declara ou continua um valor literal usado pela instrução em andamento.
assertJarvis(count(ConversationRepository::list($db, $admin2, 'vagas')) === 0, // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'pesquisa isolada por ADM'); // Declara ou continua um valor literal usado pela instrução em andamento.

// O histórico local do suporte deve recuperar mais de 20 entradas sem ocultar as antigas.
for ($index = 0; $index < 30; $index++) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    ConversationRepository::append($db, $conversationId, 'assistant', // Continua expressão ou bloco pertencente a função expectJarvisRejection.
        'Nota local #' . $index); // Declara ou continua um valor literal usado pela instrução em andamento.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$extended = ConversationRepository::latest($db, $admin1, $conversationId); // Atribui um valor à variável PHP $extended.
assertJarvis(count($extended) === 32 && $extended[0]['content'] === 'Preciso de um resumo das vagas.' // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    && $extended[31]['content'] === 'Nota local #29', // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    'histórico recupera 32 mensagens em ordem para o ADM titular'); // Declara ou continua um valor literal usado pela instrução em andamento.
assertJarvis(ConversationRepository::list($db, $admin1, 'Nota local #29') !== [], // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'pesquisa encontra mensagens locais antigas do atendimento'); // Declara ou continua um valor literal usado pela instrução em andamento.

expectJarvisRejection( // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    static fn () => ConversationRepository::latest($db, $admin2, $conversationId), // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'ID de conversa de outro administrador' // Declara ou continua um valor literal usado pela instrução em andamento.
); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertJarvis(!ConversationRepository::delete($db, $admin2, $conversationId), 'exclusão por outro ADM impedida'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
expectJarvisRejection( // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    static fn () => ConversationRepository::append($db, $conversationId, 'system', 'não permitido'), // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'papel de mensagem indevido' // Declara ou continua um valor literal usado pela instrução em andamento.
); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$taskId = AdminTaskQueue::create($db, $admin1, 'Revisar denúncias', 'Somente análise manual'); // Atribui um valor à variável PHP $taskId.
assertJarvis($taskId > 0, 'atividade criada'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
assertJarvis(count(AdminTaskQueue::list($db, $admin1)) === 1, 'lista de atividades do dono'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
assertJarvis(AdminTaskQueue::list($db, $admin2) === [], 'nenhuma atividade de outro ADM'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
expectJarvisRejection( // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    static fn () => AdminTaskQueue::change($db, $admin2, $taskId, 'start'), // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'outro ADM não pode iniciar tarefa' // Declara ou continua um valor literal usado pela instrução em andamento.
); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
expectJarvisRejection( // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    static fn () => AdminTaskQueue::change($db, $admin1, $taskId, 'complete'), // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'não pode concluir antes de iniciar' // Declara ou continua um valor literal usado pela instrução em andamento.
); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertJarvis(AdminTaskQueue::change($db, $admin1, $taskId, 'start') === 'in_progress', // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'transição para em análise'); // Declara ou continua um valor literal usado pela instrução em andamento.
assertJarvis(AdminTaskQueue::change($db, $admin1, $taskId, 'complete') === 'done', // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'conclusão da tarefa'); // Declara ou continua um valor literal usado pela instrução em andamento.
expectJarvisRejection( // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    static fn () => AdminTaskQueue::change($db, $admin1, $taskId, 'cancel'), // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'tarefa concluída não pode ser cancelada' // Declara ou continua um valor literal usado pela instrução em andamento.
); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$audit = $db->query('SELECT action FROM jarvis_task_audit WHERE task_id = ' . $taskId . ' ORDER BY id') // Executa ou lê resultados de uma consulta ao banco.
    ->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
assertJarvis(array_column($audit, 'action') === ['created','started','completed'], // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'auditoria das transições'); // Declara ou continua um valor literal usado pela instrução em andamento.

assertJarvis(ConversationRepository::delete($db, $admin1, $conversationId), 'dono exclui conversa'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
// Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
$stmt = $db->prepare('SELECT COUNT(*) FROM jarvis_messages WHERE conversation_id = ?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
$stmt->bind_param('i', $conversationId); // Prepara, parametriza ou executa operação SQL por interface do banco.
$stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
$count = (int) $stmt->get_result()->fetch_row()[0]; // Executa ou lê resultados de uma consulta ao banco.
$stmt->close(); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
assertJarvis($count === 0, 'exclusão da conversa remove mensagens associadas'); // Continua expressão ou bloco pertencente a função expectJarvisRejection.
$db->close(); // Continua expressão ou bloco pertencente a função expectJarvisRejection.

$api = file_get_contents(dirname(__DIR__) . '/php/controllers/Jarvis/Api.php'); // Atribui um valor à variável PHP $api.
$widget = file_get_contents(dirname(__DIR__) . '/php/components/jarvis-admin-widget.php'); // Atribui um valor à variável PHP $widget.
$frontend = file_get_contents(dirname(__DIR__) . '/js/jarvis-admin.js'); // Atribui um valor à variável PHP $frontend.
assertJarvis(str_contains($api, "usuario_tipo") && str_contains($api, "jarvisCsrf"), // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'controle de ADM e CSRF preservados'); // Declara ou continua um valor literal usado pela instrução em andamento.
// Agora há Token 2 opcional e obrigatório quando a flag está ativa.
assertJarvis(str_contains($api, "AdminStepUp::enabled()") // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    && str_contains($api, "AdminStepUp::allowed('ai')"), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    'API protege JARVIS ao ativar Token 2'); // Declara ou continua um valor literal usado pela instrução em andamento.
assertJarvis(str_contains($widget, 'admin_security_ai.php'), // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'widget oferece desbloqueio seguro'); // Declara ou continua um valor literal usado pela instrução em andamento.
assertJarvis(!str_contains($frontend, 'DEVIN_JARVIS_API_KEY'), // Continua expressão ou bloco pertencente a função expectJarvisRejection.
    'frontend não contém credenciais de IA'); // Declara ou continua um valor literal usado pela instrução em andamento.
echo "JARVIS Admin: MySQL, permissão ADM, auditoria e Token 2 opcional OK\n"; // Produz saída ou conteúdo da resposta do programa.
