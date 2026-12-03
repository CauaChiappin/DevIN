<?php // Explicação DevIN: Abre código PHP interpretado no servidor.
declare(strict_types=1); // Explicação DevIN: Habilita a verificação estrita de tipos no PHP.

/**
 * Entitlements de assinatura: definidos pelo servidor, nunca pelo JavaScript.
 * Sem habilitação comercial, o site principal continua com regras anteriores.
 * Assinatura paga precisa status ACTIVE confirmado por provedor confiável.
 */
final class CommercialQuotaException extends DomainException {} // Explicação DevIN: Declara o tipo CommercialQuotaException e inicia sua estrutura.

final class CommercialEntitlements // Explicação DevIN: Declara o tipo CommercialEntitlements e inicia sua estrutura.
{ // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    public static function enabled(): bool // Explicação DevIN: Declara função/método enabled, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return (string)($_ENV['DEVIN_MONETIZATION_ENABLED'] // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
            ?? $_SERVER['DEVIN_MONETIZATION_ENABLED'] // Explicação DevIN: Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ?? getenv('DEVIN_MONETIZATION_ENABLED') ?: '0') === '1'; // Explicação DevIN: Continua a expressão lógica, encadeamento ou associação do comando anterior.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function freeLimits(string $ownerType): array // Explicação DevIN: Declara função/método freeLimits, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Valores de demonstração, não promessas comerciais publicadas.
        return $ownerType === 'empresa' // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
            ? ['plan_title'=>'Gratuito','max_active_jobs'=>2,'max_applications_month'=>null,'placement_fee_bps'=>500, // Explicação DevIN: Continua a expressão lógica, encadeamento ou associação do comando anterior.
                'hide_ads'=>false,'auto_search'=>false,'auto_apply'=>false,'advanced_ai'=>false] // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            : ['plan_title'=>'Gratuito','max_active_jobs'=>null,'max_applications_month'=>15,'placement_fee_bps'=>0, // Explicação DevIN: Continua a expressão lógica, encadeamento ou associação do comando anterior.
                'hide_ads'=>false,'auto_search'=>false,'auto_apply'=>false,'advanced_ai'=>false]; // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function forAccount(mysqli $db, string $ownerType, int $ownerId): array // Explicação DevIN: Declara função/método forAccount, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!in_array($ownerType,['empresa','pessoa'],true) || $ownerId<1) { // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Conta inválida para consulta de benefícios.'); // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
        } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::enabled()) return self::freeLimits($ownerType); // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        // A consulta falha fechada quando a migration estiver ausente.
        $stmt=$db->prepare('SELECT p.* FROM devin_billing_subscriptions s
            JOIN devin_billing_plans p ON p.id=s.plan_id AND p.audience=s.owner_type
            WHERE s.owner_type=? AND s.owner_id=? AND s.status="active"
            AND s.provider IS NOT NULL AND s.provider <> ""
            AND s.provider_subscription_id IS NOT NULL AND s.provider_subscription_id <> ""
            AND p.is_published=1 AND p.monthly_price_cents IS NOT NULL
            AND s.starts_at <= NOW() AND s.ends_at > NOW()
            ORDER BY s.ends_at DESC LIMIT 1'); // Explicação DevIN: Continua expressão ou bloco pertencente a função forAccount.
        $stmt->bind_param('si',$ownerType,$ownerId); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $row=$stmt->get_result()->fetch_assoc(); // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Explicação DevIN: Continua expressão ou bloco pertencente a função forAccount.
        if (!$row) return self::freeLimits($ownerType); // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return [ // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
            'plan_title'=>$row['title'], // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            'max_active_jobs'=>$row['max_active_jobs']===null?null:(int)$row['max_active_jobs'], // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            'max_applications_month'=>$row['max_applications_month']===null?null:(int)$row['max_applications_month'], // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            'placement_fee_bps'=>(int)$row['placement_fee_bps'], // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            'hide_ads'=>(bool)$row['hide_ads'], // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            'auto_search'=>(bool)$row['auto_search'], // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            // Auto-apply remains disabled until opt-in and approved matching algorithm exist.
            'auto_apply'=>false, // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            'advanced_ai'=>(bool)$row['advanced_ai'], // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Explicação DevIN: Finaliza expressão, lista, função ou bloco sintático.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // O chamador deve ter iniciado uma transação antes de adquirir o bloqueio.
    public static function lockAccount(mysqli $db, string $ownerType, int $ownerId): void // Explicação DevIN: Declara função/método lockAccount, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::enabled()) return; // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $sql = match ($ownerType) { // Explicação DevIN: Atribui um valor à variável PHP $sql.
            'empresa' => 'SELECT id_empresa FROM empresa WHERE id_empresa=? FOR UPDATE', // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            'pessoa' => 'SELECT id_pessoa FROM pessoa WHERE id_pessoa=? FOR UPDATE', // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
            default => throw new InvalidArgumentException('Tipo de conta inválido.'), // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
        }; // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt = $db->prepare($sql); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $ownerId); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $found = $stmt->get_result()->num_rows === 1; // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Explicação DevIN: Continua expressão ou bloco pertencente a função lockAccount.
        if (!$found) throw new DomainException('Conta não encontrada.'); // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function jobUsage(mysqli $db, int $companyId): array // Explicação DevIN: Declara função/método jobUsage, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $rights = self::forAccount($db, 'empresa', $companyId); // Explicação DevIN: Atribui um valor à variável PHP $rights.
        $stmt = $db->prepare('SELECT COUNT(*) AS n FROM vagas WHERE id_empresa=? AND encerrada_em IS NULL'); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $companyId); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $used = (int)$stmt->get_result()->fetch_assoc()['n']; // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Explicação DevIN: Continua expressão ou bloco pertencente a função jobUsage.
        return ['used'=>$used,'limit'=>$rights['max_active_jobs'],'plan_title'=>$rights['plan_title']]; // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function assertMayPostJob(mysqli $db, int $companyId): void // Explicação DevIN: Declara função/método assertMayPostJob, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::enabled()) return; // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $usage = self::jobUsage($db, $companyId); // Explicação DevIN: Atribui um valor à variável PHP $usage.
        if ($usage['limit'] !== null && $usage['used'] >= $usage['limit']) { // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new CommercialQuotaException('Limite de vagas ativas alcançado no seu plano.'); // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
        } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function applicationUsage(mysqli $db, int $personId): array // Explicação DevIN: Declara função/método applicationUsage, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $rights = self::forAccount($db, 'pessoa', $personId); // Explicação DevIN: Atribui um valor à variável PHP $rights.
        $month = $db->query('SELECT DATE_FORMAT(CURDATE(), "%Y-%m-01")')->fetch_row()[0]; // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
        $stmt = $db->prepare('SELECT COUNT(*) AS n FROM candidatura
            WHERE id_pessoa=? AND data_candidatura>=? AND data_candidatura<DATE_ADD(?,INTERVAL 1 MONTH)'); // Explicação DevIN: Continua expressão ou bloco pertencente a função applicationUsage.
        $stmt->bind_param('iss', $personId, $month, $month); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $existing = (int)$stmt->get_result()->fetch_assoc()['n']; // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Explicação DevIN: Continua expressão ou bloco pertencente a função applicationUsage.
        $stmt = $db->prepare('SELECT submitted_count FROM devin_billing_application_usage WHERE person_id=? AND month_start=?'); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('is', $personId, $month); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stored = (int)($stmt->get_result()->fetch_assoc()['submitted_count'] ?? 0); // Explicação DevIN: Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Explicação DevIN: Continua expressão ou bloco pertencente a função applicationUsage.
        return ['used'=>max($existing,$stored),'limit'=>$rights['max_applications_month'], // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
            'plan_title'=>$rights['plan_title'],'month_start'=>$month]; // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    private static function checkApplicationUsage(array $usage): void // Explicação DevIN: Declara função/método checkApplicationUsage, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($usage['limit'] !== null && $usage['used'] >= $usage['limit']) { // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new CommercialQuotaException('Limite mensal de candidaturas atingido.'); // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
        } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function assertMayApply(mysqli $db, int $personId): void // Explicação DevIN: Declara função/método assertMayApply, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::enabled()) return; // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        self::checkApplicationUsage(self::applicationUsage($db, $personId)); // Explicação DevIN: Continua expressão ou bloco pertencente a função assertMayApply.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Deve ser chamado sob lockAccount, na mesma transação que cria a candidatura.
    public static function reserveApplication(mysqli $db, int $personId): void // Explicação DevIN: Declara função/método reserveApplication, com seus parâmetros e comportamento.
    { // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::enabled()) return; // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $usage = self::applicationUsage($db, $personId); // Explicação DevIN: Atribui um valor à variável PHP $usage.
        self::checkApplicationUsage($usage); // Explicação DevIN: Continua expressão ou bloco pertencente a função reserveApplication.
        $next = $usage['used'] + 1; // Explicação DevIN: Atribui um valor à variável PHP $next.
        $month = $usage['month_start']; // Explicação DevIN: Atribui um valor à variável PHP $month.
        $stmt = $db->prepare('INSERT INTO devin_billing_application_usage (person_id,month_start,submitted_count)
            VALUES (?,?,?) ON DUPLICATE KEY UPDATE submitted_count=GREATEST(submitted_count,?)'); // Explicação DevIN: Continua expressão ou bloco pertencente a função reserveApplication.
        $stmt->bind_param('isii', $personId, $month, $next, $next); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Explicação DevIN: Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Explicação DevIN: Continua expressão ou bloco pertencente a função reserveApplication.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
