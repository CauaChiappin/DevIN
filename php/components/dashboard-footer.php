<footer class="dashboard-footer"> <!-- Declara rodapé. -->
    <div class="dashboard-footer__inner"> <!-- Declara agrupamento de elementos. -->
        <div class="dashboard-footer__brand"> <!-- Declara agrupamento de elementos. -->
            <h2>DevIN</h2> <!-- Declara subtítulo de segundo nível. -->
            <p>Conectamos estudantes a vagas, estágios e oportunidades de jovem aprendiz.</p> <!-- Declara parágrafo. -->
            <div class="dashboard-footer__social"> <!-- Declara agrupamento de elementos. -->
                <a href="https://github.com/CauaChiappin/DevIN" aria-label="Repositório do DevIN no GitHub"> <!-- Declara link de navegação. Inclui atributos de acessibilidade. -->
                    <img src="../img/github.png" alt=""> <!-- Declara imagem na interface. -->
                </a> <!-- Fecha elemento a do documento. -->
                <a href="https://www.exposoftalcina.com/" aria-label="Escola Profª Alcina Dantas Feijão"> <!-- Declara link de navegação. Inclui atributos de acessibilidade. -->
                    <img src="../img/Alcina.jpeg" alt=""> <!-- Declara imagem na interface. -->
                </a> <!-- Fecha elemento a do documento. -->
            </div> <!-- Fecha elemento div do documento. -->
        </div> <!-- Fecha elemento div do documento. -->

        <nav class="dashboard-footer__column" aria-label="Conheça o DevIN"> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
            <h3>Conheça o DevIN</h3> <!-- Declara subtítulo de terceiro nível. -->
            <a href="index.php#inicio">Início</a> <!-- Declara link de navegação. -->
            <a href="index.php#conheca">Sobre o DevIN</a> <!-- Declara link de navegação. -->
            <a href="<?= h($tipo . '.php?pagina=inicio') ?>">Meu painel</a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
        </nav> <!-- Fecha elemento nav do documento. -->

        <nav class="dashboard-footer__column" aria-label="Etapas"> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
            <h3>Etapas</h3> <!-- Declara subtítulo de terceiro nível. -->
            <a href="index.php#etapas">Como funciona</a> <!-- Declara link de navegação. -->
            <a href="index.php#etapas">Currículo ideal</a> <!-- Declara link de navegação. -->
            <a href="<?= h($tipo . '.php?pagina=inicio') ?>">Voltar ao painel</a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
        </nav> <!-- Fecha elemento nav do documento. -->

        <div class="dashboard-footer__column"> <!-- Declara agrupamento de elementos. -->
            <h3>Contato</h3> <!-- Declara subtítulo de terceiro nível. -->
            <a href="mailto:devinalcina@gmail.com">devinalcina@gmail.com</a> <!-- Declara link de navegação. -->
            <a href="tel:+5511965512472">(11) 96551-2472</a> <!-- Declara link de navegação. -->
            <a href="<?= h($tipo . '.php?pagina=suporte') ?>">Central de ajuda</a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
        </div> <!-- Fecha elemento div do documento. -->

        <hr class="dashboard-footer__divider"> <!-- Declara elemento de marcação. -->
        <p class="dashboard-footer__copyright"> <!-- Declara parágrafo. -->
            DevIN | Escola Profª Alcina Dantas Feijão | © DevIN <?= date('Y') ?>. Todos os direitos reservados. <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
        </p> <!-- Fecha elemento p do documento. -->
    </div> <!-- Fecha elemento div do documento. -->
</footer> <!-- Fecha elemento footer do documento. -->
