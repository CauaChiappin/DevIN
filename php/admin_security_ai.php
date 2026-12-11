<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/admin_security_ai.php
 * Finalidade: admin security ai.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/Security/AdminStepUp.php'; // Inclui dependência PHP necessária à execução do módulo.
header('Cache-Control: no-store, private'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Referrer-Policy: no-referrer'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('X-Content-Type-Options: nosniff'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('X-Frame-Options: DENY'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'"); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.

requireWebAuth('adm'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
if (!AdminStepUp::enabled()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Location: adm.php', true, 303); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
if (APP_ENV !== 'development' && (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    http_response_code(503); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Verificação indisponível em conexão não segura.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$error = ''; // Atribui um valor à variável PHP $error.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    if (AdminStepUp::allowed('ai')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        header('Location: adm.php', true, 303); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!verifyCsrfToken(is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Solicitação inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 70000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Solicitação muito grande.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $token = $_POST['token'] ?? null; // Atribui um valor à variável PHP $token.
        if (!is_string($token)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Token inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $step = AdminStepUp::nextAiToken(); // Atribui um valor à variável PHP $step.
        $valid = $step === 1 // Atribui um valor à variável PHP $valid.
            ? AdminStepUp::verifyAiFirst($token) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : AdminStepUp::verifyAiSecond($token); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        unset($token); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (!$valid) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $error = 'Token inválido.'; // Atribui um valor à variável PHP $error.
        } elseif (AdminStepUp::allowed('ai')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            header('Location: adm.php', true, 303); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $step = AdminStepUp::nextAiToken(); // Atribui um valor à variável PHP $step.
} catch (DomainException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    http_response_code(403); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    $error = 'Acesso não autorizado ou solicitação inválida.'; // Atribui um valor à variável PHP $error.
    $step = 1; // Atribui um valor à variável PHP $step.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JARVIS AI unlock: ' . get_class($exception)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    http_response_code(503); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    $error = 'Verificação temporariamente indisponível.'; // Atribui um valor à variável PHP $error.
    $step = 1; // Atribui um valor à variável PHP $step.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
?>
<!doctype html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->
<head> <!-- Declara metadados e dependências do documento. -->
<meta charset="utf-8"> <!-- Declara metadado de navegação. -->
<meta name="viewport" content="width=device-width,initial-scale=1"> <!-- Declara metadado de navegação. -->
<meta name="referrer" content="no-referrer"> <!-- Declara metadado de navegação. -->
<title>DevIN — Verificação do JARVIS</title> <!-- Declara elemento de marcação. -->
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100dvh;display:grid;place-items:center;padding:18px;font-family:Arial,Helvetica,sans-serif;background:#f2f7fc;color:#143450} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
main{width:min(100%,430px);background:#fff;border:1px solid #d6e4ef;border-radius:17px;padding:26px;box-shadow:0 16px 44px #123b5720} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
h1{font-size:23px;margin:0 0 10px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
p{line-height:1.5} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
label{display:block;font-weight:700;margin:20px 0 8px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
input{width:100%;font-size:17px;min-height:50px;border:1px solid #a9c5de;border-radius:9px;padding:10px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
button{width:100%;margin-top:17px;min-height:48px;border:0;border-radius:9px;background:#0868b6;color:#fff;font-weight:700;cursor:pointer} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
a{display:inline-block;margin-top:18px;color:#075c98} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
.error{color:#a32121} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
</style>
</head> <!-- Fecha elemento head do documento. -->
<body><main> <!-- Declara corpo visível da página. A linha reúne múltiplos elementos. -->
<h1>Desbloquear JARVIS</h1> <!-- Declara título principal. -->
<p>A confirmação de identidade exige dois passos. Nenhum token será enviado ao modelo de IA.</p> <!-- Declara parágrafo. -->
<?php if ($error !== ''): ?>
<p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
<?php endif; ?>
<?php if (http_response_code() !== 503): ?>
<form method="post" autocomplete="off" action="admin_security_ai.php"> <!-- Declara formulário de entrada de dados. -->
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
<label for="token">Informe o Token <?= $step === 2 ? '2' : '1' ?></label> <!-- Declara rótulo associado a um campo. Contém dado dinâmico processado pelo PHP. -->
<input id="token" name="token" type="password" autofocus required autocomplete="off"> <!-- Declara campo de entrada. -->
<button type="submit">Continuar</button> <!-- Declara botão de ação. -->
</form> <!-- Fecha elemento form do documento. -->
<?php endif; ?>
<a href="JarvisT.php">Cadastrar ou alterar Token 2</a> <!-- Declara link de navegação. -->
<a href="adm.php">Voltar ao painel</a> <!-- Declara link de navegação. -->
</main></body> <!-- Fecha elemento main do documento. -->
</html> <!-- Fecha elemento html do documento. -->
