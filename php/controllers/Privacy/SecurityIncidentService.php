<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Privacy/SecurityIncidentService.php
 * Finalidade: security incident service.
 * Domínio: privacidade e proteção de dados.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/PrivacyContext.php'; // Inclui dependência PHP necessária à execução do módulo.

/** Registro de incidentes: retenção de pelo menos cinco anos, com acesso restrito a ADMs. */
final class SecurityIncidentService // Declara o tipo SecurityIncidentService e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Método register: cria registros após checagem da entrada no contexto de security incident service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function register( // Declara função/método register, com seus parâmetros e comportamento.
        mysqli $db, int $adminId, string $discoveredUtc, string $summary, // Continua expressão ou bloco pertencente a função register.
        array $categories, ?int $affectedCount = null // Continua expressão ou bloco pertencente a função register.
    ): string { // Continua expressão ou bloco pertencente a função register.
        PrivacyContext::validateAccount('adm', $adminId); // Continua expressão ou bloco pertencente a função register.
        if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D', $discoveredUtc) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || strlen(trim($summary)) < 15 || strlen($summary) > 2000 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || ($affectedCount !== null && $affectedCount < 0)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Dados de incidente inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $allowed = ['identification','contact','credentials','curriculum','applications','messages','technical','other']; // Atribui um valor à variável PHP $allowed.
        if (count($categories) > 8 || array_diff($categories, $allowed) !== []) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Categoria de dados inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        PrivacyContext::requireAccount($db, 'adm', $adminId); // Continua expressão ou bloco pertencente a função register.
        // Texto de resumo pode conter dado pessoal: validar e revisar antes da inserção.
        $reference = bin2hex(random_bytes(16)); // Atribui um valor à variável PHP $reference.
        $json = json_encode(array_values(array_unique($categories)), JSON_THROW_ON_ERROR); // Converte dados entre estrutura interna e representação JSON.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
            'INSERT INTO privacy_security_incidents ' // Declara ou continua um valor literal usado pela instrução em andamento.
            . '(reference_code,discovered_at,risk_level,affected_data_categories_json,affected_subjects_count,' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . 'incident_summary,recorded_at,retain_until) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . "VALUES (?,?,'under_review',?,?,?,UTC_TIMESTAMP(6),DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 5 YEAR))" // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->bind_param('sssis', $reference, $discoveredUtc, $json, $affectedCount, $summary); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função register.
        return $reference; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
