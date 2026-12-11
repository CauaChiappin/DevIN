<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Jarvis/Api.php
 * Finalidade: api.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * MÓDULO DEVIN — API.
 * Responsabilidade: parte do subsistema de orquestração das ferramentas e respostas do JARVIS para administradores.
 * Leia os métodos abaixo em sequência: entrada validada -> processamento ->
 * resposta ao chamador. Comentários detalhados descrevem decisões, limites
 * e efeitos colaterais; os comentários gerados por linha foram preservados.
 * Atenção: chamadas de banco e ações administrativas exigem autorização no
 * endpoint controlador; métodos isolados não constituem permissão para a IA.
 */


require_once __DIR__ . '/../../middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../config/RateLimiter.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../Security/AdminStepUp.php'; // Inclui dependência PHP necessária à execução do módulo.

// Detalhamento DevIN: centraliza a operação «jarvisJson» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
// Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
// Detalhe DevIN: Método jarvisJson: encapsula uma responsabilidade reutilizável do módulo no contexto de api. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function jarvisJson(int $status, array $data): never // Declara função/método jarvisJson, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    http_response_code($status); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    header('Content-Type: application/json; charset=utf-8'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    header('Cache-Control: no-store, private'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    header('X-Content-Type-Options: nosniff'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); // Converte dados entre estrutura interna e representação JSON.
    exit; // Continua expressão ou bloco pertencente a função jarvisJson.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/** JSON 401/403, sem redirecionar o fetch do widget à página de login. */
// Detalhamento DevIN: centraliza a operação «jarvisAdmin» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
// Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
// Detalhe DevIN: Método jarvisAdmin: encapsula uma responsabilidade reutilizável do módulo no contexto de api. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function jarvisAdmin(): int // Declara função/método jarvisAdmin, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    startSecureSession(); // Continua expressão ou bloco pertencente a função jarvisAdmin.
    $now = time(); // Atribui um valor à variável PHP $now.
    $last = (int) ($_SESSION['last_activity'] ?? 0); // Atribui um valor à variável PHP $last.
    $authTime = (int) ($_SESSION['auth_time'] ?? 0); // Atribui um valor à variável PHP $authTime.
    $id = (int) ($_SESSION['usuario_id'] ?? 0); // Atribui um valor à variável PHP $id.
    if (empty($_SESSION['logado']) || $last <= 0 || $authTime <= 0 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        || $now - $last > 1800 || $now - $authTime > 43200) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        jarvisJson(401, ['success' => false, 'message' => 'Sessão expirada. Faça login novamente.']); // Continua expressão ou bloco pertencente a função jarvisAdmin.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (($_SESSION['usuario_tipo'] ?? null) !== 'adm' || $id <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jarvisJson(403, ['success' => false, 'message' => 'Acesso exclusivo para administradores.']); // Continua expressão ou bloco pertencente a função jarvisAdmin.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Verifica existência da conta ADM para impedir o uso de uma sessão de conta removida.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare('SELECT id_administrador FROM administrador WHERE id_administrador = ? LIMIT 1'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $valid = $stmt->get_result()->fetch_row() !== null; // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função jarvisAdmin.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            $db->close(); // Continua expressão ou bloco pertencente a função jarvisAdmin.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('JARVIS admin verification: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função jarvisAdmin.
        jarvisJson(503, ['success' => false, 'message' => 'Não foi possível validar a conta administrativa.']); // Continua expressão ou bloco pertencente a função jarvisAdmin.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!$valid) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jarvisJson(403, ['success' => false, 'message' => 'Conta administrativa não encontrada.']); // Continua expressão ou bloco pertencente a função jarvisAdmin.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Segundo fator obrigatório somente após provisionamento e ativação.
    // Verificação feita por solicitação no servidor, nunca apenas na interface.
    if (AdminStepUp::enabled()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            if (!AdminStepUp::allowed('ai')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                jarvisJson(403, [ // Continua expressão ou bloco pertencente a função jarvisAdmin.
                    'success' => false, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'message' => 'Verificação adicional necessária para o JARVIS. Abra Desbloquear IA no painel.', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'error_code' => 'stepup_required', // Declara ou continua um valor literal usado pela instrução em andamento.
                ]); // Finaliza expressão, lista, função ou bloco sintático.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            error_log('JARVIS step-up check: ' . get_class($exception)); // Continua expressão ou bloco pertencente a função jarvisAdmin.
            jarvisJson(503, ['success' => false, 'message' => 'Verificação adicional temporariamente indisponível.']); // Continua expressão ou bloco pertencente a função jarvisAdmin.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $_SESSION['last_activity'] = $now; // Atribui propriedade, resultado ou associação de chave e valor.
    // A sessão ADM, a existência da conta e os limites de uso já foram validados.
    return $id; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhamento DevIN: centraliza a operação «jarvisCsrf» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
// Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
// Detalhe DevIN: Método jarvisCsrf: encapsula uma responsabilidade reutilizável do módulo no contexto de api. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function jarvisCsrf(): void // Declara função/método jarvisCsrf, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!verifyCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jarvisJson(403, ['success' => false, 'message' => 'Token de segurança inválido. Atualize a página.']); // Continua expressão ou bloco pertencente a função jarvisCsrf.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhamento DevIN: centraliza a operação «jarvisBody» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
// Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
// Detalhe DevIN: Método jarvisBody: encapsula uma responsabilidade reutilizável do módulo no contexto de api. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function jarvisBody(int $maxBytes = 18000): array // Declara função/método jarvisBody, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0); // Atribui um valor à variável PHP $length.
    if ($length > $maxBytes) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jarvisJson(413, ['success' => false, 'message' => 'Solicitação muito grande.']); // Continua expressão ou bloco pertencente a função jarvisBody.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $raw = file_get_contents('php://input', false, null, 0, $maxBytes + 1); // Atribui um valor à variável PHP $raw.
    if (!is_string($raw) || strlen($raw) > $maxBytes) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jarvisJson(413, ['success' => false, 'message' => 'Solicitação muito grande.']); // Continua expressão ou bloco pertencente a função jarvisBody.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $decoded = json_decode($raw, true, 16, JSON_THROW_ON_ERROR); // Converte dados entre estrutura interna e representação JSON.
    } catch (JsonException $exception) { // Captura exceção ou erro para tratar a falha de execução.
        jarvisJson(400, ['success' => false, 'message' => 'JSON inválido.']); // Continua expressão ou bloco pertencente a função jarvisBody.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!is_array($decoded)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jarvisJson(400, ['success' => false, 'message' => 'Corpo inválido.']); // Continua expressão ou bloco pertencente a função jarvisBody.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return $decoded; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhamento DevIN: centraliza a operação «jarvisLimit» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
// Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
// Detalhe DevIN: Método jarvisLimit: encapsula uma responsabilidade reutilizável do módulo no contexto de api. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function jarvisLimit(int $adminId, string $scope, int $limit = 30): void // Declara função/método jarvisLimit, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        if (RateLimiter::consume('jarvis:' . $scope . ':' . $adminId, $limit, 3600) > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            jarvisJson(429, ['success' => false, 'message' => 'Limite de solicitações atingido.']); // Continua expressão ou bloco pertencente a função jarvisLimit.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('JARVIS rate limiter: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função jarvisLimit.
        jarvisJson(503, ['success' => false, 'message' => 'Limite de uso temporariamente indisponível.']); // Continua expressão ou bloco pertencente a função jarvisLimit.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
