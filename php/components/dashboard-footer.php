<footer class="dashboard-footer"> <!-- Explicação DevIN: Declara rodapé. -->
    <div class="dashboard-footer__inner"> <!-- Explicação DevIN: Declara agrupamento de elementos. -->
        <div class="dashboard-footer__brand"> <!-- Explicação DevIN: Declara agrupamento de elementos. -->
            <h2>DevIN</h2> <!-- Explicação DevIN: Declara subtítulo de segundo nível. -->
            <p>Conectamos estudantes a vagas, estágios e oportunidades de jovem aprendiz.</p> <!-- Explicação DevIN: Declara parágrafo. -->
            <div class="dashboard-footer__social"> <!-- Explicação DevIN: Declara agrupamento de elementos. -->
                <a href="https://github.com/CauaChiappin/DevIN" aria-label="Repositório do DevIN no GitHub"> <!-- Explicação DevIN: Declara link de navegação. Inclui atributos de acessibilidade. -->
                    <img src="../img/github.png" alt=""> <!-- Explicação DevIN: Declara imagem na interface. -->
                </a> <!-- Explicação DevIN: Fecha elemento a do documento. -->
                <a href="https://www.exposoftalcina.com/" aria-label="Escola Profª Alcina Dantas Feijão"> <!-- Explicação DevIN: Declara link de navegação. Inclui atributos de acessibilidade. -->
                    <img src="../img/Alcina.jpeg" alt=""> <!-- Explicação DevIN: Declara imagem na interface. -->
                </a> <!-- Explicação DevIN: Fecha elemento a do documento. -->
            </div> <!-- Explicação DevIN: Fecha elemento div do documento. -->
        </div> <!-- Explicação DevIN: Fecha elemento div do documento. -->

        <nav class="dashboard-footer__column" aria-label="Conheça o DevIN"> <!-- Explicação DevIN: Declara navegação. Inclui atributos de acessibilidade. -->
            <h3>Conheça o DevIN</h3> <!-- Explicação DevIN: Declara subtítulo de terceiro nível. -->
            <a href="index.php#inicio">Início</a> <!-- Explicação DevIN: Declara link de navegação. -->
            <a href="index.php#conheca">Sobre o DevIN</a> <!-- Explicação DevIN: Declara link de navegação. -->
            <a href="<?= h($tipo . '.php?pagina=inicio') ?>">Meu painel</a> <!-- Explicação DevIN: Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
        </nav> <!-- Explicação DevIN: Fecha elemento nav do documento. -->

        <nav class="dashboard-footer__column" aria-label="Etapas"> <!-- Explicação DevIN: Declara navegação. Inclui atributos de acessibilidade. -->
            <h3>Etapas</h3> <!-- Explicação DevIN: Declara subtítulo de terceiro nível. -->
            <a href="index.php#etapas">Como funciona</a> <!-- Explicação DevIN: Declara link de navegação. -->
            <a href="index.php#etapas">Currículo ideal</a> <!-- Explicação DevIN: Declara link de navegação. -->
            <a href="<?= h($tipo . '.php?pagina=inicio') ?>">Voltar ao painel</a> <!-- Explicação DevIN: Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
        </nav> <!-- Explicação DevIN: Fecha elemento nav do documento. -->

        <div class="dashboard-footer__column"> <!-- Explicação DevIN: Declara agrupamento de elementos. -->
            <h3>Contato</h3> <!-- Explicação DevIN: Declara subtítulo de terceiro nível. -->
            <a href="mailto:devinalcina@gmail.com">devinalcina@gmail.com</a> <!-- Explicação DevIN: Declara link de navegação. -->
            <a href="tel:+5511965512472">(11) 96551-2472</a> <!-- Explicação DevIN: Declara link de navegação. -->
            <a href="<?= h($tipo . '.php?pagina=suporte') ?>">Central de ajuda</a> <!-- Explicação DevIN: Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
        </div> <!-- Explicação DevIN: Fecha elemento div do documento. -->

        <hr class="dashboard-footer__divider"> <!-- Explicação DevIN: Declara elemento de marcação. -->
        <p class="dashboard-footer__copyright"> <!-- Explicação DevIN: Declara parágrafo. -->
            DevIN | Escola Profª Alcina Dantas Feijão | © DevIN <?= date('Y') ?>. Todos os direitos reservados. <!-- Explicação DevIN: Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
        </p> <!-- Explicação DevIN: Fecha elemento p do documento. -->
    </div> <!-- Explicação DevIN: Fecha elemento div do documento. -->
</footer> <!-- Explicação DevIN: Fecha elemento footer do documento. -->
