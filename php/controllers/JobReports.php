<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/JobReports.php
 * Finalidade: processar denúncias relativas a anúncios.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/ChatStorage.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/JobSchema.php'; // Inclui dependência PHP necessária à execução do módulo.

// Detalhe DevIN: Método ensureJobReportsSchema: encapsula uma responsabilidade reutilizável do módulo no contexto de processar denúncias relativas a anúncios. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function ensureJobReportsSchema(mysqli $conn): void // Declara função/método ensureJobReportsSchema, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    ensureJobCompensationSchema($conn); // Continua expressão ou bloco pertencente a função ensureJobReportsSchema.

    $conn->query("
        CREATE TABLE IF NOT EXISTS reports_vagas (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            id_vaga INT NOT NULL,
            titulo_vaga VARCHAR(255) NOT NULL,
            descricao_vaga TEXT NULL,
            salario_mensal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            limite_aprovados INT UNSIGNED NOT NULL DEFAULT 0,
            id_empresa INT NOT NULL,
            nome_empresa VARCHAR(255) NOT NULL,
            tipo_denunciante ENUM('pessoa', 'empresa') NOT NULL,
            id_denunciante INT NOT NULL,
            nome_denunciante VARCHAR(255) NOT NULL,
            motivo VARCHAR(40) NOT NULL,
            detalhes TEXT NOT NULL,
            status ENUM('pendente', 'mantida', 'excluida') NOT NULL DEFAULT 'pendente',
            parecer TEXT NOT NULL,
            analisado_por INT NULL,
            criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            analisado_em DATETIME NULL,
            UNIQUE KEY uq_report_vaga_denunciante (id_vaga, tipo_denunciante, id_denunciante),
            INDEX idx_reports_vagas_status (status, criado_em)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    "); // Declara ou continua um valor literal usado pela instrução em andamento.

    $columns = [ // Atribui um valor à variável PHP $columns.
        'descricao_vaga' => 'ALTER TABLE reports_vagas ADD COLUMN descricao_vaga TEXT NULL', // Declara ou continua um valor literal usado pela instrução em andamento.
        'salario_mensal' => 'ALTER TABLE reports_vagas ADD COLUMN salario_mensal DECIMAL(10,2) NOT NULL DEFAULT 0.00', // Declara ou continua um valor literal usado pela instrução em andamento.
        'limite_aprovados' => 'ALTER TABLE reports_vagas ADD COLUMN limite_aprovados INT UNSIGNED NOT NULL DEFAULT 0', // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
    // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
    $stmt = $conn->prepare('
        SELECT COLUMN_NAME
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = "reports_vagas"
          AND COLUMN_NAME IN ("descricao_vaga", "salario_mensal", "limite_aprovados")
    '); // Declara ou continua um valor literal usado pela instrução em andamento.
    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $existingColumns = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'COLUMN_NAME'); // Executa ou lê resultados de uma consulta ao banco.
    $stmt->close(); // Continua expressão ou bloco pertencente a função ensureJobReportsSchema.
    foreach ($columns as $column => $alterSql) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        if (!in_array($column, $existingColumns, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                $conn->query($alterSql); // Executa ou lê resultados de uma consulta ao banco.
            } catch (mysqli_sql_exception $exception) { // Captura exceção ou erro para tratar a falha de execução.
                if ($exception->getCode() !== 1060) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $conn->query("
        CREATE TABLE IF NOT EXISTS reports_vagas_notificacoes (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            id_report BIGINT UNSIGNED NOT NULL,
            tipo_destinatario ENUM('pessoa', 'empresa') NOT NULL,
            id_destinatario INT NOT NULL,
            mensagem TEXT NOT NULL,
            entregue_em DATETIME NULL,
            UNIQUE KEY uq_report_notificacao_destinatario (id_report, tipo_destinatario, id_destinatario),
            INDEX idx_reports_vagas_notificacoes_pendentes (entregue_em)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    "); // Declara ou continua um valor literal usado pela instrução em andamento.

    $conn->query("
        DELETE FROM reports_vagas
        WHERE status <> 'pendente'
          AND analisado_em IS NOT NULL
          AND analisado_em <= DATE_SUB(NOW(), INTERVAL 1 DAY)
    "); // Declara ou continua um valor literal usado pela instrução em andamento.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método submitJobReport: encapsula uma responsabilidade reutilizável do módulo no contexto de processar denúncias relativas a anúncios. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function submitJobReport(mysqli $conn, array $reporter, int $jobId, string $reason, string $details): array // Declara função/método submitJobReport, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    ensureJobCompensationSchema($conn); // Continua expressão ou bloco pertencente a função submitJobReport.
    $allowedReasons = ['fraude', 'informacao_falsa', 'discriminacao', 'conteudo_inadequado', 'vaga_expirada', 'outro']; // Atribui um valor à variável PHP $allowedReasons.
    if (!in_array($reporter['tipo'] ?? '', ['pessoa', 'empresa'], true) || $jobId < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Vaga ou conta inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!in_array($reason, $allowedReasons, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Selecione um motivo válido para a denúncia.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if ($details === '' || mb_strlen($details) > 1000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Descreva o motivo em até 1.000 caracteres.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
    $stmt = $conn->prepare('
        SELECT v.titulo, COALESCE(v.descricao, \'\') AS descricao,
               v.salario_mensal, v.limite_aprovados, v.id_empresa, e.nome AS nome_empresa
        FROM vagas v
        INNER JOIN empresa e ON e.id_empresa = v.id_empresa
        WHERE v.id_vaga = ?
        LIMIT 1
    '); // Declara ou continua um valor literal usado pela instrução em andamento.
    $stmt->bind_param('i', $jobId); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $job = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
    $stmt->close(); // Continua expressão ou bloco pertencente a função submitJobReport.
    if (!$job) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Esta vaga não está mais disponível.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if ($reporter['tipo'] === 'empresa' && (int) $job['id_empresa'] === (int) $reporter['id']) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Não é possível denunciar uma vaga publicada pela sua própria empresa.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
    $stmt = $conn->prepare('
        INSERT INTO reports_vagas (
            id_vaga, titulo_vaga, descricao_vaga, salario_mensal, limite_aprovados,
            id_empresa, nome_empresa, tipo_denunciante, id_denunciante,
            nome_denunciante, motivo, detalhes, parecer
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "")
    '); // Declara ou continua um valor literal usado pela instrução em andamento.
    $stmt->bind_param( // Prepara, parametriza ou executa operação SQL por interface do banco.
        'issdiississs', // Declara ou continua um valor literal usado pela instrução em andamento.
        $jobId, // Continua expressão ou bloco pertencente a função submitJobReport.
        $job['titulo'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $job['descricao'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $job['salario_mensal'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $job['limite_aprovados'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $job['id_empresa'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $job['nome_empresa'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $reporter['tipo'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $reporter['id'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $reporter['nome'], // Continua expressão ou bloco pertencente a função submitJobReport.
        $reason, // Continua expressão ou bloco pertencente a função submitJobReport.
        $details // Continua expressão ou bloco pertencente a função submitJobReport.
    ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $reportId = (int) $conn->insert_id; // Atribui um valor à variável PHP $reportId.
    } catch (mysqli_sql_exception $exception) { // Captura exceção ou erro para tratar a falha de execução.
        if ((int) $exception->getCode() === 1062) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Você já denunciou esta vaga.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $stmt->close(); // Continua expressão ou bloco pertencente a função submitJobReport.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return ['id' => $reportId, 'titulo' => (string) $job['titulo']]; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método dispatchJobReportNotifications: coordena entrega, limite de uso e tratamento de falhas no contexto de processar denúncias relativas a anúncios. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function dispatchJobReportNotifications(mysqli $conn): bool // Declara função/método dispatchJobReportNotifications, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $result = $conn->query('
        SELECT id, tipo_destinatario, id_destinatario, mensagem
        FROM reports_vagas_notificacoes
        WHERE entregue_em IS NULL
        ORDER BY id
        LIMIT 100
    '); // Declara ou continua um valor literal usado pela instrução em andamento.
    $notifications = $result->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
    // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
    $stmt = $conn->prepare('UPDATE reports_vagas_notificacoes SET entregue_em = NOW() WHERE id = ? AND entregue_em IS NULL'); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $allDelivered = true; // Atribui um valor à variável PHP $allDelivered.

    foreach ($notifications as $notification) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        $notificationId = (int) $notification['id']; // Atribui um valor à variável PHP $notificationId.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            appendPlatformChatNotification( // Continua expressão ou bloco pertencente a função dispatchJobReportNotifications.
                'job-report:' . $notificationId, // Declara ou continua um valor literal usado pela instrução em andamento.
                (string) $notification['tipo_destinatario'], // Continua expressão ou bloco pertencente a função dispatchJobReportNotifications.
                (int) $notification['id_destinatario'], // Continua expressão ou bloco pertencente a função dispatchJobReportNotifications.
                (string) $notification['mensagem'] // Continua expressão ou bloco pertencente a função dispatchJobReportNotifications.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('i', $notificationId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            error_log('Falha ao entregar notificação de denúncia de vaga: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função dispatchJobReportNotifications.
            $allDelivered = false; // Atribui um valor à variável PHP $allDelivered.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $stmt->close(); // Continua expressão ou bloco pertencente a função dispatchJobReportNotifications.
    return $allDelivered; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método decideJobReport: encapsula uma responsabilidade reutilizável do módulo no contexto de processar denúncias relativas a anúncios. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function decideJobReport(mysqli $conn, int $reportId, string $verdict, int $adminId, ?string $customParecer = null): bool // Declara função/método decideJobReport, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if ($reportId < 1 || !in_array($verdict, ['manter', 'excluir'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Decisão de moderação inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
    $conn->begin_transaction(); // Continua expressão ou bloco pertencente a função decideJobReport.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $conn->prepare('SELECT * FROM reports_vagas WHERE id = ? FOR UPDATE'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $reportId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $report = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função decideJobReport.
        if (!$report || $report['status'] !== 'pendente') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Esta denúncia já foi analisada ou não existe.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($verdict === 'excluir') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $conn->prepare('DELETE FROM vagas WHERE id_vaga = ?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('i', $report['id_vaga']); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função decideJobReport.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $status = $verdict === 'excluir' ? 'excluida' : 'mantida'; // Atribui um valor à variável PHP $status.
        $parecer = $verdict === 'excluir' // Atribui um valor à variável PHP $parecer.
            ? 'A vaga foi removida após análise da denúncia.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : 'A vaga foi mantida após análise da denúncia.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        if ($customParecer !== null) { // Parecer escrito e aprovado pelo ADM via chat.
            $customParecer = trim($customParecer); // Remove apenas espaços.
            if (mb_strlen($customParecer, 'UTF-8') < 5 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                || mb_strlen($customParecer, 'UTF-8') > 3000) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                throw new InvalidArgumentException('O parecer deve ter entre 5 e 3.000 caracteres.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $parecer = $customParecer; // Persiste a sentença revisada, sem modificar o veredito.
        } // Fecha a escolha de parecer.
 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $conn->prepare('
            UPDATE reports_vagas
            SET status = ?, parecer = ?, analisado_por = ?, analisado_em = NOW()
            WHERE id = ?
        '); // Declara ou continua um valor literal usado pela instrução em andamento.
        $stmt->bind_param('ssii', $status, $parecer, $adminId, $reportId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função decideJobReport.

        $title = (string) $report['titulo_vaga']; // Atribui um valor à variável PHP $title.
        $reporterMessage = $verdict === 'excluir' // Atribui um valor à variável PHP $reporterMessage.
            ? 'Sua denúncia sobre a vaga "' . $title . '" foi aceita. A vaga foi removida da plataforma após análise da equipe DevIN.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : 'Sua denúncia sobre a vaga "' . $title . '" foi recusada. Após análise da equipe DevIN, a vaga foi mantida na plataforma.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $companyMessage = $verdict === 'excluir' // Atribui um valor à variável PHP $companyMessage.
            ? 'A vaga "' . $title . '" foi removida da DevIN após análise de uma denúncia. O anúncio não está mais disponível na plataforma.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : 'A vaga "' . $title . '" foi analisada pela Plataforma DevIN após uma denúncia e permanecerá disponível na plataforma.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $notifications = [ // Atribui um valor à variável PHP $notifications.
            [(string) $report['tipo_denunciante'], (int) $report['id_denunciante'], $reporterMessage], // Continua expressão ou bloco pertencente a função decideJobReport.
            ['empresa', (int) $report['id_empresa'], $companyMessage], // Continua expressão ou bloco pertencente a função decideJobReport.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $conn->prepare('
            INSERT IGNORE INTO reports_vagas_notificacoes
                (id_report, tipo_destinatario, id_destinatario, mensagem)
            VALUES (?, ?, ?, ?)
        '); // Declara ou continua um valor literal usado pela instrução em andamento.
        foreach ($notifications as [$recipientType, $recipientId, $message]) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $stmt->bind_param('isis', $reportId, $recipientType, $recipientId, $message); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->close(); // Continua expressão ou bloco pertencente a função decideJobReport.

        // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
        $conn->commit(); // Continua expressão ou bloco pertencente a função decideJobReport.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
        $conn->rollback(); // Continua expressão ou bloco pertencente a função decideJobReport.
        throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        return dispatchJobReportNotifications($conn); // Retorna ou produz resultado da função, conforme a expressão informada.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('Decisão registrada, mas a entrega das notificações foi adiada: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função decideJobReport.
        return false; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
