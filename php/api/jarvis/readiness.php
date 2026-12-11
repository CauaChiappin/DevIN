<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/**
 * Diagnóstico somente leitura: identifica os pré-requisitos para habilitar
 * ferramentas JARVIS com segurança. Jamais retorna API keys ou credenciais.
 */
require_once __DIR__ . '/../../controllers/Jarvis/Api.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../controllers/Jarvis/ModelProvider.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../controllers/Security/AdminRolePolicy.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../controllers/Security/AdminStepUp.php'; // Inclui dependência PHP necessária à execução do módulo.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') jarvisJson(405,['success'=>false,'message'=>'Método não permitido.']); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
$adminId=jarvisAdmin(); // O servidor revalida sessão e confirmação adicional quando exigida.
jarvisLimit($adminId,'readiness',30); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$enabled=static fn(string $key): bool => // Atribui um valor à variável PHP $enabled.
    (string)($_ENV[$key] ?? $_SERVER[$key] ?? getenv($key) ?: '0')==='1'; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
// Diagnóstico de modelo autorizado a ADM; nunca incluir qualquer API key.
$modelProvider=strtolower(trim((string)($_ENV['DEVIN_JARVIS_PROVIDER'] // Atribui um valor à variável PHP $modelProvider.
    ?? $_SERVER['DEVIN_JARVIS_PROVIDER'] ?? getenv('DEVIN_JARVIS_PROVIDER') ?: ''))); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$modelId=trim((string)($_ENV['DEVIN_JARVIS_MODEL'] // Atribui um valor à variável PHP $modelId.
    ?? $_SERVER['DEVIN_JARVIS_MODEL'] ?? getenv('DEVIN_JARVIS_MODEL') ?: '')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$modelDiagnostic=[ // Atribui um valor à variável PHP $modelDiagnostic.
    'mode'=>ModelProvider::mode(), // Declara ou continua um valor literal usado pela instrução em andamento.
    'local_configured'=>ModelProvider::localConfigured(), // Declara ou continua um valor literal usado pela instrução em andamento.
    'effective_remote_model'=>mb_substr(ModelProvider::remoteModel(),0,120,'UTF-8'), // Declara ou continua um valor literal usado pela instrução em andamento.
    'remote_fallback_enabled'=>ModelProvider::mode()==='hybrid' && ModelProvider::configured(), // Atribui um valor à variável PHP $modelDiagnostic.
    'provider'=>$modelProvider, // Declara ou continua um valor literal usado pela instrução em andamento.
    'model'=>mb_substr($modelId,0,120,'UTF-8'), // Declara ou continua um valor literal usado pela instrução em andamento.
    'model_identifier_valid'=>ModelRouter::validModel($modelId), // Declara ou continua um valor literal usado pela instrução em andamento.
    'free_only_policy'=>$modelProvider === 'openrouter', // Declara ou continua um valor literal usado pela instrução em andamento.
    'free_router_recovery'=>$modelProvider === 'openrouter' && $modelId !== 'openrouter/free', // Declara ou continua um valor literal usado pela instrução em andamento.
    'curl_available'=>function_exists('curl_init'), // Declara ou continua um valor literal usado pela instrução em andamento.
    'live_provider_checked'=>false, // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
$flags=[ // Atribui um valor à variável PHP $flags.
    'chat_model_configured'=>ModelProvider::configured(), // Declara ou continua um valor literal usado pela instrução em andamento.
    'tools_enabled'=>$enabled('DEVIN_JARVIS_ACTIONS_ENABLED'), // Declara ou continua um valor literal usado pela instrução em andamento.
    'supervised_deletions_enabled'=>$enabled('DEVIN_JARVIS_DELETIONS_ENABLED'), // Declara ou continua um valor literal usado pela instrução em andamento.
    'admin_roles_enabled'=>AdminRolePolicy::enabled(), // Declara ou continua um valor literal usado pela instrução em andamento.
    'stepup_enabled'=>AdminStepUp::enabled(), // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
$required=['jarvis_conversations','jarvis_messages','jarvis_tasks','jarvis_task_audit', // Atribui um valor à variável PHP $required.
    'jarvis_action_events','jarvis_platform_outbox','jarvis_moderation_audit']; // Declara ou continua um valor literal usado pela instrução em andamento.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $db=getDatabaseConnection(); // Atribui um valor à variável PHP $db.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $present=[]; // Atribui um valor à variável PHP $present.
        $stmt=$db->prepare('SELECT TABLE_NAME FROM information_schema.TABLES
            WHERE TABLE_SCHEMA=DATABASE()'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $table) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $present[(string)$table['TABLE_NAME']]=true; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $db->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $missing=array_values(array_filter($required,static fn($table)=>!isset($present[$table]))); // Atribui um valor à variável PHP $missing.
    $flags['schema_ready']=$missing===[]; // Atribui propriedade, resultado ou associação de chave e valor.
    jarvisJson(200,['success'=>true,'flags'=>$flags,'model_diagnostic'=>$modelDiagnostic,'missing_tables'=>$missing, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'ready_for_controlled_actions'=>$flags['tools_enabled'] && $flags['schema_ready'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'note'=>'Diagnóstico de configuração; não testa SMTP, disponibilidade da IA nem autorização granular.']); // Declara ou continua um valor literal usado pela instrução em andamento.
} catch(Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JARVIS readiness failed: '.get_class($error)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    jarvisJson(503,['success'=>false,'message'=>'Não foi possível verificar os pré-requisitos do JARVIS.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
