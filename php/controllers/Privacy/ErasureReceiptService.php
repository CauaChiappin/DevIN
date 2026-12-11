<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Privacy/ErasureReceiptService.php
 * Finalidade: erasure receipt service.
 * Domínio: privacidade e proteção de dados.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/PrivacyContext.php'; // Inclui dependência PHP necessária à execução do módulo.

/**
 * Registra recibo DEPOIS da execução real (fase 3).
 * Nunca é um mecanismo para apagar perfis, arquivos ou histórico.
 */
final class ErasureReceiptService // Declara o tipo ErasureReceiptService e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    private const OUTCOMES = ['deleted','anonymized','partially_retained']; // Define membro, visibilidade ou método de uma classe.

    /** @param list<string> $retainedCategories */
    // Detalhe DevIN: Método record: registra evidências para acompanhamento no contexto de erasure receipt service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function record( // Declara função/método record, com seus parâmetros e comportamento.
        mysqli $db, int $adminId, int $requestId, string $outcome, // Continua expressão ou bloco pertencente a função record.
        array $retainedCategories = [], ?string $basisCode = null // Continua expressão ou bloco pertencente a função record.
    ): string { // Continua expressão ou bloco pertencente a função record.
        PrivacyContext::validateAccount('adm', $adminId); // Continua expressão ou bloco pertencente a função record.
        if ($requestId < 1 || !in_array($outcome, self::OUTCOMES, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Resultado de eliminação inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($outcome === 'partially_retained' && (!$retainedCategories || !$basisCode)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Retenção parcial exige categoria e fundamento.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($basisCode !== null && preg_match('/^[a-z0-9_:-]{1,80}$/D', $basisCode) !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Fundamento inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $allowed = ['audit','security','legal_hold','tax','complaints','contracts','backups']; // Atribui um valor à variável PHP $allowed.
        if (count($retainedCategories) > count($allowed) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || array_diff($retainedCategories, $allowed) !== []) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Categorias de retenção inválidas.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função record.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            PrivacyContext::requireAccount($db, 'adm', $adminId, true); // Continua expressão ou bloco pertencente a função record.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'SELECT request_type,status FROM privacy_requests WHERE id = ? LIMIT 1 FOR UPDATE' // Declara ou continua um valor literal usado pela instrução em andamento.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('i', $requestId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $request = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função record.
            if ($request === null || !in_array($request['request_type'], ['erasure','anonymization'], true) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                || $request['status'] !== 'completed') { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                throw new DomainException('Recibo permitido apenas após tratamento efetivamente concluído.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $ref = bin2hex(random_bytes(16)); // Atribui um valor à variável PHP $ref.
            $categories = $retainedCategories ? json_encode(array_values(array_unique($retainedCategories)), JSON_THROW_ON_ERROR) : null; // Converte dados entre estrutura interna e representação JSON.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'INSERT INTO privacy_erasure_receipts ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . '(request_id,receipt_reference,outcome,retained_categories_json,legal_retention_basis,processed_at) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . 'VALUES (?,?,?,?,?,UTC_TIMESTAMP(6))' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('issss', $requestId, $ref, $outcome, $categories, $basisCode); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função record.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função record.
            return $ref; // Retorna ou produz resultado da função, conforme a expressão informada.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            $db->rollback(); // Continua expressão ou bloco pertencente a função record.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
