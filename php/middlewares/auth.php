<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/middlewares/auth.php
 * Finalidade: auth.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/../config/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../auth/Jwt.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../config/security.php'; // Inclui dependência PHP necessária à execução do módulo.

/**
 * Extrai o token JWT dos cabeçalhos HTTP ou do Cookie.
 */
// Detalhe DevIN: Método getBearerToken: consulta e organiza dados sem presumir que o resultado seja único no contexto de auth. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function getBearerToken(): ?string // Declara função/método getBearerToken, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $authorization = ''; // Atribui um valor à variável PHP $authorization.

    if (function_exists('getallheaders')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $headers = array_change_key_case(getallheaders(), CASE_LOWER); // Atribui um valor à variável PHP $headers.
        $authorization = $headers['authorization'] ?? ''; // Atribui um valor à variável PHP $authorization.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (empty($authorization)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ''; // Atribui um valor à variável PHP $authorization.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // APIs aceitam Bearer no cabeçalho; páginas web podem usar o cookie HttpOnly.
    if (preg_match('/Bearer\s+(.+)/i', $authorization, $matches)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return trim($matches[1]); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return $_COOKIE[JWT_COOKIE_NAME] ?? null; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/**
 * Decodifica o token JWT do usuário autenticado.
 */
// Detalhe DevIN: Método authUser: encapsula uma responsabilidade reutilizável do módulo no contexto de auth. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function authUser(): array // Declara função/método authUser, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $token = getBearerToken(); // Atribui um valor à variável PHP $token.

    if (!$token) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new RuntimeException('Token não informado.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return Jwt::decode($token, JWT_SECRET); // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/**
 * Middleware para proteger rotas da API REST (retorna JSON 401 em caso de falha).
 */
// Detalhe DevIN: Método requireAuth: verifica condições antes de liberar o próximo passo no contexto de auth. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function requireAuth(): array // Declara função/método requireAuth, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Middleware de API: converte falhas de token em HTTP 401 JSON e interrompe a execução protegida.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        return authUser(); // Retorna ou produz resultado da função, conforme a expressão informada.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        http_response_code(401); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        header('Content-Type: application/json; charset=utf-8'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        echo json_encode(['erro' => 'Não autorizado.'], JSON_UNESCAPED_UNICODE); // Converte dados entre estrutura interna e representação JSON.
        exit; // Continua expressão ou bloco pertencente a função requireAuth.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/**
 * Protege páginas PHP renderizadas no navegador usando a sessão.
 * O middleware também valida o tipo de usuário para impedir acesso
 * direto a dashboards de outro perfil.
 */
// Detalhe DevIN: Método requireWebAuth: verifica condições antes de liberar o próximo passo no contexto de auth. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function requireWebAuth(?string $tipoEsperado = null): array // Declara função/método requireWebAuth, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    /* Middleware de páginas: verifica sessão, expiração e tipo de conta antes de fornecer
     * os dados autenticados ao restante do script. */
    startSecureSession(); // Continua expressão ou bloco pertencente a função requireWebAuth.

    $loginUrl = APP_BASE_URL . '/php/login.php'; // Atribui um valor à variável PHP $loginUrl.

    if (!empty($_SESSION['logado'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $now = time(); // Atribui um valor à variável PHP $now.
        $lastActivity = (int) ($_SESSION['last_activity'] ?? 0); // Atribui um valor à variável PHP $lastActivity.
        $authTime = (int) ($_SESSION['auth_time'] ?? 0); // Atribui um valor à variável PHP $authTime.

        // Encerra sessões inativas após 30 min e sessões com mais de 12 horas.
        if ($lastActivity === 0 || $authTime === 0 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || $now - $lastActivity > 1800 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || $now - $authTime > 43200 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ) { // Continua expressão ou bloco pertencente a função requireWebAuth.
            $_SESSION = []; // Atribui um valor à variável PHP $_SESSION.
            session_destroy(); // Continua expressão ou bloco pertencente a função requireWebAuth.
            header('Location: ' . $loginUrl . '?erro=sessao_expirada'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Continua expressão ou bloco pertencente a função requireWebAuth.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $_SESSION['last_activity'] = $now; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (empty($_SESSION['logado']) || empty($_SESSION['usuario_id'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        header('Location: ' . $loginUrl); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit; // Continua expressão ou bloco pertencente a função requireWebAuth.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $tipo = (string) ($_SESSION['usuario_tipo'] ?? ''); // Atribui um valor à variável PHP $tipo.

    // Usuários autenticados são enviados ao painel do próprio perfil, sem acesso cruzado.
    if ($tipoEsperado !== null && $tipo !== $tipoEsperado) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $rotas = [ // Atribui um valor à variável PHP $rotas.
            'adm'     => APP_BASE_URL . '/php/adm.php', // Declara ou continua um valor literal usado pela instrução em andamento.
            'empresa' => APP_BASE_URL . '/php/empresa.php', // Declara ou continua um valor literal usado pela instrução em andamento.
            'pessoa'  => APP_BASE_URL . '/php/pessoa.php', // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.

        $redirectUrl = $rotas[$tipo] ?? $loginUrl; // Atribui um valor à variável PHP $redirectUrl.
        header('Location: ' . $redirectUrl); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit; // Continua expressão ou bloco pertencente a função requireWebAuth.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return [ // Retorna ou produz resultado da função, conforme a expressão informada.
        'id'    => (int) $_SESSION['usuario_id'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'nome'  => (string) ($_SESSION['usuario_nome'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
        'email' => (string) ($_SESSION['usuario_email'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
        'tipo'  => $tipo, // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/**
 * Protege especificamente o dashboard da pessoa.
 * A conta só pode entrar no dashboard depois que existir um currículo.
 */
// Detalhe DevIN: Método requirePessoaComCurriculo: verifica condições antes de liberar o próximo passo no contexto de auth. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function requirePessoaComCurriculo(): array // Declara função/método requirePessoaComCurriculo, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Reaproveita as verificações de sessão e acrescenta a regra de currículo obrigatório.
    $usuario = requireWebAuth('pessoa'); // Atribui um valor à variável PHP $usuario.
    $possuiCurriculo = false; // Atribui um valor à variável PHP $possuiCurriculo.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
        // O dashboard só fica disponível depois que existe currículo associado à conta.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $conn->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
            'SELECT id_curriculo FROM curriculo WHERE id_pessoa = ? LIMIT 1' // Declara ou continua um valor literal usado pela instrução em andamento.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($stmt) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $stmt->bind_param('i', $usuario['id']); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $resultado = $stmt->get_result(); // Executa ou lê resultados de uma consulta ao banco.
            $possuiCurriculo = $resultado && $resultado->num_rows > 0; // Atribui um valor à variável PHP $possuiCurriculo.
            $stmt->close(); // Continua expressão ou bloco pertencente a função requirePessoaComCurriculo.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $conn->close(); // Continua expressão ou bloco pertencente a função requirePessoaComCurriculo.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('Erro ao verificar currículo: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função requirePessoaComCurriculo.
        http_response_code(500); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit('Não foi possível verificar o cadastro do currículo.'); // Continua expressão ou bloco pertencente a função requirePessoaComCurriculo.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (!$possuiCurriculo) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        header('Location: ' . APP_BASE_URL . '/php/cadastrar_curriculo.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit; // Continua expressão ou bloco pertencente a função requirePessoaComCurriculo.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return $usuario; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
