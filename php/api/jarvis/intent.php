<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/** Classificação semântica de consultas ADM: nenhuma operação de escrita. */
require_once __DIR__ . '/../../controllers/Jarvis/Api.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../controllers/Jarvis/JarvisSemanticIntent.php'; // Inclui dependência PHP necessária à execução do módulo.

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Allow: POST'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    jarvisJson(405, ['success' => false, 'message' => 'Método não permitido.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$adminId = jarvisAdmin(); // Atribui um valor à variável PHP $adminId.
jarvisCsrf(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
jarvisLimit($adminId, 'semantic-intent', 18); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$body = jarvisBody(2400); // Atribui um valor à variável PHP $body.
$message = $body['message'] ?? null; // Atribui um valor à variável PHP $message.
if (!is_string($message) || mb_strlen(trim($message), 'UTF-8') < 8 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    || mb_strlen($message, 'UTF-8') > 500) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    jarvisJson(400, ['success' => false, 'message' => 'Descreva a consulta em até 500 caracteres.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
session_write_close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

if (!ModelProvider::configured()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    jarvisJson(200, ['success' => true, 'intent' => null, 'status' => 'unavailable']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $intent = JarvisSemanticIntent::resolve($message); // Atribui um valor à variável PHP $intent.
    jarvisJson(200, ['success' => true, 'intent' => $intent, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'status' => $intent === null ? 'unclassified' : 'suggested']); // Declara ou continua um valor literal usado pela instrução em andamento.
} catch (JarvisModelException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JARVIS semantic intent: model reason=' . $exception->reason // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        . ' status=' . $exception->httpStatus); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    jarvisJson(200, ['success' => true, 'intent' => null, 'status' => 'unavailable']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JARVIS semantic intent: ' . get_class($exception)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    jarvisJson(200, ['success' => true, 'intent' => null, 'status' => 'unavailable']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
