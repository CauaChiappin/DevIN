<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/cadastrar_curriculo.php
 * Finalidade: cadastrar curriculo.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| VERIFICA LOGIN E TIPO DE CONTA // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

/* A identidade não vem do formulário: requireWebAuth lê a sessão validada e também
 * confere o perfil, evitando que outra categoria abra a área de currículo. */
$usuario = requireWebAuth('pessoa'); // Atribui um valor à variável PHP $usuario.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| IDENTIFICA A PESSOA // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

$idPessoa    = (int) $usuario['id']; // Atribui um valor à variável PHP $idPessoa.
$nomePessoa  = $_SESSION['nome_pessoa']  ?? $usuario['nome']  ?? 'Candidato'; // Atribui um valor à variável PHP $nomePessoa.
$emailPessoa = $_SESSION['email_pessoa'] ?? $usuario['email'] ?? ''; // Atribui um valor à variável PHP $emailPessoa.
$gerarComIa = requestString($_GET, 'ia') === '1'; // Atribui um valor à variável PHP $gerarComIa.

$mensagemSucesso = (string) ($_SESSION['sucesso_curriculo'] ?? ''); // Atribui um valor à variável PHP $mensagemSucesso.
$mensagemErro = (string) ($_SESSION['erro_curriculo'] ?? ''); // Atribui um valor à variável PHP $mensagemErro.
$mensagemCadastro = (string) ($_SESSION['sucesso_cadastro'] ?? ''); // Atribui um valor à variável PHP $mensagemCadastro.
$mensagemEmailCadastro = (string) ($_SESSION['erro_email_cadastro'] ?? ''); // Atribui um valor à variável PHP $mensagemEmailCadastro.
$mensagemSenhaAlterada = (string) ($_SESSION['sucesso_login'] ?? ''); // Atribui um valor à variável PHP $mensagemSenhaAlterada.
$mensagemEmailSenha = (string) ($_SESSION['erro_email_senha'] ?? ''); // Atribui um valor à variável PHP $mensagemEmailSenha.
$avisoSenha = implode(' ', array_filter([$mensagemSenhaAlterada, $mensagemEmailSenha])); // Atribui um valor à variável PHP $avisoSenha.
// Estas mensagens são flash: a página as mostra uma vez e remove-as antes do próximo carregamento.
unset($_SESSION['sucesso_curriculo'], $_SESSION['erro_curriculo'], $_SESSION['sucesso_cadastro'], $_SESSION['erro_email_cadastro'], $_SESSION['sucesso_login'], $_SESSION['erro_email_senha']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

// Se o currículo acabou de ser salvo com sucesso, agenda o redirecionamento para pessoa.php em 2 segundos
if ($mensagemSucesso !== '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Refresh: 2; url=pessoa.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| BUSCA DADOS ATUAIS DO CURRÍCULO (GET) // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

$dadosCurriculo = []; // Atribui um valor à variável PHP $dadosCurriculo.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        /* A consulta usa o ID vindo da sessão, então a página só carrega o currículo do usuário atual.
         * O placeholder e bind_param separam o valor do SQL e evitam concatenar entrada na consulta. */
        $stmtFetch = $conn->prepare("
            SELECT nome_social, grau_de_escolaridade, cursos, experiencia, idiomas
            FROM curriculo
            WHERE id_pessoa = ?
            LIMIT 1
        "); // Declara ou continua um valor literal usado pela instrução em andamento.
        if ($stmtFetch) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $stmtFetch->bind_param('i', $idPessoa); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtFetch->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $dadosCurriculo = $stmtFetch->get_result()->fetch_assoc() ?? []; // Executa ou lê resultados de uma consulta ao banco.
            $stmtFetch->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (Throwable $e) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Erro ao buscar currículo: ' . $e->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$cNomeSocial       = $dadosCurriculo['nome_social']          ?? ''; // Atribui um valor à variável PHP $cNomeSocial.
$cGrauEscolaridade = $dadosCurriculo['grau_de_escolaridade'] ?? ''; // Atribui um valor à variável PHP $cGrauEscolaridade.
$cCursos           = $dadosCurriculo['cursos']               ?? ''; // Atribui um valor à variável PHP $cCursos.
$cExperiencia      = $dadosCurriculo['experiencia']          ?? ''; // Atribui um valor à variável PHP $cExperiencia.
$cIdiomas          = $dadosCurriculo['idiomas']              ?? ''; // Atribui um valor à variável PHP $cIdiomas.

// Valores ausentes viram strings vazias para que o formulário funcione tanto no primeiro acesso quanto na edição.

?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->

<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Preencher Currículo</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/cadastrostyle.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/site-navigation.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/curriculo.css?v=<?= filemtime(__DIR__ . '/../css/curriculo.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->

<body class="curriculo-page"> <!-- Declara corpo visível da página. -->

<div class="main-container"> <!-- Declara agrupamento de elementos. -->

    <div class="left-side"> <!-- Declara agrupamento de elementos. -->

        <header class="cadastro-header"> <!-- Declara cabeçalho da seção ou página. -->
            <div class="brand-logo"> <!-- Declara agrupamento de elementos. -->
                <a href="index.php"> <!-- Declara link de navegação. -->
                    Dev<span>IN</span> <!-- Declara trecho em linha. -->
                </a> <!-- Fecha elemento a do documento. -->
            </div> <!-- Fecha elemento div do documento. -->

            <button class="site-menu-toggle" type="button" aria-label="Abrir menu" aria-controls="site-menu" aria-expanded="false" data-site-menu-toggle> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                <span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. A linha reúne múltiplos elementos. -->
            </button> <!-- Fecha elemento button do documento. -->
            <div class="site-menu" id="site-menu" data-site-menu> <!-- Declara agrupamento de elementos. -->
                <a href="logout.php" class="header-action">Sair</a> <!-- Declara link de navegação. -->
            </div> <!-- Fecha elemento div do documento. -->
        </header> <!-- Fecha elemento header do documento. -->

        <?php if ($mensagemSucesso): ?>
            <div class="php-toast success-toast" role="status"> <!-- Declara agrupamento de elementos. -->
                <?= htmlspecialchars($mensagemSucesso, ENT_QUOTES, 'UTF-8') ?>
            </div> <!-- Fecha elemento div do documento. -->
            <script>
                setTimeout(function () { // Define função anônima usada como operação ou callback.
                    window.location.href = 'pessoa.php'; // Interage com a página, elementos visíveis ou eventos do navegador.
                }, 2000); // Continua expressão ou bloco pertencente a função anônima.
            </script>
        <?php endif; ?>

        <?php if ($mensagemErro): ?>
            <div class="php-toast error-toast" role="alert"> <!-- Declara agrupamento de elementos. -->
                <?= htmlspecialchars($mensagemErro, ENT_QUOTES, 'UTF-8') ?>
            </div> <!-- Fecha elemento div do documento. -->
        <?php endif; ?>

        <?php if ($mensagemCadastro): ?>
            <div class="php-toast success-toast" role="status"> <!-- Declara agrupamento de elementos. -->
                <?= htmlspecialchars($mensagemCadastro, ENT_QUOTES, 'UTF-8') ?>
            </div> <!-- Fecha elemento div do documento. -->
        <?php endif; ?>

        <?php if ($mensagemEmailCadastro): ?>
            <div class="php-toast error-toast" role="alert"> <!-- Declara agrupamento de elementos. -->
                <?= htmlspecialchars($mensagemEmailCadastro, ENT_QUOTES, 'UTF-8') ?>
            </div> <!-- Fecha elemento div do documento. -->
        <?php endif; ?>

        <?php if ($avisoSenha !== ''): ?>
            <div class="php-toast <?= $mensagemEmailSenha !== '' ? 'error-toast' : 'success-toast' ?>" role="<?= $mensagemEmailSenha !== '' ? 'alert' : 'status' ?>"> <!-- Declara agrupamento de elementos. Contém dado dinâmico processado pelo PHP. -->
                <?= htmlspecialchars($avisoSenha, ENT_QUOTES, 'UTF-8') ?>
            </div> <!-- Fecha elemento div do documento. -->
        <?php endif; ?>

        <form method="POST" action="processar.php" class="register-form"> <!-- Declara formulário de entrada de dados. -->
            <!-- `acao` seleciona o fluxo de gravação em processar.php; o token CSRF abaixo permite ao servidor
                 confirmar que o envio veio de um formulário associado à sessão deste navegador. --> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
            <input type="hidden" name="acao" value="cadastrar_curriculo"> <!-- Declara campo de entrada. -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->

            <h2 class="title-curriculo">Preenchimento de Currículo</h2> <!-- Declara subtítulo de segundo nível. -->

            <?php if ($gerarComIa): ?>
                <div class="resume-ai-consent"> <!-- Declara agrupamento de elementos. -->
                    <p>Ao continuar, seus dados serão enviados ao Google Gemini para preparar o texto do currículo. Revise todo o resultado antes de usá-lo.</p> <!-- Declara parágrafo. -->
                    <label><input type="checkbox" name="consentimento_ia" value="yes" required> Autorizo o envio dos dados para a geração com IA.</label> <!-- Declara rótulo associado a um campo. A linha reúne múltiplos elementos. -->
                    <input type="hidden" name="gerar_com_ia" value="1"> <!-- Declara campo de entrada. -->
                </div> <!-- Fecha elemento div do documento. -->
            <?php endif; ?>

            <div class="form-columns"> <!-- Declara agrupamento de elementos. -->

                <div class="form-column"> <!-- Declara agrupamento de elementos. -->

                    <div class="input-group"> <!-- Declara agrupamento de elementos. -->
                        <label for="nome_social">Nome Social / Como prefere ser chamado(a):</label> <!-- Declara rótulo associado a um campo. -->
                        <input type="text" id="nome_social" name="nome_social" placeholder="Ex: Alex Silva" value="<?= htmlspecialchars($cNomeSocial, ENT_QUOTES, 'UTF-8') ?>" required> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="input-group"> <!-- Declara agrupamento de elementos. -->
                        <label for="grau_de_escolaridade">Grau de Escolaridade:</label> <!-- Declara rótulo associado a um campo. -->
                        <select id="grau_de_escolaridade" name="grau_de_escolaridade" required> <!-- Declara seleção de opções. -->
                            <option value="">Selecione...</option> <!-- Declara opção selecionável. -->
                            <option value="Ensino Médio Incompleto" <?= $cGrauEscolaridade === 'Ensino Médio Incompleto' ? 'selected' : '' ?>>Ensino Médio Incompleto</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                            <option value="Ensino Médio Completo" <?= $cGrauEscolaridade === 'Ensino Médio Completo' ? 'selected' : '' ?>>Ensino Médio Completo</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                            <option value="Ensino Superior Incompleto" <?= $cGrauEscolaridade === 'Ensino Superior Incompleto' ? 'selected' : '' ?>>Ensino Superior Incompleto</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                            <option value="Ensino Superior Completo" <?= $cGrauEscolaridade === 'Ensino Superior Completo' ? 'selected' : '' ?>>Ensino Superior Completo</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                            <option value="Pós-graduação / Especialização" <?= $cGrauEscolaridade === 'Pós-graduação / Especialização' ? 'selected' : '' ?>>Pós-graduação / Especialização</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                        </select> <!-- Fecha elemento select do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="input-group"> <!-- Declara agrupamento de elementos. -->
                        <label for="idiomas">Idiomas:</label> <!-- Declara rótulo associado a um campo. -->
                        <input type="text" id="idiomas" name="idiomas" placeholder="Ex: Português Nativo, Inglês Intermediário" value="<?= htmlspecialchars($cIdiomas, ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                </div> <!-- Fecha elemento div do documento. -->

                <div class="form-column"> <!-- Declara agrupamento de elementos. -->

                    <div class="input-group"> <!-- Declara agrupamento de elementos. -->
                        <label for="cursos">Cursos e Certificações:</label> <!-- Declara rótulo associado a um campo. -->
                        <textarea id="cursos" name="cursos" placeholder="Ex: Curso de PHP Avançado, HTML5/CSS3, MySQL"><?= htmlspecialchars($cCursos, ENT_QUOTES, 'UTF-8') ?></textarea> <!-- Declara campo de texto multilinha. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                    <div class="input-group"> <!-- Declara agrupamento de elementos. -->
                        <label for="experiencia">Experiência Profissional:</label> <!-- Declara rótulo associado a um campo. -->
                        <textarea id="experiencia" name="experiencia" placeholder="Ex: Desenvolvedor Web na Empresa X (2022 - Atual)"><?= htmlspecialchars($cExperiencia, ENT_QUOTES, 'UTF-8') ?></textarea> <!-- Declara campo de texto multilinha. Contém dado dinâmico processado pelo PHP. -->
                    </div> <!-- Fecha elemento div do documento. -->

                </div> <!-- Fecha elemento div do documento. -->

            </div> <!-- Fecha elemento div do documento. -->

            <div class="form-footer-action"> <!-- Declara agrupamento de elementos. -->
                <button type="submit" class="btn-submit"><?= $gerarComIa ? 'Salvar e criar currículo com IA' : 'Finalizar e Salvar Currículo' ?></button> <!-- Declara botão de ação. Contém dado dinâmico processado pelo PHP. -->
                <div class="login-redirect"> <!-- Declara agrupamento de elementos. -->
                    Deseja sair do sistema? <a href="logout.php">Clique aqui</a> <!-- Declara link de navegação. -->
                </div> <!-- Fecha elemento div do documento. -->
            </div> <!-- Fecha elemento div do documento. -->

        </form> <!-- Fecha elemento form do documento. -->

        <div class="page-footer"> <!-- Declara agrupamento de elementos. -->
            © <?= date('Y') ?> <span>DevIN</span>. Todos os direitos reservados. <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
        </div> <!-- Fecha elemento div do documento. -->

    </div> <!-- Fecha elemento div do documento. -->

    <div class="right-side"> <!-- Declara agrupamento de elementos. -->
        <a href="logout.php" class="btn-top-login">Sair</a> <!-- Declara link de navegação. -->
        <div class="mascot-container"> <!-- Declara agrupamento de elementos. -->
            <img src="../img/robocadastro.webp" alt="Mascote DevIN" class="mascot-img"> <!-- Declara imagem na interface. -->
        </div> <!-- Fecha elemento div do documento. -->
    </div> <!-- Fecha elemento div do documento. -->

</div> <!-- Fecha elemento div do documento. -->

<script src="../js/site-navigation.js"></script> <!-- Declara script ou dependência JavaScript. -->
<script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->