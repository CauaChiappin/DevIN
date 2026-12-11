<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/cadastro_empresa.php
 * Finalidade: cadastrar dados de empresas.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


ob_start(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

require_once __DIR__ . '/controllers/AuthController.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/MailerHelper.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/RateLimiter.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/Privacy/AuditService.php'; // Inclui dependência PHP necessária à execução do módulo.

startSecureSession(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

if (isset($_GET['idioma']) && in_array($_GET['idioma'], ['pt-BR', 'en', 'es'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    $_SESSION['idioma_cadastro'] = $_GET['idioma']; // Atribui propriedade, resultado ou associação de chave e valor.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$erro = ''; // Atribui um valor à variável PHP $erro.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| PROCESSAMENTO DO CADASTRO // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    /* Primeiro valida CSRF; depois normaliza nomes e números para que formatação visual
     * como pontos e traços não altere as verificações de CNPJ, CEP e telefone. */
    requireValidCsrf(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    // Normaliza textos e remove pontuação dos números antes de validar e salvar os dados.
    $nome          = trim(requestString($_POST, 'nome')); // Atribui um valor à variável PHP $nome.
    $email         = strtolower(trim(requestString($_POST, 'email'))); // Atribui um valor à variável PHP $email.
    $cnpj          = preg_replace('/[^0-9]/', '', requestString($_POST, 'cnpj')); // Atribui um valor à variável PHP $cnpj.
    $cep           = preg_replace('/[^0-9]/', '', requestString($_POST, 'cep')); // Atribui um valor à variável PHP $cep.
    $telefone      = preg_replace('/[^0-9]/', '', requestString($_POST, 'telefone')); // Atribui um valor à variável PHP $telefone.
    $senha         = requestString($_POST, 'senha'); // Atribui um valor à variável PHP $senha.
    $confirmeSenha = requestString($_POST, 'confirme_senha'); // Atribui um valor à variável PHP $confirmeSenha.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        // Limita cadastros por IP para reduzir automação e abuso do formulário.
        if (RateLimiter::consume('registration:ip:' . RateLimiter::clientIp(), 8, 3600) > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Muitas tentativas de cadastro. Aguarde e tente novamente.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        /*
        |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        | VALIDAÇÕES DOS CAMPOS // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        */

        // A validação no servidor é a regra efetiva; atributos HTML melhoram a experiência, mas podem ser contornados.

        if ($nome === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('Informe o nome da empresa.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('Informe um e-mail válido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (strlen($cnpj) !== 14) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('Informe um CNPJ válido com 14 dígitos.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (strlen($cep) !== 8) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('Informe um CEP válido com 8 dígitos.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (strlen($telefone) < 10 || strlen($telefone) > 11) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('Informe um telefone válido (10 ou 11 dígitos com DDD).'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($senha === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('Informe uma senha.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($senha !== $confirmeSenha) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('As senhas não coincidem.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        /*
        |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        | REGRAS DE SEGURANÇA DA SENHA // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        */

        if (strlen($senha) < 8) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('A senha deve ter no mínimo 8 caracteres.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (!preg_match('/[A-Z]/', $senha)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('A senha deve possuir pelo menos uma letra maiúscula (A-Z).'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (!preg_match('/[^a-zA-Z0-9]/', $senha)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Exception('A senha deve possuir pelo menos um caractere especial (ex: ! @ # $).'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        /*
        |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        | VERIFICAÇÕES NO BANCO DE DADOS // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        */

        $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.

        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // 1. E-mail único entre todos os tipos de conta
            foreach (['pessoa', 'empresa', 'administrador'] as $tabelaEmail) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                // O nome da tabela vem de uma lista fixa; o e-mail segue como parâmetro preparado.
                $stmtEmail = $conn->prepare("SELECT email FROM {$tabelaEmail} WHERE email = ? LIMIT 1"); // Prepara, parametriza ou executa operação SQL por interface do banco.

                if (!$stmtEmail) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Não foi possível validar o e-mail.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $stmtEmail->bind_param('s', $email); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmtEmail->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $emailExiste = $stmtEmail->get_result(); // Executa ou lê resultados de uma consulta ao banco.
                $existe = $emailExiste && $emailExiste->num_rows > 0; // Atribui um valor à variável PHP $existe.
                $stmtEmail->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                if ($existe) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new Exception('Este e-mail já está cadastrado. Use outro e-mail ou faça login.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            // CNPJ único na tabela de empresas, consultado como parâmetro para não misturar dado e SQL.
            $stmtCnpj = $conn->prepare('SELECT id_empresa FROM empresa WHERE cnpj = ? LIMIT 1'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            if ($stmtCnpj) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $stmtCnpj->bind_param('s', $cnpj); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmtCnpj->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $cnpjExiste = $stmtCnpj->get_result(); // Executa ou lê resultados de uma consulta ao banco.
                $existeCnpj = $cnpjExiste && $cnpjExiste->num_rows > 0; // Atribui um valor à variável PHP $existeCnpj.
                $stmtCnpj->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                if ($existeCnpj) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new Exception('Este CNPJ já está cadastrado em nosso sistema.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            /*
            |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            | HASH DA SENHA E INSERÇÃO // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            */

            // Guarda apenas o hash; PASSWORD_DEFAULT permite ao PHP escolher um algoritmo seguro padrão.
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT); // Executa operação criptográfica de senha ou comparação protegida.
            if ($senhaHash === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new RuntimeException('Não foi possível proteger a senha.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $stmtInsert = $conn->prepare('INSERT INTO empresa (nome, cnpj, cep, email, senha_hash, telefone) VALUES (?, ?, ?, ?, ?, ?)'); // Prepara, parametriza ou executa operação SQL por interface do banco.

            if (!$stmtInsert) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new RuntimeException('Erro ao preparar o cadastro da empresa.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            // Os valores são enviados separadamente do SQL para evitar injeção de comandos.
            $stmtInsert->bind_param('ssssss', $nome, $cnpj, $cep, $email, $senhaHash, $telefone); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtInsert->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtInsert->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        /*
        |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        | LOGIN AUTOMÁTICO E REDIRECIONAMENTO // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        */

        // Autentica a conta recém-criada, inicia a sessão e segue para o painel conforme o tipo de usuário.
        $auth = AuthController::login($email, $senha); // Atribui um valor à variável PHP $auth.
        AuthController::establishSession($auth); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        AuditService::tryRecord('registration_success', 'success', 'empresa', (int) $auth['usuario']['id']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        $idiomaEmailCadastro = $_SESSION['idioma_cadastro'] ?? ($auth['usuario']['idioma'] ?? 'pt-BR'); // Atribui um valor à variável PHP $idiomaEmailCadastro.
        if (MailerHelper::enviarConfirmacaoCadastroEmpresa($email, $nome, $idiomaEmailCadastro)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['sucesso_cadastro'] = 'Cadastro confirmado. Enviamos uma confirmação para seu e-mail.'; // Atribui propriedade, resultado ou associação de chave e valor.
        } else { // Define ramo alternativo para condição anterior.
            $_SESSION['erro_email_cadastro'] = 'Seu cadastro foi criado, mas não foi possível enviar o e-mail de confirmação.'; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        unset($_SESSION['idioma_cadastro']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        header('Location: ' . AuthController::redirectByUserType($auth['usuario']['tipo'])); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    } catch (mysqli_sql_exception $e) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('Erro MySQL cadastro empresa: ' . $e->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        if ($e->getCode() === 1062) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $erro = 'Este CNPJ ou e-mail já está cadastrado em nosso sistema.'; // Atribui um valor à variável PHP $erro.
        } else { // Define ramo alternativo para condição anterior.
            $erro = 'Não foi possível cadastrar a empresa. Tente novamente.'; // Atribui um valor à variável PHP $erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } catch (Throwable $e) { // Captura exceção ou erro para tratar a falha de execução.
        $erro = $e->getMessage(); // Atribui um valor à variável PHP $erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->
<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Criar Conta Empresa</title> <!-- Declara elemento de marcação. -->
    <script src="../js/index-language.js"></script> <!-- Declara script ou dependência JavaScript. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="icon" type="image/png" href="../img/favicon.png"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/cadastrostyle.css?v=<?= filemtime(__DIR__ . '/../css/cadastrostyle.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <link rel="stylesheet" href="../css/site-navigation.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->
<body class="cadastro-page"> <!-- Declara corpo visível da página. -->

<div class="main-container"> <!-- Declara agrupamento de elementos. -->
    <section class="left-side"> <!-- Declara seção temática. -->
        <header class="cadastro-header"> <!-- Declara cabeçalho da seção ou página. -->
            <div class="brand-logo"> <!-- Declara agrupamento de elementos. -->
                <a href="index.php">Dev<span>IN</span></a> <!-- Declara link de navegação. A linha reúne múltiplos elementos. -->
            </div> <!-- Fecha elemento div do documento. -->

            <button class="site-menu-toggle" type="button" aria-label="Abrir menu" aria-controls="site-menu" aria-expanded="false" data-site-menu-toggle> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                <span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. A linha reúne múltiplos elementos. -->
            </button> <!-- Fecha elemento button do documento. -->
            <div class="site-menu" id="site-menu" data-site-menu> <!-- Declara agrupamento de elementos. -->
                <label class="language-picker" for="site-language"> <!-- Declara rótulo associado a um campo. -->
                        <span>Idioma</span> <!-- Declara trecho em linha. -->
                        <select id="site-language" aria-label="Idioma"> <!-- Declara seleção de opções. Inclui atributos de acessibilidade. -->
                            <option value="pt-BR">Português</option> <!-- Declara opção selecionável. -->
                            <option value="en">English</option> <!-- Declara opção selecionável. -->
                            <option value="es">Español</option> <!-- Declara opção selecionável. -->
                        </select> <!-- Fecha elemento select do documento. -->
                    </label> <!-- Fecha elemento label do documento. -->
                <a href="login.php" class="header-action">Login</a> <!-- Declara link de navegação. -->
            </div> <!-- Fecha elemento div do documento. -->
        </header> <!-- Fecha elemento header do documento. -->

        <div class="toggle-container"> <!-- Declara agrupamento de elementos. -->
            <a href="cadastro_pessoa.php" class="toggle-btn pessoal">Pessoal</a> <!-- Declara link de navegação. -->
            <span class="toggle-divider">OU</span> <!-- Declara trecho em linha. -->
            <a href="cadastro_empresa.php" class="toggle-btn empresa active">Empresa</a> <!-- Declara link de navegação. -->
        </div> <!-- Fecha elemento div do documento. -->

        <h1 class="page-title">Criar conta</h1> <!-- Declara título principal. -->

        <?php if (!empty($erro)): ?>
            <div class="php-toast error-toast" role="alert"> <!-- Declara agrupamento de elementos. -->
            <!-- Escapa a mensagem antes de inseri-la no HTML para evitar execução de conteúdo enviado. -->
                <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
            </div> <!-- Fecha elemento div do documento. -->
        <?php endif; ?>

        <form action="cadastro_empresa.php" method="POST" class="register-form" id="formCadastro"> <!-- Declara formulário de entrada de dados. -->
            <!-- O token oculto acompanha o POST e é conferido pelo backend antes de processar o cadastro. -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->

            <div class="form-columns"> <!-- Declara agrupamento de elementos. -->
                <div class="form-column"> <!-- Declara agrupamento de elementos. -->
                    <div class="input-group mobile-order-1"> <!-- Declara agrupamento de elementos. -->
                        <label for="nome">Nome da Empresa:*</label> <!-- Declara rótulo associado a um campo. -->
                        <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars(requestString($_POST, 'nome'), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="input-group mobile-order-3"> <!-- Declara agrupamento de elementos. -->
                        <label for="cnpj">CNPJ:*</label> <!-- Declara rótulo associado a um campo. -->
                        <input type="text" id="cnpj" name="cnpj" placeholder="00.000.000/0000-00" required value="<?= htmlspecialchars(requestString($_POST, 'cnpj'), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="input-group mobile-order-5"> <!-- Declara agrupamento de elementos. -->
                        <label for="cep">CEP:*</label> <!-- Declara rótulo associado a um campo. -->
                        <input type="text" id="cep" name="cep" placeholder="00000-000" maxlength="9" required value="<?= htmlspecialchars(requestString($_POST, 'cep'), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="input-group password-wrapper mobile-order-8"> <!-- Declara agrupamento de elementos. -->
                        <label for="confirme_senha">Confirme a sua senha:*</label> <!-- Declara rótulo associado a um campo. -->
                        <div class="input-icon-container"> <!-- Declara agrupamento de elementos. -->
                            <input type="password" id="confirme_senha" name="confirme_senha" required minlength="8" autocomplete="new-password"> <!-- Declara campo de entrada. -->
                            <img src="../img/olho_fechado.png" class="toggle-password-eye" onclick="togglePasswordVisibility('confirme_senha', this)" alt="Mostrar ou ocultar senha"> <!-- Declara imagem na interface. Vincula um evento da interface. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <span id="error-match" class="error-message-text">Senhas não coincidem</span> <!-- Declara trecho em linha. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </div> <!-- Fecha elemento div do documento. -->

                <div class="form-column"> <!-- Declara agrupamento de elementos. -->
                    <div class="input-group mobile-order-2"> <!-- Declara agrupamento de elementos. -->
                        <label for="email">E-mail:*</label> <!-- Declara rótulo associado a um campo. -->
                        <input type="email" id="email" name="email" required autocomplete="email" autocapitalize="off" spellcheck="false" value="<?= htmlspecialchars(strtolower(requestString($_POST, 'email')), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="input-group mobile-order-4"> <!-- Declara agrupamento de elementos. -->
                        <label for="telefone">Telefone:*</label> <!-- Declara rótulo associado a um campo. -->
                        <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" required value="<?= htmlspecialchars(requestString($_POST, 'telefone'), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="input-group password-wrapper mobile-order-6"> <!-- Declara agrupamento de elementos. -->
                        <label for="senha">Senha:*</label> <!-- Declara rótulo associado a um campo. -->
                        <div class="input-icon-container"> <!-- Declara agrupamento de elementos. -->
                            <input type="password" id="senha" name="senha" required minlength="8" autocomplete="new-password"> <!-- Declara campo de entrada. -->
                            <img src="../img/olho_fechado.png" class="toggle-password-eye" onclick="togglePasswordVisibility('senha', this)" alt="Mostrar ou ocultar senha"> <!-- Declara imagem na interface. Vincula um evento da interface. -->
                        </div> <!-- Fecha elemento div do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="password-requirements mobile-order-7"> <!-- Declara agrupamento de elementos. -->
                        <div class="requirement-item req-invalid" id="req-length"> <!-- Declara agrupamento de elementos. -->
                            <span class="req-icon">⚠️</span> No mínimo 8 caracteres <!-- Declara trecho em linha. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <div class="requirement-item req-invalid" id="req-upper"> <!-- Declara agrupamento de elementos. -->
                            <span class="req-icon">⚠️</span> Pelo menos 1 letra maiúscula (A-Z) <!-- Declara trecho em linha. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <div class="requirement-item req-invalid" id="req-special"> <!-- Declara agrupamento de elementos. -->
                            <span class="req-icon">⚠️</span> Pelo menos 1 caractere especial (ex: ! @ # $) <!-- Declara trecho em linha. -->
                        </div> <!-- Fecha elemento div do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </div> <!-- Fecha elemento div do documento. -->
            </div> <!-- Fecha elemento div do documento. -->

            <div class="form-footer-action"> <!-- Declara agrupamento de elementos. -->
                <button type="submit" class="btn-submit">Cadastrar</button> <!-- Declara botão de ação. -->
                <p class="login-redirect">Já tem conta? <a href="login.php">Faça login</a></p> <!-- Declara parágrafo. A linha reúne múltiplos elementos. -->
            </div> <!-- Fecha elemento div do documento. -->
        </form> <!-- Fecha elemento form do documento. -->

  <footer class="page-footer"> <!-- Declara rodapé. -->
    Dev<span>IN</span> | Escola Profª Alcina Dantas Feijão | © DevIN 2026. Todos os direitos reservados<a class="secret-doom" href="../html/jogos/doom.html">.</a> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
</footer>   <!-- Fecha elemento footer do documento. -->
    </section> <!-- Fecha elemento section do documento. -->

    <section class="right-side"> <!-- Declara seção temática. -->
        <div class="mascot-container"> <!-- Declara agrupamento de elementos. -->
            <img src="../img/robocadastro.webp" alt="Robô DevIN" class="mascot-img"> <!-- Declara imagem na interface. -->
        </div> <!-- Fecha elemento div do documento. -->
    </section> <!-- Fecha elemento section do documento. -->
</div> <!-- Fecha elemento div do documento. -->

<script src="../js/cadastro.js?v=<?= filemtime(__DIR__ . '/../js/cadastro.js') ?>"></script> <!-- Declara script ou dependência JavaScript. -->
<script src="../js/site-navigation.js"></script> <!-- Declara script ou dependência JavaScript. -->
<script src="../js/dashboard-i18n.js?v=<?= filemtime(__DIR__ . '/../js/dashboard-i18n.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
<script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->
