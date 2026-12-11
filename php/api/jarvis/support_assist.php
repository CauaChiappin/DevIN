<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/**
 * Rascunho de suporte JARVIS sob solicitação explícita de um ADM.
 * Endpoint privado: não recebe o texto do chamado do navegador, nunca envia
 * mensagem ao usuário e não grava resposta nem modifica o ticket.
 */
require_once __DIR__ . '/../../controllers/Jarvis/Api.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../controllers/Jarvis/ModelProvider.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../controllers/Jarvis/SupportAiAssistant.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../controllers/SupportDesk.php'; // Inclui dependência PHP necessária à execução do módulo.

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Allow: POST'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    jarvisJson(405, ['success' => false, 'message' => 'Método não permitido.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$adminId = jarvisAdmin(); // Atribui um valor à variável PHP $adminId.
jarvisCsrf(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$payload = jarvisBody(2048); // Atribui um valor à variável PHP $payload.
if (($payload['action'] ?? '') !== 'draft' || ($payload['consent'] ?? null) !== true) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    jarvisJson(400, ['success' => false, 'message' => 'Confirme o envio do contexto anonimizado à IA.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$ticketId = filter_var($payload['ticket_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]); // Atribui um valor à variável PHP $ticketId.
if ($ticketId === false || $ticketId === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    jarvisJson(400, ['success' => false, 'message' => 'Selecione um chamado válido.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
if (!ModelProvider::configured()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    jarvisJson(503, ['success' => false, 'message' => 'JARVIS não configurado no servidor. Configure o provedor de IA.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
jarvisLimit($adminId, 'support-draft', 10); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

// Encerra a sessão antes da chamada remota para não bloquear outras abas do ADM.
session_write_close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $detail = SupportDesk::detail($db, (int) $ticketId, ['tipo' => 'adm', 'id' => $adminId]); // Atribui um valor à variável PHP $detail.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $db->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (($detail['ticket']['status'] ?? '') === 'fechado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jarvisJson(409, ['success' => false, 'message' => 'Esse chamado está encerrado. Reabra o atendimento antes de pedir um rascunho.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (DomainException | InvalidArgumentException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    jarvisJson(404, ['success' => false, 'message' => 'Chamado não encontrado ou indisponível.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JARVIS suporte: falha na leitura autorizada (' . get_class($exception) . ').'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    jarvisJson(503, ['success' => false, 'message' => 'Não foi possível consultar o chamado.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $response = ModelProvider::chatWithMeta(SupportAiAssistant::messages($detail)); // Atribui um valor à variável PHP $response.
    $draft = mb_substr(trim((string) $response['reply']), 0, 2500, 'UTF-8'); // Atribui um valor à variável PHP $draft.
    if ($draft === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jarvisJson(503, ['success' => false, 'message' => 'O JARVIS não retornou uma sugestão utilizável.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    error_log('JARVIS suporte: sugestão solicitada pelo ADM ' . $adminId . ' para chamado ' . (int) $ticketId . '.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    jarvisJson(200, [ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'success' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
        'draft' => $draft, // Declara ou continua um valor literal usado pela instrução em andamento.
        'ticket_id' => (int) $ticketId, // Declara ou continua um valor literal usado pela instrução em andamento.
        'model' => (string) ($response['model'] ?? 'desconhecido'), // Declara ou continua um valor literal usado pela instrução em andamento.
        'provider' => (string) ($response['provider'] ?? 'desconhecido'), // Declara ou continua um valor literal usado pela instrução em andamento.
        'requires_approval' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
    ]); // Finaliza expressão, lista, função ou bloco sintático.
} catch (JarvisModelException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    jarvisJson($exception->reason === 'rate_limit' ? 429 : 503, [ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'success' => false, // Declara ou continua um valor literal usado pela instrução em andamento.
        'message' => $exception->getMessage(), // Declara ou continua um valor literal usado pela instrução em andamento.
        'error_code' => $exception->reason, // Declara ou continua um valor literal usado pela instrução em andamento.
    ]); // Finaliza expressão, lista, função ou bloco sintático.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JARVIS suporte: provedor falhou (' . get_class($exception) . ').'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    jarvisJson(503, ['success' => false, 'message' => 'A IA está indisponível no momento. Tente novamente.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
