<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/codigo-senha.php
 * Finalidade: codigo senha.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
startSecureSession(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

/* O e-mail guardado na sessão representa a conta escolhida na etapa anterior; sem ele,
 * não existe destinatário associado ao código e a pessoa deve reiniciar a recuperação. */
if (empty($_SESSION['recuperacao_email'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Location: recuperacao.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$erro =$_SESSION['erro_codigo'] ?? ''; // Atribui um valor à variável PHP $erro.
$sucesso =$_SESSION['sucesso_codigo'] ?? ''; // Atribui um valor à variável PHP $sucesso.
// Consome as mensagens flash para que elas apareçam apenas nesta resposta.
unset($_SESSION['erro_codigo'],$_SESSION['sucesso_codigo']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

$ultimoEnvio =$_SESSION['ultimo_envio_codigo'] ?? 0; // Atribui um valor à variável PHP $ultimoEnvio.
$tempoPassado = time() -$ultimoEnvio; // Atribui um valor à variável PHP $tempoPassado.
$cooldownRestante = max(0, 60 -$tempoPassado); // Atribui um valor à variável PHP $cooldownRestante.
?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->
<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Inserir Código</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/recuperacao.css"> <!-- Declara dependência ou relação com arquivo externo. -->
</head> <!-- Fecha elemento head do documento. -->
<body> <!-- Declara corpo visível da página. -->
    <main class="recovery-wrapper"> <!-- Declara conteúdo principal da página. -->
        <section class="card-box" aria-labelledby="code-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <a class="brand-link" href="index.php">Dev<span>IN</span></a> <!-- Declara link de navegação. A linha reúne múltiplos elementos. -->
            <h1 id="code-title">Recuperação de senha</h1> <!-- Declara título principal. -->
            <p class="subtitle">insira o código:</p> <!-- Declara parágrafo. -->

            <?php if ($erro): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div> <!-- Declara agrupamento de elementos. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>
            <?php if ($sucesso): ?>
                <div class="alert alert-success"><?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?></div> <!-- Declara agrupamento de elementos. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>

            <form action="processar.php" method="POST" id="formCodigo"> <!-- Declara formulário de entrada de dados. -->
                <!-- A ação informa ao backend qual etapa do fluxo deve processar; CSRF valida a origem da solicitação. -->
                <input type="hidden" name="acao" value="validar_codigo"> <!-- Declara campo de entrada. -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                <input type="hidden" name="codigo" id="codigo-final"> <!-- Declara campo de entrada. -->

           <div class="code-container"> <!-- Declara agrupamento de elementos. -->
    <input type="text" id="code-1" name="digit_1" class="code-input" maxlength="1" pattern="[a-zA-Z0-9]" required autocomplete="off"> <!-- Declara campo de entrada. -->
    <input type="text" id="code-2" name="digit_2" class="code-input" maxlength="1" pattern="[a-zA-Z0-9]" required autocomplete="off"> <!-- Declara campo de entrada. -->
    <input type="text" id="code-3" name="digit_3" class="code-input" maxlength="1" pattern="[a-zA-Z0-9]" required autocomplete="off"> <!-- Declara campo de entrada. -->
    <span class="code-separator">-</span> <!-- Declara trecho em linha. -->
    <input type="text" id="code-4" name="digit_4" class="code-input" maxlength="1" pattern="[a-zA-Z0-9]" required autocomplete="off"> <!-- Declara campo de entrada. -->
    <input type="text" id="code-5" name="digit_5" class="code-input" maxlength="1" pattern="[a-zA-Z0-9]" required autocomplete="off"> <!-- Declara campo de entrada. -->
    <input type="text" id="code-6" name="digit_6" class="code-input" maxlength="1" pattern="[a-zA-Z0-9]" required autocomplete="off"> <!-- Declara campo de entrada. -->
</div> <!-- Fecha elemento div do documento. -->
                <div class="resend-block"> <!-- Declara agrupamento de elementos. -->
                    <span>Não recebeu o código? </span> <!-- Declara trecho em linha. -->
                    <button type="button" id="btnReenviar" class="link-resend" <?= $cooldownRestante > 0 ? 'disabled' : '' ?>> <!-- Declara botão de ação. Contém dado dinâmico processado pelo PHP. -->
                        reenviar código <?= $cooldownRestante > 0 ? "({$cooldownRestante}s)" : '' ?> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
                    </button> <!-- Fecha elemento button do documento. -->
                </div> <!-- Fecha elemento div do documento. -->

                <div class="btn-group"> <!-- Declara agrupamento de elementos. -->
                    <a href="recuperacao.php" class="btn btn-secondary">Voltar</a> <!-- Declara link de navegação. -->
                    <button type="submit" class="btn btn-primary" id="btnEntrar">entrar</button> <!-- Declara botão de ação. -->
                </div> <!-- Fecha elemento div do documento. -->
            </form> <!-- Fecha elemento form do documento. -->

            <form action="processar.php" method="POST" id="formReenviar"> <!-- Declara formulário de entrada de dados. -->
                <input type="hidden" name="acao" value="reenviar_codigo"> <!-- Declara campo de entrada. -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
            </form> <!-- Fecha elemento form do documento. -->
        </section> <!-- Fecha elemento section do documento. -->
    </main> <!-- Fecha elemento main do documento. -->

    <footer class="recovery-footer"> <!-- Declara rodapé. -->
        Dev<span>IN</span> | Escola Profª Alcina Dantas Feijão | DevIN 2026. Todos os direitos reservados. <!-- Declara trecho em linha. -->
    </footer> <!-- Fecha elemento footer do documento. -->

    <script>
        document.addEventListener('DOMContentLoaded', () => { // Registra callback para responder a uma interação ou evento do navegador.
            const inputs = document.querySelectorAll('.code-input'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const hiddenInput = document.getElementById('codigo-final'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const btnReenviar = document.getElementById('btnReenviar'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const formReenviar = document.getElementById('formReenviar'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const formCodigo = document.getElementById('formCodigo'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const btnEntrar = document.getElementById('btnEntrar'); // Interage com a página, elementos visíveis ou eventos do navegador.
            let cooldown = <?= $cooldownRestante ?>; // Declara variável JavaScript cooldown para reutilizar valor ou resultado.

            function updateHiddenInput() { // Declara função/método updateHiddenInput, com seus parâmetros e comportamento.
                // Junta os campos visuais em um único valor que o backend recebe como código completo.
                let fullCode = ''; // Declara variável JavaScript fullCode para reutilizar valor ou resultado.
                inputs.forEach(input => fullCode += input.value.toUpperCase()); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                hiddenInput.value = fullCode; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            inputs.forEach((input, index) => { // Continua expressão ou bloco pertencente a função updateHiddenInput.
                input.addEventListener('input', (e) => { // Registra callback para responder a uma interação ou evento do navegador.
                    // Mantém cada campo em maiúsculas e remove caracteres fora do formato do código.
                    e.target.value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, ''); // Atribui propriedade, resultado ou associação de chave e valor.
                    if (e.target.value.length === 1 && index < inputs.length - 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        inputs[index + 1].focus(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    updateHiddenInput(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                input.addEventListener('keydown', (e) => { // Registra callback para responder a uma interação ou evento do navegador.
                    if (e.key === 'Backspace' && !e.target.value && index > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        inputs[index - 1].focus(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                input.addEventListener('paste', (e) => { // Registra callback para responder a uma interação ou evento do navegador.
                    // Distribui um código copiado entre os seis campos, sem deixar o navegador colar em um só.
                    e.preventDefault(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                    const pasteData = (e.clipboardData || window.clipboardData).getData('text').trim().toUpperCase().replace(/[^A-Z0-9]/g, ''); // Interage com a página, elementos visíveis ou eventos do navegador.
                    if (pasteData.length === 6) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        pasteData.split('').forEach((char, i) => { // Continua expressão ou bloco pertencente a função updateHiddenInput.
                            if (inputs[i]) inputs[i].value = char; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                        inputs[inputs.length - 1].focus(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                        updateHiddenInput(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if (cooldown > 0 && btnReenviar) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Atualiza a contagem visual até o instante em que o reenvio volta a ficar disponível.
                const interval = setInterval(() => { // Declara variável JavaScript interval para reutilizar valor ou resultado.
                    cooldown--; // Continua expressão ou bloco pertencente a função updateHiddenInput.
                    if (cooldown <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        clearInterval(interval); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                        btnReenviar.removeAttribute('disabled'); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                        btnReenviar.textContent = 'reenviar código'; // Atribui propriedade, resultado ou associação de chave e valor.
                    } else { // Define ramo alternativo para condição anterior.
                        btnReenviar.textContent = `reenviar código (${cooldown}s)`; // Atribui propriedade, resultado ou associação de chave e valor.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                }, 1000); // Continua expressão ou bloco pertencente a função updateHiddenInput.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if (btnReenviar) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                btnReenviar.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
                    if (!btnReenviar.hasAttribute('disabled')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        // Bloqueia cliques repetidos no navegador e envia o formulário de reenvio ao servidor.
                        btnReenviar.setAttribute('disabled', 'true'); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                        formReenviar.submit(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if (formCodigo && btnEntrar) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                formCodigo.addEventListener('submit', (e) => { // Registra callback para responder a uma interação ou evento do navegador.
                    updateHiddenInput(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                    // Evita uma requisição incompleta; a validade real do código continua sendo conferida no servidor.
                    if (hiddenInput.value.length !== 6) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        e.preventDefault(); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                        alert('Preencha os 6 caracteres do código.'); // Continua expressão ou bloco pertencente a função updateHiddenInput.
                        return; // Retorna ou produz resultado da função, conforme a expressão informada.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    btnEntrar.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
                    btnEntrar.textContent = 'validando...'; // Atribui propriedade, resultado ou associação de chave e valor.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    </script>
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->
