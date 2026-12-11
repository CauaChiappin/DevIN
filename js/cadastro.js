/*
 * REVISÃO DETALHADA DEVIN — js/cadastro.js
 * Finalidade: cadastro.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

const senhaInput = document.getElementById('senha'); // Interage com a página, elementos visíveis ou eventos do navegador.
const confirmeSenhaInput = document.getElementById('confirme_senha'); // Interage com a página, elementos visíveis ou eventos do navegador.
const reqLength = document.getElementById('req-length'); // Interage com a página, elementos visíveis ou eventos do navegador.
const reqUpper = document.getElementById('req-upper'); // Interage com a página, elementos visíveis ou eventos do navegador.
const reqSpecial = document.getElementById('req-special'); // Interage com a página, elementos visíveis ou eventos do navegador.
const errorMatch = document.getElementById('error-match'); // Interage com a página, elementos visíveis ou eventos do navegador.
const cadastroForm = document.getElementById('formCadastro'); // Interage com a página, elementos visíveis ou eventos do navegador.
const emailInput = cadastroForm?.querySelector('input[type="email"]'); // Declara variável JavaScript emailInput para reutilizar valor ou resultado.
emailInput?.addEventListener('input', () => { // Registra callback para responder a uma interação ou evento do navegador.
    emailInput.value = emailInput.value.toLowerCase(); // Atribui propriedade, resultado ou associação de chave e valor.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
// Reutiliza o token no formulário; se a página não o trouxe, solicita um à sessão atual.
let csrfInput = cadastroForm?.querySelector('input[name="csrf_token"]'); // Declara variável JavaScript csrfInput para reutilizar valor ou resultado.

let csrfRequest = null; // Declara variável JavaScript csrfRequest para reutilizar valor ou resultado.
if (cadastroForm && !csrfInput) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    /* O formulário estático não consegue renderizar csrfToken() no PHP. O token é buscado
     * com as credenciais da mesma origem e inserido antes de retomar o envio interrompido. */
    csrfRequest = fetch('../php/csrf.php', { credentials: 'same-origin' }) // Inicia solicitação HTTP assíncrona a um endereço configurado.
        .then((response) => { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            if (!response.ok) throw new Error('Falha ao iniciar a sessao.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return response.json(); // Retorna ou produz resultado da função, conforme a expressão informada.
        }) // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        .then((data) => { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            if (!data.token) throw new Error('Token CSRF ausente.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const input = document.createElement('input'); // Interage com a página, elementos visíveis ou eventos do navegador.
            input.type = 'hidden'; // Atribui propriedade, resultado ou associação de chave e valor.
            input.name = 'csrf_token'; // Atribui propriedade, resultado ou associação de chave e valor.
            input.value = data.token; // Atribui propriedade, resultado ou associação de chave e valor.
            cadastroForm.appendChild(input); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            csrfInput = input; // Atribui propriedade, resultado ou associação de chave e valor.
            return input; // Retorna ou produz resultado da função, conforme a expressão informada.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método togglePasswordVisibility: encapsula uma responsabilidade reutilizável do módulo no contexto de cadastro. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function togglePasswordVisibility(inputId, imgElement) { // Declara função/método togglePasswordVisibility, com seus parâmetros e comportamento.
    // Alterna o campo entre senha oculta e texto visível, atualizando também o ícone.
    const input = document.getElementById(inputId); // Interage com a página, elementos visíveis ou eventos do navegador.

    if (input.type === 'password') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        input.type = 'text'; // Atribui propriedade, resultado ou associação de chave e valor.
        imgElement.src = '../img/olho_aberto.png'; // Atribui propriedade, resultado ou associação de chave e valor.
    } else { // Define ramo alternativo para condição anterior.
        input.type = 'password'; // Atribui propriedade, resultado ou associação de chave e valor.
        imgElement.src = '../img/olho_fechado.png'; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método updateRequirement: modifica apenas os dados previstos pela operação no contexto de cadastro. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function updateRequirement(element, isValid) { // Declara função/método updateRequirement, com seus parâmetros e comportamento.
    // Troca classes e ícone juntos para o mesmo resultado aparecer visualmente e no texto do item.
    const icon = element.querySelector('.req-icon'); // Declara variável JavaScript icon para reutilizar valor ou resultado.
    element.classList.toggle('req-valid', isValid); // Continua expressão ou bloco pertencente a função updateRequirement.
    element.classList.toggle('req-invalid', !isValid); // Continua expressão ou bloco pertencente a função updateRequirement.
    icon.textContent = isValid ? '✅' : '⚠️'; // Atribui propriedade, resultado ou associação de chave e valor.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método checkPasswordMatch: verifica condições antes de liberar o próximo passo no contexto de cadastro. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function checkPasswordMatch() { // Declara função/método checkPasswordMatch, com seus parâmetros e comportamento.
    // Só mostra divergência depois que o usuário começou a preencher a confirmação.
    if (!confirmeSenhaInput.value) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        errorMatch.classList.remove('visible'); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    errorMatch.classList.toggle('visible', senhaInput.value !== confirmeSenhaInput.value); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

if (senhaInput && confirmeSenhaInput) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Atualiza requisitos em tempo real e impede o envio quando a senha ou confirmação não atendem às regras.
    senhaInput.addEventListener('input', () => { // Registra callback para responder a uma interação ou evento do navegador.
        const senha = senhaInput.value; // Declara variável JavaScript senha para reutilizar valor ou resultado.
        updateRequirement(reqLength, senha.length >= 8); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
        updateRequirement(reqUpper, /[A-Z]/.test(senha)); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
        updateRequirement(reqSpecial, /[!@#$%^&*(),.?":{}|<>_+\-=\[\]\\/]/.test(senha)); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
        checkPasswordMatch(); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    confirmeSenhaInput.addEventListener('input', checkPasswordMatch); // Registra callback para responder a uma interação ou evento do navegador.

    cadastroForm.addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        const senha = senhaInput.value; // Declara variável JavaScript senha para reutilizar valor ou resultado.
        const senhaValida = senha.length >= 8 // Declara variável JavaScript senhaValida para reutilizar valor ou resultado.
            && /[A-Z]/.test(senha) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            && /[!@#$%^&*(),.?":{}|<>_+\-=\[\]\\/]/.test(senha); // Continua a expressão lógica, encadeamento ou associação do comando anterior.

        if (!senhaValida || senha !== confirmeSenhaInput.value) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            event.preventDefault(); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
            alert((window.DevINTranslate || ((text) => text))('Por favor, corrija os erros nos campos de senha antes de prosseguir.')); // Interage com a página, elementos visíveis ou eventos do navegador.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

cadastroForm?.addEventListener('submit', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    if (csrfInput || !csrfRequest) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    event.preventDefault(); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        await csrfRequest; // Continua expressão ou bloco pertencente a função checkPasswordMatch.
        cadastroForm.requestSubmit(event.submitter); // Continua expressão ou bloco pertencente a função checkPasswordMatch.
    } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        window.alert((window.DevINTranslate || ((text) => text))('Nao foi possivel preparar o formulario. Atualize a pagina e tente novamente.')); // Interage com a página, elementos visíveis ou eventos do navegador.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método aplicarMascara: encapsula uma responsabilidade reutilizável do módulo no contexto de cadastro. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function aplicarMascara(id, limite, formatar) { // Declara função/método aplicarMascara, com seus parâmetros e comportamento.
    const campo = document.getElementById(id); // Interage com a página, elementos visíveis ou eventos do navegador.

    if (!campo) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    /* A máscara facilita a leitura durante a digitação: remove caracteres não numéricos,
     * limita o tamanho e aplica a apresentação de CPF/CNPJ/telefone/CEP. */
    campo.addEventListener('input', () => { // Registra callback para responder a uma interação ou evento do navegador.
        const numeros = campo.value.replace(/\D/g, '').slice(0, limite); // Declara variável JavaScript numeros para reutilizar valor ou resultado.
        campo.value = formatar(numeros); // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

aplicarMascara('cpf', 11, (valor) => valor // Continua expressão ou bloco pertencente a função aplicarMascara.
    .replace(/(\d{3})(\d)/, '$1.$2') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    .replace(/(\d{3})(\d)/, '$1.$2') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    .replace(/(\d{3})(\d{1,2})$/, '$1-$2')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.

aplicarMascara('cnpj', 14, (valor) => valor // Continua expressão ou bloco pertencente a função aplicarMascara.
    .replace(/^(\d{2})(\d)/, '$1.$2') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    .replace(/\.(\d{3})(\d)/, '.$1/$2') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    .replace(/(\d{4})(\d)/, '$1-$2')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.

aplicarMascara('telefone', 11, (valor) => { // Continua expressão ou bloco pertencente a função aplicarMascara.
    if (valor.length <= 10) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return valor // Retorna ou produz resultado da função, conforme a expressão informada.
            .replace(/(\d{2})(\d)/, '($1) $2') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            .replace(/(\d{4})(\d)/, '$1-$2'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return valor // Retorna ou produz resultado da função, conforme a expressão informada.
        .replace(/(\d{2})(\d)/, '($1) $2') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        .replace(/(\d{5})(\d)/, '$1-$2'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

aplicarMascara('cep', 8, (valor) => valor.replace(/(\d{5})(\d)/, '$1-$2')); // Continua expressão ou bloco pertencente a função aplicarMascara.

// Evita duplo envio e dá feedback visual durante o processamento do cadastro.
document.querySelectorAll('form').forEach((form) => { // Interage com a página, elementos visíveis ou eventos do navegador.
    // Escuta todos os formulários da página para prevenir cliques repetidos em botões de envio.
    form.addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.defaultPrevented) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const button = form.querySelector('button[type="submit"]'); // Declara variável JavaScript button para reutilizar valor ou resultado.
        if (!button || button.disabled) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        button.dataset.originalText = button.textContent; // Atribui propriedade, resultado ou associação de chave e valor.
        button.textContent = 'Processando...'; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
