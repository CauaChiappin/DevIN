<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Privacy/AccessLogService.php
 * Finalidade: access log service.
 * Domínio: privacidade e proteção de dados.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/PrivacyContext.php'; // Inclui dependência PHP necessária à execução do módulo.

/**
 * Marco Civil: registro de acesso à aplicação não equivale a log de auditoria.
 * Preserva IP recuperável (inet6_aton) quando o art. 15 for aplicável.
 * Não é ativado globalmente nesta fase; configurar middleware na fase 4.
 */
final class AccessLogService // Declara o tipo AccessLogService e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Método cleanPath: encapsula uma responsabilidade reutilizável do módulo no contexto de access log service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function cleanPath(string $requestUri): string // Declara função/método cleanPath, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $path = parse_url($requestUri, PHP_URL_PATH); // Atribui um valor à variável PHP $path.
        if (!is_string($path) || $path === '') return '/'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        // Sem query string, cookies, fragmentos nem dados de formulários.
        $path = preg_replace('/[\x00-\x1F\x7F]/', '', $path); // Atribui um valor à variável PHP $path.
        return substr((string) $path, 0, 255) ?: '/'; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método record: registra evidências para acompanhamento no contexto de access log service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function record( // Declara função/método record, com seus parâmetros e comportamento.
        mysqli $db, // Continua expressão ou bloco pertencente a função record.
        string $clientIp, // Continua expressão ou bloco pertencente a função record.
        string $method, // Continua expressão ou bloco pertencente a função record.
        string $requestUri, // Continua expressão ou bloco pertencente a função record.
        int $status, // Continua expressão ou bloco pertencente a função record.
        ?string $actorType = null, // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ?int $actorId = null // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    ): int { // Continua expressão ou bloco pertencente a função record.
        if (!filter_var($clientIp, FILTER_VALIDATE_IP)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Endereço de acesso inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $method = strtoupper($method); // Atribui um valor à variável PHP $method.
        if (!in_array($method, ['GET','HEAD','POST','PUT','PATCH','DELETE','OPTIONS'], true) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || $status < 100 || $status > 599) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Método ou status inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($actorType !== null) PrivacyContext::validateAccount($actorType, $actorId ?? 0); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        elseif ($actorId !== null) throw new InvalidArgumentException('Ator inválido.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        $path = self::cleanPath($requestUri); // Atribui um valor à variável PHP $path.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
            'INSERT INTO app_access_logs ' // Declara ou continua um valor literal usado pela instrução em andamento.
            . '(client_ip,accessed_at,method,path,http_status,actor_type,actor_id,delete_after) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . 'VALUES (INET6_ATON(?),UTC_TIMESTAMP(6),?,?,?,?,?,DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 6 MONTH))' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->bind_param('sssisi', $clientIp, $method, $path, $status, $actorType, $actorId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $insertId = (int) $db->insert_id; // Atribui um valor à variável PHP $insertId.
        $stmt->close(); // Continua expressão ou bloco pertencente a função record.
        return $insertId; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Usar somente REMOTE_ADDR do servidor, nunca cabeçalhos não confiáveis. */
    // Detalhe DevIN: Método recordCurrent: registra evidências para acompanhamento no contexto de access log service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function recordCurrent(mysqli $db, int $status, ?string $type = null, ?int $id = null): ?int // Declara função/método recordCurrent, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $ip = PrivacyContext::clientIp(); // Atribui um valor à variável PHP $ip.
        if ($ip === null) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return self::record( // Retorna ou produz resultado da função, conforme a expressão informada.
            $db, $ip, (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'), // Continua expressão ou bloco pertencente a função recordCurrent.
            (string) ($_SERVER['REQUEST_URI'] ?? '/'), $status, $type, $id // Continua expressão ou bloco pertencente a função recordCurrent.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
