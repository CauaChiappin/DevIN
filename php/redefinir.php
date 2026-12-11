<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/redefinir.php
 * Finalidade: redefinir.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
startSecureSession(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

/* A sessão só recebe esta marca após o servidor validar o código de recuperação. Sem ela,
 * o acesso direto à URL retorna ao início e não permite trocar a senha de outra conta. */
if (empty($_SESSION['recuperacao_verificada'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Location: recuperacao.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$erro = $_SESSION['erro_redefinir'] ?? ''; // Atribui um valor à variável PHP $erro.
unset($_SESSION['erro_redefinir']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->
<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Redefinir Senha</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/recuperacao.css?v=<?= filemtime(__DIR__ . '/../css/recuperacao.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->
<body> <!-- Declara corpo visível da página. -->
    <main class="recovery-wrapper"> <!-- Declara conteúdo principal da página. -->
        <section class="card-box" aria-labelledby="reset-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <a class="brand-link" href="index.php">Dev<span>IN</span></a> <!-- Declara link de navegação. A linha reúne múltiplos elementos. -->
            <h1 id="reset-title" class="title-page">Recuperação de senha</h1> <!-- Declara título principal. -->

            <?php if ($erro): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div> <!-- Declara agrupamento de elementos. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>

            <form action="processar.php" method="POST" id="formReset"> <!-- Declara formulário de entrada de dados. -->
                <!-- O backend usa a ação e o token para validar e processar a troca de senha. -->
                <input type="hidden" name="acao" value="redefinir_senha"> <!-- Declara campo de entrada. -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->

                <div class="input-block"> <!-- Declara agrupamento de elementos. -->
                    <label for="nova_senha">Senha:</label> <!-- Declara rótulo associado a um campo. -->
                    <div class="password-wrapper"> <!-- Declara agrupamento de elementos. -->
                        <input type="password" id="nova_senha" name="nova_senha" required minlength="8" autocomplete="new-password"> <!-- Declara campo de entrada. -->
                        <button type="button" class="eye-toggle" data-toggle="nova_senha" aria-label="Mostrar senha"> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                            <img class="toggle-password-eye" src="../img/olho_fechado.png" alt=""> <!-- Declara imagem na interface. -->
                        </button> <!-- Fecha elemento button do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="checklist"> <!-- Declara agrupamento de elementos. -->
                        <div class="check-item check-invalid" id="req-len"> <!-- Declara agrupamento de elementos. -->
                            <span class="icon">ⓘ</span> No mínimo 8 caracteres <!-- Declara trecho em linha. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <div class="check-item check-invalid" id="req-upper"> <!-- Declara agrupamento de elementos. -->
                            <span class="icon">ⓘ</span> Pelo menos 1 letra maiúscula (A-Z) <!-- Declara trecho em linha. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <div class="check-item check-invalid" id="req-special"> <!-- Declara agrupamento de elementos. -->
                            <span class="icon">ⓘ</span> Pelo menos 1 caracter especial (como ! @ # $) <!-- Declara trecho em linha. -->
                        </div> <!-- Fecha elemento div do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </div> <!-- Fecha elemento div do documento. -->

                <div class="input-block"> <!-- Declara agrupamento de elementos. -->
                    <label for="confirmar_senha">Confirmar Senha:</label> <!-- Declara rótulo associado a um campo. -->
                    <div class="password-wrapper"> <!-- Declara agrupamento de elementos. -->
                        <input type="password" id="confirmar_senha" name="confirmar_senha" required minlength="8" autocomplete="new-password"> <!-- Declara campo de entrada. -->
                        <button type="button" class="eye-toggle" data-toggle="confirmar_senha" aria-label="Mostrar senha"> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                            <img class="toggle-password-eye" src="../img/olho_fechado.png" alt=""> <!-- Declara imagem na interface. -->
                        </button> <!-- Fecha elemento button do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </div> <!-- Fecha elemento div do documento. -->

                <div class="btn-single-group"> <!-- Declara agrupamento de elementos. -->
                    <button type="submit" class="btn btn-primary btn-cadastrar" id="btnCadastrar">Cadastrar</button> <!-- Declara botão de ação. -->
                </div> <!-- Fecha elemento div do documento. -->
            </form> <!-- Fecha elemento form do documento. -->
        </section> <!-- Fecha elemento section do documento. -->
    </main> <!-- Fecha elemento main do documento. -->

    <footer class="recovery-footer"> <!-- Declara rodapé. -->
        Dev<span>IN</span> | Escola Profª Alcina Dantas Feijão | DevIN 2026. Todos os direitos reservados. <!-- Declara trecho em linha. -->
    </footer> <!-- Fecha elemento footer do documento. -->

    <script src="../js/redefinir.js?v=<?= filemtime(__DIR__ . '/../js/redefinir.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->
