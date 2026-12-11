<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Privacy/LegalDocumentService.php
 * Finalidade: legal document service.
 * Domínio: privacidade e proteção de dados.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/PrivacyContext.php'; // Inclui dependência PHP necessária à execução do módulo.

/**
 * Versões aprovadas devem ser publicadas em processo jurídico/editorial.
 * Esta classe NUNCA cria documentos legais ou inventa aceites.
 */
final class LegalDocumentService // Declara o tipo LegalDocumentService e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    private const TYPES = ['terms', 'privacy', 'cookies']; // Define membro, visibilidade ou método de uma classe.

    /** @return array{version_code:string,content_sha256:string} */
    // Detalhe DevIN: Método active: encapsula uma responsabilidade reutilizável do módulo no contexto de legal document service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function active(mysqli $db, string $type): array // Declara função/método active, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!in_array($type, self::TYPES, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Tipo de documento inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
            'SELECT version_code, HEX(content_sha256) AS content_sha256 ' // Declara ou continua um valor literal usado pela instrução em andamento.
            . 'FROM legal_document_versions WHERE document_type = ? ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . 'AND is_active = 1 AND published_at <= UTC_TIMESTAMP(6) LIMIT 2' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->bind_param('s', $type); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função active.
        if (count($rows) !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Falha fechada quando não há documento aprovado ou dois foram ativados.
            throw new RuntimeException('Documento legal ativo não configurado de modo único.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $rows[0]; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Requer dados pré-aprovados; operação transacional de publicação manual. */
    // Detalhe DevIN: Método publishApproved: encapsula uma responsabilidade reutilizável do módulo no contexto de legal document service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function publishApproved(mysqli $db, string $type, string $version, string $sha256Hex): void // Declara função/método publishApproved, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!in_array($type, self::TYPES, true) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || preg_match('/^[A-Za-z0-9._-]{1,40}$/D', $version) !== 1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || preg_match('/^[a-fA-F0-9]{64}$/D', $sha256Hex) !== 1) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Versão ou hash do documento inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função publishApproved.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'SELECT LOWER(HEX(content_sha256)) AS sha FROM legal_document_versions ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . 'WHERE document_type = ? AND version_code = ? FOR UPDATE' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('ss', $type, $version); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $existing = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função publishApproved.
            // Detalhe DevIN: Compara hashes ou segredos sem diferenças de tempo evitáveis.
            if ($existing !== null && !hash_equals($existing['sha'], strtolower($sha256Hex))) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('Não é permitido alterar o conteúdo de versão legal publicada.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare('UPDATE legal_document_versions SET is_active = 0 WHERE document_type = ?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('s', $type); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função publishApproved.

            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'INSERT INTO legal_document_versions (document_type,version_code,content_sha256,published_at,is_active) ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . 'VALUES (?, ?, UNHEX(?), UTC_TIMESTAMP(6), 1) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . 'ON DUPLICATE KEY UPDATE is_active = 1' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('sss', $type, $version, $sha256Hex); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função publishApproved.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função publishApproved.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            $db->rollback(); // Continua expressão ou bloco pertencente a função publishApproved.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
