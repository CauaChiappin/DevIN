<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
require_once __DIR__ . '/../controllers/AdminOverview.php'; // Inclui dependência PHP necessária à execução do módulo.
$adminOverview = []; // Atribui um valor à variável PHP $adminOverview.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $adminDb = getDatabaseConnection(); // Atribui um valor à variável PHP $adminDb.
    try { $adminOverview = devinAdminOverview($adminDb); } finally { $adminDb->close(); } // Inicia bloco de operação com tratamento de possíveis falhas.
} catch (Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('DevIN ADM: estatísticas indisponíveis (' . get_class($error) . ').'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$words = [ // Atribui um valor à variável PHP $words.
    'pt-BR' => ['title'=>'Visão geral do DevIN', 'intro'=>'Indicadores atualizados ao abrir a página. Recursos que ainda não estão configurados aparecem como indisponíveis.', 'companies'=>'Empresas', 'people'=>'Pessoas', 'jobs'=>'Vagas', 'applications'=>'Candidaturas', 'hired'=>'Contratações confirmadas', 'reports'=>'Denúncias pendentes', 'support'=>'Suporte aberto', 'rank'=>'Empresas com mais vagas', 'none'=>'Nenhuma empresa cadastrada.', 'missing'=>'Indisponível'], // Declara ou continua um valor literal usado pela instrução em andamento.
    'en' => ['title'=>'DevIN overview', 'intro'=>'Indicators refresh when you open this page. Features not yet configured are marked unavailable.', 'companies'=>'Companies', 'people'=>'People', 'jobs'=>'Jobs', 'applications'=>'Applications', 'hired'=>'Confirmed hires', 'reports'=>'Pending reports', 'support'=>'Open support tickets', 'rank'=>'Companies with the most jobs', 'none'=>'No companies registered.', 'missing'=>'Unavailable'], // Declara ou continua um valor literal usado pela instrução em andamento.
    'es' => ['title'=>'Resumen de DevIN', 'intro'=>'Los indicadores se actualizan al abrir esta página. Los recursos sin configurar se muestran como no disponibles.', 'companies'=>'Empresas', 'people'=>'Personas', 'jobs'=>'Empleos', 'applications'=>'Postulaciones', 'hired'=>'Contrataciones confirmadas', 'reports'=>'Denuncias pendientes', 'support'=>'Soporte abierto', 'rank'=>'Empresas con más empleos', 'none'=>'No hay empresas registradas.', 'missing'=>'No disponible'], // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
$labels = $words[$idiomaAtual] ?? $words['pt-BR']; // Atribui um valor à variável PHP $labels.
$metrics = [ // Atribui um valor à variável PHP $metrics.
    ['companies', 'empresas'], ['people', 'pessoas'], ['jobs', 'vagas'], ['applications', 'candidaturas'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['hired', 'contratacoes'], ['reports', 'denuncias_pendentes'], ['support', 'suporte_aberto'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
]; // Finaliza expressão, lista, função ou bloco sintático.
?>
<section class="admin-overview" aria-label="<?= h($labels['title']) ?>"> <!-- Declara seção temática. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
    <header class="admin-overview-header"> <!-- Declara cabeçalho da seção ou página. -->
        <h1><?= h($labels['title']) ?></h1> <!-- Declara título principal. Contém dado dinâmico processado pelo PHP. -->
        <p><?= h($labels['intro']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
    </header> <!-- Fecha elemento header do documento. -->
    <nav class="admin-overview-shortcuts" aria-label="Acesso rápido aos menus administrativos"> <!-- Detalhe DevIN: Apresenta atalhos acessíveis sem duplicar os indicadores. -->
        <?php foreach ([['empresas','building','companies'], ['posts','briefcase','jobs'], ['candidatos','user','people'], ['reports','flag','reports'], ['suporte','lifebuoy','support']] as [$shortcutPage, $shortcutIcon, $shortcutLabel]): ?> <!-- Detalhe DevIN: Reutiliza as categorias e traduções já existentes. -->
            <a href="adm.php?pagina=<?= h($shortcutPage) ?>"><?= dashboardIcon($shortcutIcon) ?><span><?= h($labels[$shortcutLabel]) ?></span></a> <!-- Detalhe DevIN: Acessa diretamente as seções existentes. -->
        <?php endforeach; ?>
    </nav> <!-- Detalhe DevIN: Encerra a navegação rápida do Início. -->
    <div class="admin-overview-grid"> <!-- Declara agrupamento de elementos. -->
        <?php foreach ($metrics as [$caption, $key]): ?>
            <?php $metricAvailable = isset($adminOverview[$key]); ?>
            <article class="admin-metric"> <!-- Declara conteúdo independente. -->
                <h2><?= h($labels[$caption]) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                <?php if ($metricAvailable): ?>
                    <strong class="admin-metric__value"><?= number_format((int) $adminOverview[$key], 0, ',', '.') ?></strong> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                <?php else: ?>
                    <span class="admin-metric__unavailable" role="status"><?= h($labels['missing']) ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
            </article> <!-- Fecha elemento article do documento. -->
        <?php endforeach; ?>
    </div> <!-- Fecha elemento div do documento. -->
    <section class="admin-overview-ranking"> <!-- Declara seção temática. -->
        <h2><?= h($labels['rank']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
        <?php if (empty($adminOverview['top_empresas'])): ?>
            <p><?= h($labels['none']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
        <?php else: ?>
            <ol> <!-- Declara elemento de marcação. -->
            <?php foreach ($adminOverview['top_empresas'] as $row): ?>
                <li><span><?= h((string) $row['nome']) ?></span><strong><?= (int) $row['vagas'] ?> <?= h($labels['jobs']) ?></strong></li> <!-- Declara item da lista. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
            <?php endforeach; ?>
            </ol> <!-- Fecha elemento ol do documento. -->
        <?php endif; ?>
    </section> <!-- Fecha elemento section do documento. -->
</section> <!-- Fecha elemento section do documento. -->
