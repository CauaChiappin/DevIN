<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/login.php
 * Finalidade: login.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/controllers/AuthController.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/RateLimiter.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/Privacy/AuditService.php'; // Inclui dependência PHP necessária à execução do módulo.

startSecureSession(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

// Se o usuário já estiver logado, redireciona diretamente para o dashboard apropriado
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !empty($_SESSION['logado'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Location: ' . AuthController::redirectByUserType($_SESSION['usuario_tipo'] ?? '')); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$erro = requestString($_GET, 'erro') === 'sessao_expirada' // Atribui um valor à variável PHP $erro.
    ? 'Sua sessão expirou. Entre novamente.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    : ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$emailDigitado = ''; // Atribui um valor à variável PHP $emailDigitado.

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        // Rejeita envio forjado e limita tentativas por endereço de rede e identidade informada.
        requireValidCsrf(false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        $emailDigitado = strtolower(requestString($_POST, 'email')); // Atribui um valor à variável PHP $emailDigitado.
        $senhaDigitada = requestString($_POST, 'senha'); // Atribui um valor à variável PHP $senhaDigitada.

        $ipKey = 'login:ip:' . RateLimiter::clientIp(); // Atribui um valor à variável PHP $ipKey.
        $identityKey = 'login:identity:' . strtolower($emailDigitado); // Atribui um valor à variável PHP $identityKey.
        $ipBlocked = RateLimiter::consume($ipKey, 20, 900); // Atribui um valor à variável PHP $ipBlocked.
        $identityBlocked = RateLimiter::consume($identityKey, 8, 900); // Atribui um valor à variável PHP $identityBlocked.
        if ($ipBlocked > 0 || $identityBlocked > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Muitas tentativas. Aguarde e tente novamente.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // Remove bloqueios após autenticação correta e inicia uma sessão nova para o usuário.
        $auth = AuthController::login($emailDigitado, $senhaDigitada); // Atribui um valor à variável PHP $auth.
        RateLimiter::clear($ipKey); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        RateLimiter::clear($identityKey); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        AuthController::establishSession($auth); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        AuditService::tryRecord('login_success', 'success', (string) $auth['usuario']['tipo'], (int) $auth['usuario']['id']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        if ($auth['usuario']['tipo'] === 'pessoa') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            header('Location: pessoa.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        header('Location: ' . AuthController::redirectByUserType($auth['usuario']['tipo'])); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        AuditService::tryRecord('login_failure', 'failure'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        $erro = $exception->getMessage(); // Atribui um valor à variável PHP $erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->

<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <link rel="preconnect" href="https://fonts.googleapis.com"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <!-- Declara dependência ou relação com arquivo externo. -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/login.css?v=<?= filemtime(__DIR__ . '/../css/login.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <link rel="stylesheet" href="../css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <link rel="stylesheet" href="../css/site-navigation.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <script src="../js/index-language.js"></script> <!-- Declara script ou dependência JavaScript. -->
    <title>DevIN | Login</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->

<body> <!-- Declara corpo visível da página. -->

    <header class="cabecalho-site"> <!-- Declara cabeçalho da seção ou página. -->
        <nav class="navegacao"> <!-- Declara navegação. -->
            <a class="marca" href="index.php#inicio">Dev<span>IN</span></a> <!-- Declara link de navegação. A linha reúne múltiplos elementos. -->
            <button class="site-menu-toggle" type="button" aria-label="Abrir menu" aria-controls="site-menu"
                aria-expanded="false" data-site-menu-toggle>
                <span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. A linha reúne múltiplos elementos. -->
            </button> <!-- Fecha elemento button do documento. -->
            <div class="site-menu" id="site-menu" data-site-menu> <!-- Declara agrupamento de elementos. -->
                <div class="menu"> <!-- Declara agrupamento de elementos. -->
                    <a href="index.php#conheca">Conheça o DevIN</a> <!-- Declara link de navegação. -->
                    <a href="index.php#etapas">Etapas</a> <!-- Declara link de navegação. -->
                    <a href="index.php#contato">Contato</a> <!-- Declara link de navegação. -->
                </div> <!-- Fecha elemento div do documento. -->
                <div class="acoes"> <!-- Declara agrupamento de elementos. -->
                    <a class="botao botao-branco" href="cadastro_pessoa.php">Cadastrar-se</a> <!-- Declara link de navegação. -->
                    <label class="language-picker" for="site-language"> <!-- Declara rótulo associado a um campo. -->
                        <span>Idioma</span> <!-- Declara trecho em linha. -->
                        <select id="site-language" aria-label="Idioma"> <!-- Declara seleção de opções. Inclui atributos de acessibilidade. -->
                            <option value="pt-BR">Português</option> <!-- Declara opção selecionável. -->
                            <option value="en">English</option> <!-- Declara opção selecionável. -->
                            <option value="es">Español</option> <!-- Declara opção selecionável. -->
                        </select> <!-- Fecha elemento select do documento. -->
                    </label> <!-- Fecha elemento label do documento. -->
                </div> <!-- Fecha elemento div do documento. -->
            </div> <!-- Fecha elemento div do documento. -->
        </nav> <!-- Fecha elemento nav do documento. -->
    </header> <!-- Fecha elemento header do documento. -->

    <main class="conteudo-login"> <!-- Declara conteúdo principal da página. -->

        <img class="gif-robo" src="../img/robologin.gif" alt="Robô DevIN"> <!-- Declara imagem na interface. -->

        <div class="area-login"> <!-- Declara agrupamento de elementos. -->
            <h1>Login</h1> <!-- Declara título principal. -->

            <?php if (!empty($erro)): ?>
                <p class="mensagem-erro" role="alert"> <!-- Declara parágrafo. -->
                    <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                </p> <!-- Fecha elemento p do documento. -->
            <?php endif; ?>

            <form action="login.php" method="POST"> <!-- Declara formulário de entrada de dados. -->
                <!-- Token de sessão validado pelo servidor antes da tentativa de login. -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->

                <div class="grupo-campo"> <!-- Declara agrupamento de elementos. -->
                    <label for="email">E-mail:</label> <!-- Declara rótulo associado a um campo. -->
                    <input type="email" id="email" name="email" placeholder="Seu e-mail..." value="<?= htmlspecialchars($emailDigitado, ENT_QUOTES, 'UTF-8') ?>" required autocomplete="email" autocapitalize="off" spellcheck="false"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                </div> <!-- Fecha elemento div do documento. -->

                <div class="grupo-campo campo-senha input-container"> <!-- Declara agrupamento de elementos. -->
                    <label for="senha">Senha:</label> <!-- Declara rótulo associado a um campo. -->
                    <input type="password" id="senha" name="senha" placeholder="Sua senha..." required autocomplete="current-password"> <!-- Declara campo de entrada. -->

                    <button type="button" id="btn-mostrar" aria-label="Mostrar senha"> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                        <img id="img-olho" src="../img/olho_fechado.png" alt="Mostrar Senha"> <!-- Declara imagem na interface. -->
                    </button> <!-- Fecha elemento button do documento. -->
                </div> <!-- Fecha elemento div do documento. -->

                <a href="recuperacao.php" class="link-esqueceu">Esqueceu a Senha?</a> <!-- Declara link de navegação. -->

                <button type="submit" class="botao-entrar">Entrar</button> <!-- Declara botão de ação. -->
            </form> <!-- Fecha elemento form do documento. -->

            <p class="texto-politica"> <!-- Declara parágrafo. -->
                Ao continuar, você reconhece a <a href="politica_privacidade.php">Política de Privacidade</a> do DevIN. <!-- Declara link de navegação. -->
            </p> <!-- Fecha elemento p do documento. -->
        </div> <!-- Fecha elemento div do documento. -->
        <script src="../js/login.js?v=<?= filemtime(__DIR__ . '/../js/login.js') ?>"></script> <!-- Declara script ou dependência JavaScript. -->
        <script src="../js/site-navigation.js"></script> <!-- Declara script ou dependência JavaScript. -->
    </main> <!-- Fecha elemento main do documento. -->

    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/dashboard-i18n.js?v=<?= filemtime(__DIR__ . '/../js/dashboard-i18n.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->

</html> <!-- Fecha elemento html do documento. -->
