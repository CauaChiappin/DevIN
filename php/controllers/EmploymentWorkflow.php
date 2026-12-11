<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/**
 * Confirmação de contratação, independente da aprovação da candidatura.
 * A empresa confirma primeiro e a pessoa confirma depois. Candidaturas
 * pendentes em outras vagas só são retiradas quando a pessoa autoriza.
 * Nenhum registro de candidatura é apagado ou reclassificado retroativamente.
 */
final class EmploymentWorkflow // Declara o tipo EmploymentWorkflow e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Estado efetivo compartilhado entre os dois painéis, sem alterar o histórico.
    public static function state(string $status, ?array $confirmation = null, bool $withdrawn = false): string // Declara função/método state, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($withdrawn) return 'retirado'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!empty($confirmation['candidate_confirmed_at']) && !empty($confirmation['employer_confirmed_at'])) return 'contratado'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!empty($confirmation['employer_confirmed_at'])) return 'aguardando_confirmacao'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return $status; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function stateLabel(string $state): string // Declara função/método stateLabel, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return [ // Retorna ou produz resultado da função, conforme a expressão informada.
            'pendente' => 'Pendente', // Declara ou continua um valor literal usado pela instrução em andamento.
            'aprovado' => 'Aprovado', // Declara ou continua um valor literal usado pela instrução em andamento.
            'recusado' => 'Recusado', // Declara ou continua um valor literal usado pela instrução em andamento.
            'retirado' => 'Candidatura retirada após contratação', // Declara ou continua um valor literal usado pela instrução em andamento.
            'aguardando_confirmacao' => 'Aguardando confirmação da pessoa', // Declara ou continua um valor literal usado pela instrução em andamento.
            'contratado' => 'Contratação confirmada', // Declara ou continua um valor literal usado pela instrução em andamento.
        ][$state] ?? ucfirst($state); // Continua expressão ou bloco pertencente a função stateLabel.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function stateClass(string $state): string // Declara função/método stateClass, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (in_array($state, ['aprovado', 'contratado'], true)) return 'aprovado'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (in_array($state, ['recusado', 'retirado'], true)) return 'reprovado'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return 'analise'; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // A candidatura deve estar bloqueada na transação que altera seu estado.
    public static function assertNotWithdrawn(mysqli $db, int $applicationId): void // Declara função/método assertNotWithdrawn, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt = $db->prepare('SELECT application_id FROM devin_application_withdrawals WHERE application_id=? FOR UPDATE'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $applicationId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $withdrawn = $stmt->get_result()->num_rows > 0; // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função assertNotWithdrawn.
        if ($withdrawn) throw new DomainException('Esta candidatura já foi retirada.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function assertPending(mysqli $db, int $applicationId, string $status): void // Declara função/método assertPending, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::assertNotWithdrawn($db, $applicationId); // Continua expressão ou bloco pertencente a função assertPending.
        if ($status !== 'pendente') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Somente candidaturas pendentes podem ser aprovadas ou recusadas.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function ensureInstalled(mysqli $db): void // Declara função/método ensureInstalled, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Falhar de forma clara se as migrações ainda não foram instaladas.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $db->query('SELECT application_id FROM devin_employment_confirmations LIMIT 0'); // Executa ou lê resultados de uma consulta ao banco.
            $db->query('SELECT application_id FROM devin_application_withdrawals LIMIT 0'); // Executa ou lê resultados de uma consulta ao banco.
        } catch (mysqli_sql_exception $error) { // Captura exceção ou erro para tratar a falha de execução.
            throw new RuntimeException('A confirmação de contratação ainda não foi instalada no banco.', 0, $error); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function employerConfirm(mysqli $db, int $employerId, int $applicationId): void // Declara função/método employerConfirm, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::ensureInstalled($db); // Continua expressão ou bloco pertencente a função employerConfirm.
        if ($employerId < 1 || $applicationId < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Conta ou candidatura inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função employerConfirm.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // A empresa só confirma uma candidatura que já aprovou e que lhe pertence.
            $stmt = $db->prepare('SELECT c.status FROM candidatura c
                JOIN vagas v ON v.id_vaga=c.id_vaga
                WHERE c.id_candidatura=? AND v.id_empresa=? FOR UPDATE'); // Continua expressão ou bloco pertencente a função employerConfirm.
            $stmt->bind_param('ii', $applicationId, $employerId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $candidate = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função employerConfirm.
            if (!$candidate || $candidate['status'] !== 'aprovado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('Só é possível confirmar contratações de candidaturas aprovadas da sua empresa.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            self::assertNotWithdrawn($db, $applicationId); // Continua expressão ou bloco pertencente a função employerConfirm.

            // Repetição do POST é idempotente; confirmação existente não é perdida.
            $stmt = $db->prepare('INSERT INTO devin_employment_confirmations
                (application_id,employer_confirmed_at) VALUES (?,NOW())
                ON DUPLICATE KEY UPDATE employer_confirmed_at=COALESCE(employer_confirmed_at,VALUES(employer_confirmed_at))'); // Continua expressão ou bloco pertencente a função employerConfirm.
            $stmt->bind_param('i', $applicationId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função employerConfirm.
            $db->commit(); // Continua expressão ou bloco pertencente a função employerConfirm.
        } catch (Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
            $db->rollback(); // Continua expressão ou bloco pertencente a função employerConfirm.
            throw $error; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function candidateConfirm( // Declara função/método candidateConfirm, com seus parâmetros e comportamento.
        mysqli $db, int $personId, int $applicationId, bool $closePending // Continua expressão ou bloco pertencente a função candidateConfirm.
    ): int { // Continua expressão ou bloco pertencente a função candidateConfirm.
        self::ensureInstalled($db); // Continua expressão ou bloco pertencente a função candidateConfirm.
        if ($personId < 1 || $applicationId < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Conta ou candidatura inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função candidateConfirm.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // O ID do candidato vem exclusivamente da sessão, não do formulário.
            $stmt = $db->prepare('SELECT status FROM candidatura WHERE
                id_candidatura=? AND id_pessoa=? FOR UPDATE'); // Atribui propriedade, resultado ou associação de chave e valor.
            $stmt->bind_param('ii', $applicationId, $personId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $row = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função candidateConfirm.
            if (!$row || $row['status'] !== 'aprovado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('Somente candidaturas aprovadas podem confirmar contratação.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            self::assertNotWithdrawn($db, $applicationId); // Continua expressão ou bloco pertencente a função candidateConfirm.

            // A primeira confirmação da empresa é obrigatória.
            $stmt = $db->prepare('SELECT employer_confirmed_at, candidate_confirmed_at
                FROM devin_employment_confirmations WHERE application_id=? FOR UPDATE'); // Continua expressão ou bloco pertencente a função candidateConfirm.
            $stmt->bind_param('i', $applicationId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $confirmation = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função candidateConfirm.
            if (!$confirmation || !$confirmation['employer_confirmed_at']) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('A empresa ainda não confirmou a contratação.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            // Só processa o consentimento de retirada uma vez; não duplica histórico.
            if (!empty($confirmation['candidate_confirmed_at'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                return self::finishExisting($db); // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt = $db->prepare('UPDATE devin_employment_confirmations
                SET candidate_confirmed_at=NOW(), candidate_closed_others=? WHERE application_id=?'); // Continua expressão ou bloco pertencente a função candidateConfirm.
            $closeInt = $closePending ? 1 : 0; // Atribui um valor à variável PHP $closeInt.
            $stmt->bind_param('ii', $closeInt, $applicationId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função candidateConfirm.

            $withdrawals = 0; // Atribui um valor à variável PHP $withdrawals.
            if ($closePending) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Apenas outras candidaturas PENDENTES. Aprovações e contratos são mantidos.
                // A tabela de retiradas preserva a evidência e não apaga candidatura/status.
                $stmt = $db->prepare('INSERT INTO devin_application_withdrawals
                    (application_id, employment_application_id, candidate_id)
                    SELECT c.id_candidatura, ?, ? FROM candidatura c
                    LEFT JOIN devin_application_withdrawals w ON w.application_id=c.id_candidatura
                    WHERE c.id_pessoa=? AND c.id_candidatura<>? AND c.status="pendente"
                    AND w.application_id IS NULL'); // Continua expressão ou bloco pertencente a função candidateConfirm.
                $stmt->bind_param('iiii', $applicationId, $personId, $personId, $applicationId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $withdrawals = $stmt->affected_rows; // Atribui um valor à variável PHP $withdrawals.
                $stmt->close(); // Continua expressão ou bloco pertencente a função candidateConfirm.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $db->commit(); // Continua expressão ou bloco pertencente a função candidateConfirm.
            return $withdrawals; // Retorna ou produz resultado da função, conforme a expressão informada.
        } catch (Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
            $db->rollback(); // Continua expressão ou bloco pertencente a função candidateConfirm.
            throw $error; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    private static function finishExisting(mysqli $db): int // Declara função/método finishExisting, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Repetir a ação não deve reabrir nem cancelar mais candidaturas.
        $db->commit(); // Continua expressão ou bloco pertencente a função finishExisting.
        return 0; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
