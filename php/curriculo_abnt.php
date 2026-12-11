<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/curriculo_abnt.php
 * Finalidade: curriculo abnt.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.

requireWebAuth('pessoa'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
if (($_SESSION['resume_abnt_consent'] ?? false) !== true) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Location: curriculo_upload.php?etapa=abnt'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->

<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Revisão do currículo</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/cadastrostyle.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/curriculo.css?v=<?= filemtime(__DIR__ . '/../css/curriculo.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->

<body class="curriculo-page resume-onboarding-page"> <!-- Declara corpo visível da página. -->
    <main class="resume-onboarding"> <!-- Declara conteúdo principal da página. -->
        <header class="cadastro-header"> <!-- Declara cabeçalho da seção ou página. -->
            <div class="brand-logo"><a href="index.php">Dev<span>IN</span></a></div> <!-- Declara agrupamento de elementos. A linha reúne múltiplos elementos. -->
            <a class="header-action" href="logout.php">Sair</a> <!-- Declara link de navegação. -->
        </header> <!-- Fecha elemento header do documento. -->
        <section class="resume-onboarding__panel resume-review" data-abnt-review data-csrf="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara seção temática. Contém dado dinâmico processado pelo PHP. -->
            <p class="resume-onboarding__eyebrow">REVISÃO ORIENTATIVA</p> <!-- Declara parágrafo. -->
            <h1>Revisar meu currículo</h1> <!-- Declara título principal. -->
            <p>A análise avalia clareza, organização e apresentação. A ABNT não tem uma norma obrigatória específica para currículos, então o resultado não é um certificado de conformidade.</p> <!-- Declara parágrafo. -->
            <button class="resume-onboarding__button resume-onboarding__button--primary" type="button" data-abnt-run>Iniciar revisão</button> <!-- Declara botão de ação. -->
            <p class="resume-review__status" data-abnt-status role="status" aria-live="polite">Seu arquivo será enviado ao Google Gemini para análise.</p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
            <div class="resume-review__result" data-abnt-result hidden></div> <!-- Declara agrupamento de elementos. -->
            <a class="resume-onboarding__back" href="pessoa.php?pagina=curriculo">Ir para meu currículo</a> <!-- Declara link de navegação. -->
        </section> <!-- Fecha elemento section do documento. -->
    </main> <!-- Fecha elemento main do documento. -->
    <script src="../js/curriculo-abnt.js?v=<?= filemtime(__DIR__ . '/../js/curriculo-abnt.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->