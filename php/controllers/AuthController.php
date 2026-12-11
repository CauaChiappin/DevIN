<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/AuthController.php
 * Finalidade: autenticar usuários com validações e sessão.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * MÓDULO DEVIN — AUTH CONTROLLER.
 * Responsabilidade: parte do subsistema de dados de perfis, currículos, vagas e interações do DevIN.
 * Leia os métodos abaixo em sequência: entrada validada -> processamento ->
 * resposta ao chamador. Comentários detalhados descrevem decisões, limites
 * e efeitos colaterais; os comentários gerados por linha foram preservados.
 * Atenção: chamadas de banco e ações administrativas exigem autorização no
 * endpoint controlador; métodos isolados não constituem permissão para a IA.
 */


require_once __DIR__ . '/../config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../config/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../auth/Jwt.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/ProfileLanguagePreference.php'; // Inclui dependência PHP necessária à execução do módulo.

class AuthController // Declara o tipo AuthController e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // =====================================================
    // CRIAR SESSÃO E COOKIE JWT
    // =====================================================

    // Detalhamento DevIN: centraliza a operação «establishSession» no contexto de dados de perfis, currículos, vagas e interações do DevIN; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método establishSession: encapsula uma responsabilidade reutilizável do módulo no contexto de autenticar usuários com validações e sessão. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function establishSession(array $auth): void // Declara função/método establishSession, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Troca o ID da sessão após login para impedir reutilização de um identificador anterior.
        startSecureSession(); // Continua expressão ou bloco pertencente a função establishSession.
        secureSessionRegenerate(); // Continua expressão ou bloco pertencente a função establishSession.
        unset($_SESSION['arcade_unlock'], $_SESSION['admin_stepup_grant_site'], // Continua expressão ou bloco pertencente a função establishSession.
            $_SESSION['admin_stepup_grant_ai'], $_SESSION['admin_stepup_ai_stage'], // Continua expressão ou bloco pertencente a função establishSession.
            $_SESSION['admin_stepup_pending']); // Continua expressão ou bloco pertencente a função establishSession.

        // Mantém na sessão os dados usados pelos dashboards e marca os tempos de validade/atividade.
        $_SESSION['usuario_id']    = $auth['usuario']['id']; // Atribui propriedade, resultado ou associação de chave e valor.
        $_SESSION['usuario_nome']  = $auth['usuario']['nome']; // Atribui propriedade, resultado ou associação de chave e valor.
        $_SESSION['usuario_email'] = $auth['usuario']['email']; // Atribui propriedade, resultado ou associação de chave e valor.
        $_SESSION['usuario_tipo']  = $auth['usuario']['tipo']; // Atribui propriedade, resultado ou associação de chave e valor.
        $_SESSION['idioma']        = $auth['usuario']['idioma'] ?? 'pt-BR'; // Atribui propriedade, resultado ou associação de chave e valor.
        $_SESSION['logado']        = true; // Atribui propriedade, resultado ou associação de chave e valor.
        $_SESSION['auth_time']     = time(); // Atribui propriedade, resultado ou associação de chave e valor.
        $_SESSION['last_activity'] = time(); // Atribui propriedade, resultado ou associação de chave e valor.

        // Cookie JWT protegido
        setcookie( // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            JWT_COOKIE_NAME, // Continua expressão ou bloco pertencente a função establishSession.
            $auth['token'], // Continua expressão ou bloco pertencente a função establishSession.
            [ // Continua expressão ou bloco pertencente a função establishSession.
                'expires'  => time() + JWT_EXPIRATION_SECONDS, // Declara ou continua um valor literal usado pela instrução em andamento.
                'path'     => '/', // Declara ou continua um valor literal usado pela instrução em andamento.
                'secure'   => isSecureRequest(), // Declara ou continua um valor literal usado pela instrução em andamento.
                'httponly' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
                'samesite' => 'Lax', // Declara ou continua um valor literal usado pela instrução em andamento.
            ] // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // =====================================================
    // LOGIN
    // =====================================================

    // Detalhamento DevIN: registra auditoria a operação «login» no contexto de dados de perfis, currículos, vagas e interações do DevIN; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método login: registra evidências para acompanhamento no contexto de autenticar usuários com validações e sessão. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function login(string $email, string $senha): array // Declara função/método login, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Valida formato antes de consultar o banco e devolve sempre a mesma falha para credenciais incorretas.
        $emailValidado = filter_var($email, FILTER_VALIDATE_EMAIL); // Atribui um valor à variável PHP $emailValidado.

        if (!$emailValidado || trim($senha) === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Preencha e-mail e senha corretamente.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $usuario = self::findUserByEmail($conn, $emailValidado); // Atribui um valor à variável PHP $usuario.
            if ($usuario) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $usuario['idioma'] = ProfileLanguagePreference::load( // Atribui propriedade, resultado ou associação de chave e valor.
                    $conn, // Continua expressão ou bloco pertencente a função login.
                    $usuario['tipo'], // Continua expressão ou bloco pertencente a função login.
                    (int) $usuario['id'] // Continua expressão ou bloco pertencente a função login.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            $conn->close(); // Continua expressão ou bloco pertencente a função login.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // password_verify confere a senha contra o hash sem armazenar a senha original.
        // Detalhamento DevIN: Verificação de senha por hash, evitando comparar ou armazenar a senha em texto puro.
        // Detalhe DevIN: Valida uma senha contra o hash armazenado sem recuperar a senha original.
        if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('E-mail ou senha inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        return self::authenticationResult($usuario); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * A recuperação já verificou o código e gravou o hash para a conta identificada.
     * Reutiliza exatamente a sessão e o cookie JWT do login, sem nova busca por e-mail
     * (que poderia selecionar outro tipo de conta).
     */
    public static function establishRecoveredSession(array $usuario): void // Declara função/método establishRecoveredSession, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!in_array($usuario['tipo'] ?? '', ['pessoa', 'empresa'], true) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || (int)($usuario['id'] ?? 0) < 1) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Conta de recuperação inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::establishSession(self::authenticationResult($usuario)); // Continua expressão ou bloco pertencente a função establishRecoveredSession.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    private static function authenticationResult(array $usuario): array // Declara função/método authenticationResult, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Geração do Payload JWT
        // O JWT contém emissor, início, validade e ID/tipo; o middleware verifica esses campos em cada uso.
        $now = time(); // Atribui um valor à variável PHP $now.
        $payload = [ // Atribui um valor à variável PHP $payload.
            'iss'   => JWT_ISSUER, // Declara ou continua um valor literal usado pela instrução em andamento.
            'iat'   => $now, // Declara ou continua um valor literal usado pela instrução em andamento.
            'exp'   => $now + JWT_EXPIRATION_SECONDS, // Declara ou continua um valor literal usado pela instrução em andamento.
            'sub'   => (string) $usuario['id'], // Declara ou continua um valor literal usado pela instrução em andamento.
            'tipo'  => $usuario['tipo'], // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.

        $token = Jwt::encode($payload, JWT_SECRET); // Atribui um valor à variável PHP $token.

        return [ // Retorna ou produz resultado da função, conforme a expressão informada.
            'token'   => $token, // Declara ou continua um valor literal usado pela instrução em andamento.
            'usuario' => [ // Declara ou continua um valor literal usado pela instrução em andamento.
                'id'     => $usuario['id'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'nome'   => $usuario['nome'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'email'  => $usuario['email'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'tipo'   => $usuario['tipo'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'idioma' => $usuario['idioma'], // Declara ou continua um valor literal usado pela instrução em andamento.
            ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // =====================================================
    // PROCURAR USUÁRIO PELO EMAIL
    // =====================================================

    // Detalhamento DevIN: localiza a operação «findUserByEmail» no contexto de dados de perfis, currículos, vagas e interações do DevIN; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método findUserByEmail: consulta e organiza dados sem presumir que o resultado seja único no contexto de autenticar usuários com validações e sessão. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    private static function findUserByEmail(mysqli $conn, string $email): ?array // Declara função/método findUserByEmail, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $sources = [ // Atribui um valor à variável PHP $sources.
            ['table' => 'administrador', 'type' => 'adm'], // Continua expressão ou bloco pertencente a função findUserByEmail.
            ['table' => 'empresa',       'type' => 'empresa'], // Continua expressão ou bloco pertencente a função findUserByEmail.
            ['table' => 'pessoa',        'type' => 'pessoa'], // Continua expressão ou bloco pertencente a função findUserByEmail.
        ]; // Finaliza expressão, lista, função ou bloco sintático.

        // As tabelas vêm de uma lista fixa, enquanto o e-mail é vinculado como parâmetro.
        foreach ($sources as $source) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $sql = "SELECT * FROM {$source['table']} WHERE email = ? LIMIT 1"; // Atribui um valor à variável PHP $sql.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $conn->prepare($sql); // Prepara, parametriza ou executa operação SQL por interface do banco.

            if (!$stmt) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                continue; // Controla a continuação ou saída de laço/seleção.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $stmt->bind_param('s', $email); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $result = $stmt->get_result(); // Executa ou lê resultados de uma consulta ao banco.

            if ($result && $result->num_rows === 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $row = $result->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função findUserByEmail.

                // Never accept legacy/plaintext password columns as credentials.
                $senhaHash = $row['senha_hash'] ?? null; // Atribui um valor à variável PHP $senhaHash.

                if (!$senhaHash) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    continue; // Controla a continuação ou saída de laço/seleção.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                return [ // Retorna ou produz resultado da função, conforme a expressão informada.
                    'id'         => self::extractId($row), // Declara ou continua um valor literal usado pela instrução em andamento.
                    'nome'       => $row['nome'] ?? '', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'email'      => $row['email'] ?? $email, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'senha_hash' => $senhaHash, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'tipo'       => $source['type'], // Declara ou continua um valor literal usado pela instrução em andamento.
                ]; // Finaliza expressão, lista, função ou bloco sintático.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $stmt->close(); // Continua expressão ou bloco pertencente a função findUserByEmail.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        return null; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // =====================================================
    // EXTRAIR ID DINAMICAMENTE
    // =====================================================

    // Detalhamento DevIN: centraliza a operação «extractId» no contexto de dados de perfis, currículos, vagas e interações do DevIN; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método extractId: encapsula uma responsabilidade reutilizável do módulo no contexto de autenticar usuários com validações e sessão. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    private static function extractId(array $row): int // Declara função/método extractId, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Os esquemas usam nomes de chave diferentes, então procura as colunas de ID conhecidas.
        $keys = ['id', 'id_administrador', 'id_empresa', 'id_pessoa']; // Atribui um valor à variável PHP $keys.

        foreach ($keys as $key) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            if (isset($row[$key])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                return (int) $row[$key]; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        foreach ($row as $key => $value) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            if (str_starts_with($key, 'id_')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                return (int) $value; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        return 0; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // =====================================================
    // REDIRECIONAMENTO POR PERFIL
    // =====================================================

    // Detalhamento DevIN: centraliza a operação «redirectByUserType» no contexto de dados de perfis, currículos, vagas e interações do DevIN; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método redirectByUserType: encapsula uma responsabilidade reutilizável do módulo no contexto de autenticar usuários com validações e sessão. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function redirectByUserType(string $tipo): string // Declara função/método redirectByUserType, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Roteia cada perfil para o painel correspondente e usa a página inicial como fallback.
        $baseUrl = defined('APP_BASE_URL') ? APP_BASE_URL : ''; // Atribui um valor à variável PHP $baseUrl.

        $routes = [ // Atribui um valor à variável PHP $routes.
            'adm'     => $baseUrl . '/php/adm.php', // Declara ou continua um valor literal usado pela instrução em andamento.
            'empresa' => $baseUrl . '/php/empresa.php', // Declara ou continua um valor literal usado pela instrução em andamento.
            'pessoa'  => $baseUrl . '/php/pessoa.php', // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.

        return $routes[$tipo] ?? ($baseUrl . '/php/index.php'); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
