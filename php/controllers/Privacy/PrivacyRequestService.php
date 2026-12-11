<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Privacy/PrivacyRequestService.php
 * Finalidade: privacy request service.
 * Domínio: privacidade e proteção de dados.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/PrivacyContext.php'; // Inclui dependência PHP necessária à execução do módulo.

/** Fase 1: protocolo de solicitação e acompanhamento; endpoints do titular na Fase 3. */
final class PrivacyRequestService // Declara o tipo PrivacyRequestService e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    private const TYPES = [ // Define membro, visibilidade ou método de uma classe.
        'access','portability','rectification','erasure','anonymization', // Declara ou continua um valor literal usado pela instrução em andamento.
        'objection','consent_withdrawal','other' // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    /** Cria para conta autenticada após validação da sessão pelo controlador. */
    // Detalhe DevIN: Método create: cria registros após checagem da entrada no contexto de privacy request service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function create(mysqli $db, string $accountType, int $accountId, string $requestType): string // Declara função/método create, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        PrivacyContext::validateAccount($accountType, $accountId); // Continua expressão ou bloco pertencente a função create.
        if (!in_array($requestType, self::TYPES, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Direito solicitado inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        PrivacyContext::requireAccount($db, $accountType, $accountId); // Continua expressão ou bloco pertencente a função create.
        $reference = bin2hex(random_bytes(16)); // Atribui um valor à variável PHP $reference.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
            'INSERT INTO privacy_requests ' // Declara ou continua um valor literal usado pela instrução em andamento.
            . '(public_reference,account_type,account_id,request_type,status,requested_at) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . "VALUES (?,?,?,?,'received',UTC_TIMESTAMP(6))" // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->bind_param('ssis', $reference, $accountType, $accountId, $requestType); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função create.
        return $reference; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Uma pessoa/empresa nunca obtém solicitações de outras contas por ID. */
    // Detalhe DevIN: Método listOwn: consulta e organiza dados sem presumir que o resultado seja único no contexto de privacy request service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function listOwn(mysqli $db, string $accountType, int $accountId): array // Declara função/método listOwn, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        PrivacyContext::validateAccount($accountType, $accountId); // Continua expressão ou bloco pertencente a função listOwn.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
            'SELECT public_reference,request_type,status,requested_at,resolved_at ' // Declara ou continua um valor literal usado pela instrução em andamento.
            . 'FROM privacy_requests WHERE account_type = ? AND account_id = ? ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . 'ORDER BY id DESC LIMIT 50' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->bind_param('si', $accountType, $accountId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função listOwn.
        return $rows; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * Revisão exclusivamente por admin autenticado; transições irreversíveis
     * exigem justificativa por CÓDIGO controlado, sem texto pessoal no log.
     * A marca 'completed' atesta conclusão do processo externo, NÃO executa eliminação.
     */
    // Detalhe DevIN: Método updateStatus: modifica apenas os dados previstos pela operação no contexto de privacy request service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function updateStatus( // Declara função/método updateStatus, com seus parâmetros e comportamento.
        mysqli $db, int $adminId, int $requestId, string $next, ?string $basisCode = null // Continua expressão ou bloco pertencente a função updateStatus.
    ): void { // Continua expressão ou bloco pertencente a função updateStatus.
        PrivacyContext::validateAccount('adm', $adminId); // Continua expressão ou bloco pertencente a função updateStatus.
        if ($requestId < 1) throw new InvalidArgumentException('Solicitação inválida.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $allowed = [ // Atribui um valor à variável PHP $allowed.
            'received' => ['verifying_identity'], // Declara ou continua um valor literal usado pela instrução em andamento.
            'verifying_identity' => ['under_review'], // Declara ou continua um valor literal usado pela instrução em andamento.
            'under_review' => ['completed','denied'], // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
        if ($basisCode !== null && preg_match('/^[a-z0-9_:-]{1,80}$/D', $basisCode) !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Código de justificativa inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (in_array($next, ['completed','denied'], true) && !$basisCode) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Justificativa codificada obrigatória.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função updateStatus.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            PrivacyContext::requireAccount($db, 'adm', $adminId, true); // Continua expressão ou bloco pertencente a função updateStatus.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare('SELECT status FROM privacy_requests WHERE id = ? LIMIT 1 FOR UPDATE'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('i', $requestId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $row = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função updateStatus.
            if ($row === null || !in_array($next, $allowed[$row['status']] ?? [], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('Transição de solicitação não autorizada.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'UPDATE privacy_requests SET status = ?, ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . "identity_verified_at = IF(? = 'under_review',UTC_TIMESTAMP(6),identity_verified_at), " // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . "resolved_at = IF(? IN ('completed','denied'),UTC_TIMESTAMP(6),resolved_at), " // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . 'decision_basis = ? WHERE id = ?' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('ssssi', $next, $next, $next, $basisCode, $requestId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função updateStatus.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função updateStatus.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            $db->rollback(); // Continua expressão ou bloco pertencente a função updateStatus.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
