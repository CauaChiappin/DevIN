<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/recuperacao.php
 * Finalidade: recuperacao.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
startSecureSession(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

$erro = $_SESSION['erro_recuperacao'] ?? ''; // Atribui um valor à variável PHP $erro.
$sucesso = $_SESSION['sucesso_recuperacao'] ?? ''; // Atribui um valor à variável PHP $sucesso.
// Exibe mensagens da etapa anterior uma única vez; ao removê-las, uma atualização não repete avisos antigos.
unset($_SESSION['erro_recuperacao'], $_SESSION['sucesso_recuperacao']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->
<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Recuperação de Senha</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/recuperacao.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->
<body> <!-- Declara corpo visível da página. -->
    <main class="recovery-wrapper"> <!-- Declara conteúdo principal da página. -->
        <section class="card-box" aria-labelledby="rec-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <a class="brand-link" href="index.php">Dev<span>IN</span></a> <!-- Declara link de navegação. A linha reúne múltiplos elementos. -->
            <h1 id="rec-title">Recuperação de senha</h1> <!-- Declara título principal. -->

            <?php if ($erro): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div> <!-- Declara agrupamento de elementos. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>
            <?php if ($sucesso): ?>
                <div class="alert alert-success" role="status"><?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?></div> <!-- Declara agrupamento de elementos. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>

            <form action="processar.php" method="POST" id="formRecuperacao"> <!-- Declara formulário de entrada de dados. -->
                <!-- Define a ação do endpoint e associa a solicitação ao token da sessão. -->
                <input type="hidden" name="acao" value="solicitar_recuperacao"> <!-- Declara campo de entrada. -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->

                <div class="input-block"> <!-- Declara agrupamento de elementos. -->
                    <label for="email">Email:</label> <!-- Declara rótulo associado a um campo. -->
                    <div class="input-icon-field"> <!-- Declara agrupamento de elementos. -->
              
                        <input type="email" id="email" name="email" required placeholder="✉ Informe seu email..." autocomplete="email"> <!-- Declara campo de entrada. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </div> <!-- Fecha elemento div do documento. -->

                <div class="btn-group"> <!-- Declara agrupamento de elementos. -->
                    <a href="login.php" class="btn btn-secondary">Voltar</a> <!-- Declara link de navegação. -->
                    <button type="submit" class="btn btn-primary" id="btnEnviar">Enviar</button> <!-- Declara botão de ação. -->
                </div> <!-- Fecha elemento div do documento. -->
            </form> <!-- Fecha elemento form do documento. -->
        </section> <!-- Fecha elemento section do documento. -->
    </main> <!-- Fecha elemento main do documento. -->

    <footer class="recovery-footer"> <!-- Declara rodapé. -->
        Dev<span>IN</span> | Escola Profª Alcina Dantas Feijão | DevIN 2026. Todos os direitos reservados. <!-- Declara trecho em linha. -->
    </footer> <!-- Fecha elemento footer do documento. -->

    <script src="../js/recuperacao.js"></script> <!-- Declara script ou dependência JavaScript. -->
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->
