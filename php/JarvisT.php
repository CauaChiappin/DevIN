<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/JarvisT.php
 * Finalidade: jarvis t.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/Security/AdminToken2Enrollment.php'; // Inclui dependência PHP necessária à execução do módulo.

header('Cache-Control: no-store, private'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Referrer-Policy: no-referrer'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('X-Content-Type-Options: nosniff'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('X-Frame-Options: DENY'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'"); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.

// Primeiro exige login e perfil ADM: sem sessão válida, o middleware
// redireciona para login; pessoa/empresa não têm acesso ao formulário.
requireWebAuth('adm'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

// Segundo confirma no banco que este ID da sessão pertence a um ADM existente.
// Verificação obrigatória tanto no GET quanto no POST; falha de banco bloqueia.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    AdminToken2Enrollment::requireVerifiedAdminAccount(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} catch (DomainException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    http_response_code(403); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Acesso restrito a administradores autorizados.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JarvisT admin verification unavailable: ' . get_class($exception)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    http_response_code(503); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Não foi possível confirmar a autorização.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// A configuração trata segredos; nunca permitir POST em HTTP em produção.
// Verifique HTTPS/proxy na hospedagem antes de habilitar esta página.
if (APP_ENV !== 'development' // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    && (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off')) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    http_response_code(503); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Configuração indisponível.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $configured = AdminToken2Enrollment::configured(); // Atribui um valor à variável PHP $configured.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JarvisT unavailable: ' . get_class($exception)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    http_response_code(503); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Configuração indisponível.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$feedback = ''; // Atribui um valor à variável PHP $feedback.
$success = false; // Atribui um valor à variável PHP $success.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (!verifyCsrfToken(is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        http_response_code(403); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        $feedback = 'Solicitação inválida.'; // Atribui um valor à variável PHP $feedback.
    } elseif ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 205000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        http_response_code(413); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        $feedback = 'Solicitação inválida.'; // Atribui um valor à variável PHP $feedback.
    } else { // Define ramo alternativo para condição anterior.
        $names = ['token1','current_token2','new_token2','confirm_token2']; // Atribui um valor à variável PHP $names.
        $values = []; // Atribui um valor à variável PHP $values.
        foreach ($names as $key) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $value = $_POST[$key] ?? ''; // Atribui um valor à variável PHP $value.
            if (!is_string($value)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                http_response_code(400); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                $feedback = 'Solicitação inválida.'; // Atribui um valor à variável PHP $feedback.
                break; // Controla a continuação ou saída de laço/seleção.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $values[$key] = $value; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($feedback === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                $success = AdminToken2Enrollment::save( // Atribui um valor à variável PHP $success.
                    $values['token1'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    $configured ? $values['current_token2'] : null, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    $values['new_token2'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    $values['confirm_token2'] // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $feedback = $success ? 'Token 2 salvo.' : 'Não foi possível concluir a verificação.'; // Atribui um valor à variável PHP $feedback.
                if (!$success) http_response_code(400); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            } catch (InvalidArgumentException $exception) { // Captura exceção ou erro para tratar a falha de execução.
                http_response_code(400); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                $feedback = 'Confira o Token 2 e a confirmação. Use pelo menos 12 caracteres.'; // Atribui um valor à variável PHP $feedback.
            } catch (RuntimeException $exception) { // Captura exceção ou erro para tratar a falha de execução.
                http_response_code(429); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                $feedback = 'Verificação temporariamente indisponível.'; // Atribui um valor à variável PHP $feedback.
            } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
                error_log('JarvisT error: ' . get_class($exception)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                http_response_code(503); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                $feedback = 'Não foi possível concluir a verificação.'; // Atribui um valor à variável PHP $feedback.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            unset($values); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            if ($success) $configured = true; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
?>
<!doctype html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->
<head> <!-- Declara metadados e dependências do documento. -->
<meta charset="utf-8"> <!-- Declara metadado de navegação. -->
<meta name="viewport" content="width=device-width,initial-scale=1"> <!-- Declara metadado de navegação. -->
<meta name="referrer" content="no-referrer"> <!-- Declara metadado de navegação. -->
<title>DevIN — JarvisT</title> <!-- Declara elemento de marcação. -->
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100dvh;display:grid;place-items:center;background:#f3f7fc;padding:18px;color:#183953;font-family:Arial,Helvetica,sans-serif} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
main{width:min(100%,440px);border:1px solid #d4e4f1;border-radius:18px;background:#fff;box-shadow:0 14px 40px #0c396421;padding:25px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
.logo{font-weight:800;color:#1267b7;font-size:24px;margin:0 0 18px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
h1{font-size:23px;margin:0 0 10px}p{line-height:1.5} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
label{display:block;font-weight:700;font-size:14px;margin:13px 0 6px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
input{width:100%;min-height:46px;border:1px solid #bcd1e5;border-radius:10px;background:#fff;color:#17374e;font-size:16px;padding:11px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
input:focus-visible,button:focus-visible,a:focus-visible{outline:2px solid #589fe5;outline-offset:2px} /* Define propriedade visual ou de layout por meio da propriedade CSS input. */
button{width:100%;min-height:46px;border:0;border-radius:10px;color:white;background:#0965ad;font-size:15px;font-weight:700;cursor:pointer;margin-top:19px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
.feedback{padding:11px;border-radius:9px;background:#eff5fa;color:#274967;font-size:14px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
.status{font-size:13px;color:#59728a;margin:0 0 14px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
a{display:inline-block;margin-top:18px;color:#195f9a} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
small{color:#59728a;display:block;margin-top:9px;font-size:12px} /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
</style>
</head> <!-- Fecha elemento head do documento. -->
<body><main> <!-- Declara corpo visível da página. A linha reúne múltiplos elementos. -->
<p class="logo">DevIN</p> <!-- Declara parágrafo. -->
<h1>JarvisT</h1> <!-- Declara título principal. -->
<p class="status"><?= $configured ? 'Token 2 cadastrado.' : 'Token 2 não cadastrado.' ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
<?php if ($feedback !== ''): ?>
<p class="feedback" role="status"><?= htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8') ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
<?php endif; ?>
<?php if (!$success): ?>
<form method="post" action="JarvisT.php" autocomplete="off"> <!-- Declara formulário de entrada de dados. -->
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
<label for="t1">Informe o Token 1</label> <!-- Declara rótulo associado a um campo. -->
<input type="password" id="t1" name="token1" autocomplete="off" required> <!-- Declara campo de entrada. -->
<?php if ($configured): ?>
<label for="current">Informe o Token 2</label> <!-- Declara rótulo associado a um campo. -->
<input type="password" id="current" name="current_token2" autocomplete="off" required> <!-- Declara campo de entrada. -->
<?php endif; ?>
<label for="new">Defina o Token 2</label> <!-- Declara rótulo associado a um campo. -->
<input type="password" id="new" name="new_token2" autocomplete="new-password" minlength="12" required> <!-- Declara campo de entrada. -->
<label for="confirm">Confirme o Token 2</label> <!-- Declara rótulo associado a um campo. -->
<input type="password" id="confirm" name="confirm_token2" autocomplete="new-password" minlength="12" required> <!-- Declara campo de entrada. -->
<small>Mínimo de 12 caracteres. Sem prazo de validade.</small> <!-- Declara elemento de marcação. -->
<button type="submit"><?= $configured ? 'Alterar Token 2' : 'Cadastrar Token 2' ?></button> <!-- Declara botão de ação. Contém dado dinâmico processado pelo PHP. -->
</form> <!-- Fecha elemento form do documento. -->
<?php endif; ?>
<a href="adm.php">Voltar ao painel</a> <!-- Declara link de navegação. -->
</main></body></html> <!-- Fecha elemento main do documento. -->
