<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Privacy/RetentionService.php
 * Finalidade: retention service.
 * Domínio: privacidade e proteção de dados.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * Rotina CLI controlada futura. NÃO há endpoint web nem agendamento automático
 * nesta fase. Logs sob retenção legal são preservados.
 */
final class RetentionService // Declara o tipo RetentionService e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    /** @return array{access_logs:int,audit_logs:int} */
    // Detalhe DevIN: Método expiredCounts: encapsula uma responsabilidade reutilizável do módulo no contexto de retention service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function expiredCounts(mysqli $db): array // Declara função/método expiredCounts, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $access = $db->query( // Executa ou lê resultados de uma consulta ao banco.
            'SELECT COUNT(*) FROM app_access_logs WHERE delete_after < UTC_TIMESTAMP(6) ' // Declara ou continua um valor literal usado pela instrução em andamento.
            . 'AND (legal_hold_until IS NULL OR legal_hold_until < UTC_TIMESTAMP(6))' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $audit = $db->query( // Executa ou lê resultados de uma consulta ao banco.
            'SELECT COUNT(*) FROM audit_logs WHERE retention_until < UTC_TIMESTAMP(6)' // Declara ou continua um valor literal usado pela instrução em andamento.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return [ // Retorna ou produz resultado da função, conforme a expressão informada.
            'access_logs' => (int) $access->fetch_row()[0], // Declara ou continua um valor literal usado pela instrução em andamento.
            'audit_logs' => (int) $audit->fetch_row()[0], // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * Apaga no máximo 500 linhas por tabela, dentro da mesma transação.
     * Uso SOMENTE após aprovação de política de retenção e legal holds.
     */
    // Detalhe DevIN: Método pruneBatch: encapsula uma responsabilidade reutilizável do módulo no contexto de retention service. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function pruneBatch(mysqli $db, bool $confirmed = false): array // Declara função/método pruneBatch, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!$confirmed) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Exige confirmação explícita de política e operador.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função pruneBatch.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $db->query( // Executa ou lê resultados de uma consulta ao banco.
                'DELETE FROM app_access_logs WHERE delete_after < UTC_TIMESTAMP(6) ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . 'AND (legal_hold_until IS NULL OR legal_hold_until < UTC_TIMESTAMP(6)) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . 'ORDER BY id LIMIT 500' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $access = $db->affected_rows; // Atribui um valor à variável PHP $access.
            $db->query( // Executa ou lê resultados de uma consulta ao banco.
                'DELETE FROM audit_logs WHERE retention_until < UTC_TIMESTAMP(6) ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . 'ORDER BY id LIMIT 500' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $audit = $db->affected_rows; // Atribui um valor à variável PHP $audit.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função pruneBatch.
            return ['access_logs' => $access, 'audit_logs' => $audit]; // Retorna ou produz resultado da função, conforme a expressão informada.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            $db->rollback(); // Continua expressão ou bloco pertencente a função pruneBatch.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
