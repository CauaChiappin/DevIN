/*
 * REVISÃO DETALHADA DEVIN — js/recuperacao.js
 * Finalidade: recuperacao.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

document.addEventListener('DOMContentLoaded', () => { // Registra callback para responder a uma interação ou evento do navegador.
    // Espera o HTML existir para conectar validações e eventos aos formulários.
    const formRecuperacao = document.getElementById('formRecuperacao'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const formRedefinir = document.getElementById('formRedefinir'); // Interage com a página, elementos visíveis ou eventos do navegador.

    formRecuperacao?.addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        // Evita dois pedidos de código enquanto a primeira solicitação está sendo processada.
        const button = event.currentTarget.querySelector('button[type="submit"]'); // Declara variável JavaScript button para reutilizar valor ou resultado.
        if (!button || button.disabled) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        button.textContent = 'Enviando...'; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const senha = document.getElementById('nova_senha'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const confirmar = document.getElementById('confirmar_senha'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const matchError = document.getElementById('match-error'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const requisitos = [ // Declara variável JavaScript requisitos para reutilizar valor ou resultado.
        // Cada par associa um indicador visual à regra que deve ser satisfeita pela senha.
        [document.getElementById('req-length'), (value) => value.length >= 8], // Interage com a página, elementos visíveis ou eventos do navegador.
        [document.getElementById('req-upper'), (value) => /[A-Z]/.test(value)], // Interage com a página, elementos visíveis ou eventos do navegador.
        [document.getElementById('req-special'), (value) => /[^a-zA-Z0-9]/.test(value)], // Interage com a página, elementos visíveis ou eventos do navegador.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    // Detalhe DevIN: Método validarSenha: encapsula uma responsabilidade reutilizável do módulo no contexto de recuperacao. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function validarSenha() { // Declara função/método validarSenha, com seus parâmetros e comportamento.
        // Reflete os critérios no checklist e compara a confirmação sem substituir a validação do servidor.
        const value = senha?.value || ''; // Declara variável JavaScript value para reutilizar valor ou resultado.
        requisitos.forEach(([element, validar]) => { // Continua expressão ou bloco pertencente a função validarSenha.
            if (!element) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const valida = validar(value); // Declara variável JavaScript valida para reutilizar valor ou resultado.
            element.classList.toggle('req-valid', valida); // Continua expressão ou bloco pertencente a função validarSenha.
            element.classList.toggle('req-invalid', !valida); // Continua expressão ou bloco pertencente a função validarSenha.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (matchError && confirmar) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            matchError.classList.toggle('visible', confirmar.value !== '' && value !== confirmar.value); // Continua expressão ou bloco pertencente a função validarSenha.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    senha?.addEventListener('input', validarSenha); // Registra callback para responder a uma interação ou evento do navegador.
    confirmar?.addEventListener('input', validarSenha); // Registra callback para responder a uma interação ou evento do navegador.

    formRedefinir?.addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        // Feedback no cliente evita envio incompleto; o PHP também valida os requisitos de segurança.
        const value = senha?.value || ''; // Declara variável JavaScript value para reutilizar valor ou resultado.
        const confirmation = confirmar?.value || ''; // Declara variável JavaScript confirmation para reutilizar valor ou resultado.
        const valid = value.length >= 8 // Declara variável JavaScript valid para reutilizar valor ou resultado.
            && /[A-Z]/.test(value) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            && /[^a-zA-Z0-9]/.test(value) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            && value === confirmation; // Continua a expressão lógica, encadeamento ou associação do comando anterior.

        if (!valid) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            event.preventDefault(); // Continua expressão ou bloco pertencente a função validarSenha.
            validarSenha(); // Continua expressão ou bloco pertencente a função validarSenha.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        const button = formRedefinir.querySelector('button[type="submit"]'); // Declara variável JavaScript button para reutilizar valor ou resultado.
        if (button && !button.disabled) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            button.textContent = 'Redefinindo...'; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-password-toggle]').forEach((button) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        button.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
            const field = document.getElementById(button.getAttribute('data-password-toggle')); // Interage com a página, elementos visíveis ou eventos do navegador.
            if (!field) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            const visible = field.type === 'password'; // Declara variável JavaScript visible para reutilizar valor ou resultado.
            field.type = visible ? 'text' : 'password'; // Atribui propriedade, resultado ou associação de chave e valor.
            const image = button.querySelector('img'); // Declara variável JavaScript image para reutilizar valor ou resultado.
            if (image) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                image.src = visible ? '../img/olho_aberto.png' : '../img/olho_fechado.png'; // Atribui propriedade, resultado ou associação de chave e valor.
                image.alt = visible ? 'Ocultar senha' : 'Mostrar senha'; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            button.setAttribute('aria-label', visible ? 'Ocultar senha' : 'Mostrar senha'); // Continua expressão ou bloco pertencente a função validarSenha.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
