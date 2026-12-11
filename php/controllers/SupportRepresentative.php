<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/**
 * Responsável único pelo atendimento; toda a equipe ADM pode ler a fila.
 * Migração 008 aditiva. Até a aplicação dela, a operação antiga permanece ativa.
 */
final class SupportRepresentative // Declara o tipo SupportRepresentative e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    public static function ready(mysqli $db): bool // Declara função/método ready, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $db->query('SELECT assigned_admin_id,assigned_at FROM support_tickets LIMIT 0'); // Executa ou lê resultados de uma consulta ao banco.
            $db->query('SELECT id FROM support_assignment_events LIMIT 0'); // Executa ou lê resultados de uma consulta ao banco.
            return true; // Retorna ou produz resultado da função, conforme a expressão informada.
        } catch (mysqli_sql_exception $exception) { // Captura exceção ou erro para tratar a falha de execução.
            if (in_array((int) $exception->getCode(), [1054, 1146], true)) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    private static function log( // Declara função/método log, com seus parâmetros e comportamento.
        mysqli $db, int $ticketId, ?int $oldId, ?int $newId, int $adminId, string $event // Continua expressão ou bloco pertencente a função log.
    ): void { // Continua expressão ou bloco pertencente a função log.
        $stmt = $db->prepare('INSERT INTO support_assignment_events
            (ticket_id,old_admin_id,new_admin_id,changed_by,event_type)
            VALUES (?,?,?,?,?)'); // Continua expressão ou bloco pertencente a função log.
        $stmt->bind_param('iiiis', $ticketId, $oldId, $newId, $adminId, $event); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função log.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function listAdmin(mysqli $db, ?int $adminId = null): array // Declara função/método listAdmin, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $columns = self::ready($db) // Atribui um valor à variável PHP $columns.
            ? 'assigned_admin_id,assigned_at' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : 'NULL AS assigned_admin_id,NULL AS assigned_at'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $rows = $db->query('SELECT id,requester_name,requester_email,requester_type,
            category,description,status,attachment_name,' . $columns . ',created_at,updated_at
            FROM support_tickets ORDER BY FIELD(status,"aberto","respondido","fechado"),
            updated_at DESC LIMIT 150')->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        foreach ($rows as &$row) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $row['assigned_to_me'] = $adminId !== null // Atribui propriedade, resultado ou associação de chave e valor.
                && (int) ($row['assigned_admin_id'] ?? 0) === $adminId; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        unset($row); // Continua expressão ou bloco pertencente a função listAdmin.
        return $rows; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function myTickets(mysqli $db, int $adminId): array // Declara função/método myTickets, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($adminId < 1 || !self::ready($db)) return []; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $stmt = $db->prepare('SELECT id,requester_name,requester_email,requester_type,
            category,description,status,attachment_name,assigned_admin_id,assigned_at,
            created_at,updated_at FROM support_tickets WHERE assigned_admin_id=?
            ORDER BY FIELD(status,"aberto","respondido","fechado"),updated_at DESC LIMIT 150'); // Continua expressão ou bloco pertencente a função myTickets.
        $stmt->bind_param('i', $adminId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função myTickets.
        foreach ($rows as &$row) $row['assigned_to_me'] = true; // Inicia repetição ou seleção de casos a partir de expressão de controle.
        unset($row); // Continua expressão ou bloco pertencente a função myTickets.
        return $rows; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Chamada após SELECT FOR UPDATE dentro da transação de reply ou close. */
    public static function verifyOwnerOrClaim(mysqli $db, array $ticket, int $adminId): void // Declara função/método verifyOwnerOrClaim, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::ready($db)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if ($adminId < 1 || !isset($ticket['id'])) throw new DomainException('ADM inválido.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $owner = $ticket['assigned_admin_id'] === null ? null : (int) $ticket['assigned_admin_id']; // Atribui um valor à variável PHP $owner.
        if ($owner !== null && $owner !== $adminId) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Outro ADM representa este chamado. Assuma o atendimento antes de responder ou encerrar.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($owner === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $id = (int) $ticket['id']; // Atribui um valor à variável PHP $id.
            $stmt = $db->prepare('UPDATE support_tickets
                SET assigned_admin_id=?, assigned_at=NOW() WHERE id=?'); // Continua expressão ou bloco pertencente a função verifyOwnerOrClaim.
            $stmt->bind_param('ii', $adminId, $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função verifyOwnerOrClaim.
            self::log($db, $id, null, $adminId, $adminId, 'claimed'); // Continua expressão ou bloco pertencente a função verifyOwnerOrClaim.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function assign(mysqli $db, int $ticketId, int $adminId, string $action): array // Declara função/método assign, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($ticketId < 1 || $adminId < 1 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || !in_array($action, ['claim', 'takeover', 'release'], true)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Operação de representação inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::ready($db)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Execute a migração 008 para habilitar representantes do suporte.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt = $db->prepare('SELECT id_administrador FROM administrador
            WHERE id_administrador=? LIMIT 1'); // Continua expressão ou bloco pertencente a função assign.
        $stmt->bind_param('i', $adminId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $verified = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função assign.
        if (!$verified) throw new DomainException('O administrador não existe.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função assign.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $stmt = $db->prepare('SELECT id,status,assigned_admin_id
                FROM support_tickets WHERE id=? FOR UPDATE'); // Continua expressão ou bloco pertencente a função assign.
            $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $ticket = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função assign.
            if (!$ticket || $ticket['status'] === 'fechado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('Chamado inexistente ou encerrado.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $old = $ticket['assigned_admin_id'] === null // Atribui um valor à variável PHP $old.
                ? null : (int) $ticket['assigned_admin_id']; // Continua a expressão lógica, encadeamento ou associação do comando anterior.

            if ($action === 'release') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                if ($old !== $adminId) throw new DomainException('Somente o titular pode liberar o chamado.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $stmt = $db->prepare('UPDATE support_tickets
                    SET assigned_admin_id=NULL,assigned_at=NULL WHERE id=?'); // Continua expressão ou bloco pertencente a função assign.
                $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $next = null; // Atribui um valor à variável PHP $next.
                $event = 'released'; // Atribui um valor à variável PHP $event.
            } else { // Define ramo alternativo para condição anterior.
                if ($action === 'claim' && $old !== null && $old !== $adminId) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new DomainException('Chamado já possui responsável. Escolha assumir atendimento.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if ($action === 'takeover' && $old === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new DomainException('O chamado está livre. Escolha atender chamado.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if ($old === $adminId) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    $db->commit(); // Continua expressão ou bloco pertencente a função assign.
                    return ['assigned_admin_id'=>$adminId,'assigned_to_me'=>true,'changed'=>false]; // Retorna ou produz resultado da função, conforme a expressão informada.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $stmt = $db->prepare('UPDATE support_tickets
                    SET assigned_admin_id=?,assigned_at=NOW() WHERE id=?'); // Continua expressão ou bloco pertencente a função assign.
                $stmt->bind_param('ii', $adminId, $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $next = $adminId; // Atribui um valor à variável PHP $next.
                $event = $old === null ? 'claimed' : 'taken_over'; // Atribui um valor à variável PHP $event.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função assign.
            self::log($db, $ticketId, $old, $next, $adminId, $event); // Continua expressão ou bloco pertencente a função assign.
            $db->commit(); // Continua expressão ou bloco pertencente a função assign.
            return ['assigned_admin_id'=>$next, // Retorna ou produz resultado da função, conforme a expressão informada.
                'assigned_to_me'=>$next === $adminId, 'changed'=>true]; // Declara ou continua um valor literal usado pela instrução em andamento.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            $db->rollback(); // Continua expressão ou bloco pertencente a função assign.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Encerramento protegido e atômico para o endpoint autenticado. */
    public static function close(mysqli $db, int $ticketId, int $adminId): void // Declara função/método close, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($ticketId < 1 || $adminId < 1) throw new InvalidArgumentException('Chamado inválido.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função close.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $columns = self::ready($db) ? 'id,status,assigned_admin_id' : 'id,status'; // Atribui um valor à variável PHP $columns.
            $stmt = $db->prepare('SELECT ' . $columns . // Prepara, parametriza ou executa operação SQL por interface do banco.
                ' FROM support_tickets WHERE id=? FOR UPDATE'); // Declara ou continua um valor literal usado pela instrução em andamento.
            $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $ticket = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função close.
            if (!$ticket || $ticket['status'] === 'fechado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('Chamado já encerrado ou inexistente.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            self::verifyOwnerOrClaim($db, $ticket, $adminId); // Continua expressão ou bloco pertencente a função close.
            $stmt = $db->prepare('UPDATE support_tickets SET status="fechado", updated_at=NOW()
                WHERE id=? AND status<>"fechado" AND EXISTS
                (SELECT 1 FROM support_replies WHERE ticket_id=support_tickets.id)'); // Prepara, parametriza ou executa operação SQL por interface do banco. // Declara o tipo do e inicia sua estrutura.
            $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Executa encerramento somente se houver resposta registrada.
            $changed = $stmt->affected_rows; // Atribui um valor à variável PHP $changed.
            $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            if ($changed !== 1) throw new DomainException('Registre uma resposta antes de encerrar o chamado.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $db->commit(); // Continua expressão ou bloco pertencente a função close.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            $db->rollback(); // Continua expressão ou bloco pertencente a função close.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
