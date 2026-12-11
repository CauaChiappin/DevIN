<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/api/admin_security.php
 * Finalidade: admin security.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/../controllers/Security/AdminStepUp.php'; // Inclui dependência PHP necessária à execução do módulo.

header('Content-Type: application/json; charset=utf-8'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Cache-Control: no-store, private'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Referrer-Policy: no-referrer'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('X-Content-Type-Options: nosniff'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.

// Detalhe DevIN: Método securityJson: encapsula uma responsabilidade reutilizável do módulo no contexto de admin security. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function securityJson(int $status, array $data): never // Declara função/método securityJson, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    http_response_code($status); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); // Converte dados entre estrutura interna e representação JSON.
    exit; // Continua expressão ou bloco pertencente a função securityJson.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$method = $_SERVER['REQUEST_METHOD'] ?? ''; // Atribui um valor à variável PHP $method.
if (!in_array($method, ['GET','POST'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Allow: GET, POST'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    securityJson(405, ['success'=>false,'message'=>'Operação indisponível.']); // Continua expressão ou bloco pertencente a função securityJson.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $admin = AdminStepUp::adminId(); // Atribui um valor à variável PHP $admin.
    if (!AdminStepUp::enabled()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        securityJson(503, ['success'=>false,'message'=>'Verificação indisponível.']); // Continua expressão ou bloco pertencente a função securityJson.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if ($method === 'GET') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $scope = $_GET['scope'] ?? ''; // Atribui um valor à variável PHP $scope.
        if (!is_string($scope) || !in_array($scope, ['site','ai'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            securityJson(400, ['success'=>false,'message'=>'Operação inválida.']); // Continua expressão ou bloco pertencente a função securityJson.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $ready = AdminStepUp::allowed($scope); // Atribui um valor à variável PHP $ready.
        securityJson(200, [ // Continua expressão ou bloco pertencente a função securityJson.
            'success'=>true, // Declara ou continua um valor literal usado pela instrução em andamento.
            'unlocked'=>$ready, // Declara ou continua um valor literal usado pela instrução em andamento.
            'next_token'=>$ready ? null : ($scope === 'ai' ? AdminStepUp::nextAiToken() : 2), // Declara ou continua um valor literal usado pela instrução em andamento.
        ]); // Finaliza expressão, lista, função ou bloco sintático.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!verifyCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        securityJson(403, ['success'=>false,'message'=>'Solicitação inválida.']); // Continua expressão ou bloco pertencente a função securityJson.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 205000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        securityJson(413, ['success'=>false,'message'=>'Solicitação inválida.']); // Continua expressão ou bloco pertencente a função securityJson.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $raw = file_get_contents('php://input', false, null, 0, 205001); // Atribui um valor à variável PHP $raw.
    if (!is_string($raw) || strlen($raw) > 205000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        securityJson(413, ['success'=>false,'message'=>'Solicitação inválida.']); // Continua expressão ou bloco pertencente a função securityJson.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $body = json_decode($raw, true, 6, JSON_THROW_ON_ERROR); // Converte dados entre estrutura interna e representação JSON.
    if (!is_array($body) || !in_array($body['scope'] ?? null, ['site','ai'], true) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        || !is_string($body['token'] ?? null)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        securityJson(400, ['success'=>false,'message'=>'Solicitação inválida.']); // Continua expressão ou bloco pertencente a função securityJson.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $scope = $body['scope']; // Atribui um valor à variável PHP $scope.
    if (AdminStepUp::allowed($scope)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        securityJson(200, ['success'=>true,'unlocked'=>true,'next_token'=>null]); // Continua expressão ou bloco pertencente a função securityJson.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $token = $body['token']; // Atribui um valor à variável PHP $token.
    $valid = $scope === 'site' // Atribui um valor à variável PHP $valid.
        ? AdminStepUp::verifySite($token) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        : (AdminStepUp::nextAiToken() === 1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ? AdminStepUp::verifyAiFirst($token) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : AdminStepUp::verifyAiSecond($token)); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    unset($token, $body, $raw); // Continua expressão ou bloco pertencente a função securityJson.
    if (!$valid) securityJson(401, ['success'=>false,'message'=>'Token inválido.']); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    $unlocked = $scope === 'site' || AdminStepUp::allowed('ai'); // Atribui um valor à variável PHP $unlocked.
    securityJson(200, [ // Continua expressão ou bloco pertencente a função securityJson.
        'success'=>true,'unlocked'=>$unlocked, // Declara ou continua um valor literal usado pela instrução em andamento.
        'next_token'=>$unlocked ? null : 2, // Declara ou continua um valor literal usado pela instrução em andamento.
    ]); // Finaliza expressão, lista, função ou bloco sintático.
} catch (JsonException | InvalidArgumentException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    securityJson(400, ['success'=>false,'message'=>'Solicitação inválida.']); // Continua expressão ou bloco pertencente a função securityJson.
} catch (DomainException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    securityJson(401, ['success'=>false,'message'=>'Acesso não autorizado.']); // Continua expressão ou bloco pertencente a função securityJson.
} catch (RuntimeException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('ADMIN stepup unavailable: ' . get_class($exception)); // Continua expressão ou bloco pertencente a função securityJson.
    securityJson(429, ['success'=>false,'message'=>'Verificação temporariamente indisponível.']); // Continua expressão ou bloco pertencente a função securityJson.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('ADMIN stepup error: ' . get_class($exception)); // Continua expressão ou bloco pertencente a função securityJson.
    securityJson(503, ['success'=>false,'message'=>'Não foi possível verificar.']); // Continua expressão ou bloco pertencente a função securityJson.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
