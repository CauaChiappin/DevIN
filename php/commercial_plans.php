<?php // Explicação DevIN: Abre código PHP interpretado no servidor.
declare(strict_types=1); // Explicação DevIN: Habilita a verificação estrita de tipos no PHP.

require_once __DIR__ . '/middlewares/auth.php'; // Explicação DevIN: Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/security.php'; // Explicação DevIN: Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/helpers.php'; // Explicação DevIN: Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/CommercialEntitlements.php'; // Explicação DevIN: Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/CommercialPlanCatalog.php'; // Explicação DevIN: Inclui dependência PHP necessária à execução do módulo.
$actor = requireWebAuth(); // Explicação DevIN: Atribui um valor à variável PHP $actor.
$tipo = (string)$actor['tipo']; // Explicação DevIN: Atribui um valor à variável PHP $tipo.
if (!in_array($tipo, ['empresa', 'pessoa'], true)) { // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    http_response_code(403); // Explicação DevIN: Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Área disponível para contas de pessoa e empresa.'); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$plans = []; // Explicação DevIN: Atribui um valor à variável PHP $plans.
$usage = null; // Explicação DevIN: Atribui um valor à variável PHP $usage.
$loadError = false; // Explicação DevIN: Atribui um valor à variável PHP $loadError.
try { // Explicação DevIN: Inicia bloco de operação com tratamento de possíveis falhas.
    $db = getDatabaseConnection(); // Explicação DevIN: Atribui um valor à variável PHP $db.
    try { // Explicação DevIN: Inicia bloco de operação com tratamento de possíveis falhas.
        $plans = CommercialPlanCatalog::forAudience($db, $tipo); // Explicação DevIN: Atribui um valor à variável PHP $plans.
        if (CommercialEntitlements::enabled()) { // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $usage = $tipo === 'empresa' // Explicação DevIN: Atribui um valor à variável PHP $usage.
                ? CommercialEntitlements::jobUsage($db, (int)$actor['id']) // Explicação DevIN: Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : CommercialEntitlements::applicationUsage($db, (int)$actor['id']); // Explicação DevIN: Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } finally { // Explicação DevIN: Declara limpeza ou finalização executada ao encerrar a tentativa.
        $db->close(); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (Throwable $error) { // Explicação DevIN: Captura exceção ou erro para tratar a falha de execução.
    error_log('DevIN commercial preview: ' . $error->getMessage()); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $loadError = true; // Explicação DevIN: Atribui um valor à variável PHP $loadError.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$free = CommercialEntitlements::freeLimits($tipo); // Explicação DevIN: Atribui um valor à variável PHP $free.
$limitKey = $tipo === 'empresa' ? 'max_active_jobs' : 'max_applications_month'; // Explicação DevIN: Atribui um valor à variável PHP $limitKey.
$unit = $tipo === 'empresa' ? 'vagas ativas' : 'candidaturas por mês'; // Explicação DevIN: Atribui um valor à variável PHP $unit.
?>
<!doctype html> <!-- Explicação DevIN: Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Explicação DevIN: Declara elemento raiz do documento HTML. -->
<head> <!-- Explicação DevIN: Declara metadados e dependências do documento. -->
    <meta charset="utf-8"> <!-- Explicação DevIN: Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width,initial-scale=1"> <!-- Explicação DevIN: Declara metadado de navegação. -->
    <meta name="robots" content="noindex,nofollow"> <!-- Explicação DevIN: Declara metadado de navegação. -->
    <title>Planos e benefícios | DevIN</title> <!-- Explicação DevIN: Declara elemento de marcação. -->
    <link rel="stylesheet" href="../css/commercial-admin.css"> <!-- Explicação DevIN: Declara dependência ou relação com arquivo externo. -->
</head> <!-- Explicação DevIN: Fecha elemento head do documento. -->
<body> <!-- Explicação DevIN: Declara corpo visível da página. -->
<main class="commercial-shell"> <!-- Explicação DevIN: Declara conteúdo principal da página. -->
    <header class="commercial-head"> <!-- Explicação DevIN: Declara cabeçalho da seção ou página. -->
        <a href="<?= h($tipo . '.php?pagina=inicio') ?>">← Voltar ao DevIN</a> <!-- Explicação DevIN: Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
        <span>DEVIN · PLANOS E BENEFÍCIOS</span> <!-- Explicação DevIN: Declara trecho em linha. -->
        <h1>Conheça os planos</h1> <!-- Explicação DevIN: Declara título principal. -->
        <p>Prévia em desenvolvimento. Nenhum plano está disponível para compra nesta página.</p> <!-- Explicação DevIN: Declara parágrafo. -->
    </header> <!-- Explicação DevIN: Fecha elemento header do documento. -->
    <?php if ($loadError): ?>
        <p role="status">Não foi possível carregar todos os dados comerciais agora. Tente novamente mais tarde.</p> <!-- Explicação DevIN: Declara parágrafo. -->
    <?php endif; ?>
    <?php if ($usage !== null): ?>
        <section class="commercial-card"> <!-- Explicação DevIN: Declara seção temática. -->
            <h2>Seu plano: <?= h($usage['plan_title']) ?></h2> <!-- Explicação DevIN: Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
            <p>Uso: <?= (int)$usage['used'] ?> / <?= $usage['limit'] === null ? 'Sem limite' : (int)$usage['limit'] ?> <?= h($unit) ?>.</p> <!-- Explicação DevIN: Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
        </section> <!-- Explicação DevIN: Fecha elemento section do documento. -->
    <?php elseif (!CommercialEntitlements::enabled()): ?>
        <p>As novas cotas estão desativadas. O uso atual do site não foi alterado.</p> <!-- Explicação DevIN: Declara parágrafo. -->
    <?php endif; ?>
    <section class="commercial-grid" aria-label="Comparação de planos"> <!-- Explicação DevIN: Declara seção temática. Inclui atributos de acessibilidade. -->
        <article class="commercial-card"> <!-- Explicação DevIN: Declara conteúdo independente. -->
            <h2>Gratuito</h2> <!-- Explicação DevIN: Declara subtítulo de segundo nível. -->
            <p>R$ 0</p> <!-- Explicação DevIN: Declara parágrafo. -->
            <p><?= (int)$free[$limitKey] ?> <?= h($unit) ?> (limite proposto).</p> <!-- Explicação DevIN: Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
        </article> <!-- Explicação DevIN: Fecha elemento article do documento. -->
        <?php foreach ($plans as $plan): ?>
            <article class="commercial-card"> <!-- Explicação DevIN: Declara conteúdo independente. -->
                <h2><?= h($plan['title']) ?></h2> <!-- Explicação DevIN: Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                <p>Em preparação · preço a definir</p> <!-- Explicação DevIN: Declara parágrafo. -->
                <p><?= $plan[$limitKey] === null ? 'Sem limite de' : (int)$plan[$limitKey] ?> <?= h($unit) ?>.</p> <!-- Explicação DevIN: Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php if ((bool)$plan['hide_ads']): ?>
                    <p>Experiência sem anúncios (prevista).</p> <!-- Explicação DevIN: Declara parágrafo. -->
                <?php endif; ?>
                <?php if ((bool)$plan['auto_search']): ?>
                    <p>Busca inteligente (prevista).</p> <!-- Explicação DevIN: Declara parágrafo. -->
                <?php endif; ?>
                <?php if ((bool)$plan['advanced_ai']): ?>
                    <p>Recursos avançados de IA (previstos).</p> <!-- Explicação DevIN: Declara parágrafo. -->
                <?php endif; ?>
            </article> <!-- Explicação DevIN: Fecha elemento article do documento. -->
        <?php endforeach; ?>
    </section> <!-- Explicação DevIN: Fecha elemento section do documento. -->
</main> <!-- Explicação DevIN: Fecha elemento main do documento. -->
</body> <!-- Explicação DevIN: Fecha elemento body do documento. -->
</html> <!-- Explicação DevIN: Fecha elemento html do documento. -->
