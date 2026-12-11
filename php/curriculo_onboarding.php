<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/curriculo_onboarding.php
 * Finalidade: curriculo onboarding.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.

requireWebAuth('pessoa'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->

<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Seu currículo</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/cadastrostyle.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/site-navigation.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/curriculo.css?v=<?= filemtime(__DIR__ . '/../css/curriculo.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->

<body class="curriculo-page resume-onboarding-page"> <!-- Declara corpo visível da página. -->
    <main class="resume-onboarding"> <!-- Declara conteúdo principal da página. -->
        <header class="cadastro-header"> <!-- Declara cabeçalho da seção ou página. -->
            <div class="brand-logo"><a href="index.php">Dev<span>IN</span></a></div> <!-- Declara agrupamento de elementos. A linha reúne múltiplos elementos. -->
            <a class="header-action" href="logout.php">Sair</a> <!-- Declara link de navegação. -->
        </header> <!-- Fecha elemento header do documento. -->

        <section class="resume-onboarding__panel" aria-labelledby="onboarding-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <p class="resume-onboarding__eyebrow">PRÓXIMA ETAPA</p> <!-- Declara parágrafo. -->
            <h1 id="onboarding-title">Você já tem um currículo?</h1> <!-- Declara título principal. -->
            <p>Adicione um arquivo que já está pronto ou crie seu currículo com ajuda da IA.</p> <!-- Declara parágrafo. -->

            <div class="resume-onboarding__choices" data-onboarding-existing> <!-- Declara agrupamento de elementos. -->
                <a class="resume-onboarding__choice resume-onboarding__choice--primary" href="curriculo_upload.php"> <!-- Declara link de navegação. -->
                    <span aria-hidden="true">↑</span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. -->
                    <span><strong>Sim, já tenho</strong><small>Enviar PDF ou documento do Word</small></span> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
                </a> <!-- Fecha elemento a do documento. -->
                <button class="resume-onboarding__choice" type="button" data-onboarding-no> <!-- Declara botão de ação. -->
                    <span aria-hidden="true">＋</span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. -->
                    <span><strong>Ainda não</strong><small>Escolher como continuar</small></span> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
                </button> <!-- Fecha elemento button do documento. -->
            </div> <!-- Fecha elemento div do documento. -->

            <div class="resume-onboarding__followup" data-onboarding-followup hidden tabindex="-1"> <!-- Declara agrupamento de elementos. -->
                <h2>Quer criar um currículo com ajuda da IA?</h2> <!-- Declara subtítulo de segundo nível. -->
                <div class="resume-onboarding__actions"> <!-- Declara agrupamento de elementos. -->
                    <a class="resume-onboarding__button resume-onboarding__button--primary" href="cadastrar_curriculo.php?ia=1">Sim, quero criar</a> <!-- Declara link de navegação. -->
                    <a class="resume-onboarding__button" href="pessoa.php?pagina=curriculo&sem_curriculo=1">Não, continuar sem currículo</a> <!-- Declara link de navegação. -->
                    <button class="resume-onboarding__back" type="button" data-onboarding-back>Voltar</button> <!-- Declara botão de ação. -->
                </div> <!-- Fecha elemento div do documento. -->
            </div> <!-- Fecha elemento div do documento. -->
        </section> <!-- Fecha elemento section do documento. -->
    </main> <!-- Fecha elemento main do documento. -->
    <script src="../js/site-navigation.js"></script> <!-- Declara script ou dependência JavaScript. -->
    <script>
        (() => { // Continua expressão ou bloco pertencente a marcação script.
            const choices = document.querySelector('[data-onboarding-existing]'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const followup = document.querySelector('[data-onboarding-followup]'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const noButton = document.querySelector('[data-onboarding-no]'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const backButton = document.querySelector('[data-onboarding-back]'); // Interage com a página, elementos visíveis ou eventos do navegador.
            if (!(choices instanceof HTMLElement) || !(followup instanceof HTMLElement) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                || !(noButton instanceof HTMLButtonElement) || !(backButton instanceof HTMLButtonElement)) return; // Continua a expressão lógica, encadeamento ou associação do comando anterior.

            noButton.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
                choices.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
                followup.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
                followup.focus(); // Continua expressão ou bloco pertencente a marcação script.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            backButton.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
                followup.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
                choices.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
                noButton.focus(); // Continua expressão ou bloco pertencente a marcação script.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        })(); // Continua expressão ou bloco pertencente a marcação script.
    </script>
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->