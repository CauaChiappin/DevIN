/*
 * REVISÃO DETALHADA DEVIN — js/redefinir.js
 * Finalidade: redefinir.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

document.addEventListener('DOMContentLoaded', () => { // Registra callback para responder a uma interação ou evento do navegador.
    // Obtém os campos e indicadores usados para feedback imediato durante a redefinição.
    const novaSenha = document.getElementById('nova_senha'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const reqLen = document.getElementById('req-len'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const reqUpper = document.getElementById('req-upper'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const reqSpecial = document.getElementById('req-special'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const formReset = document.getElementById('formReset'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const btnCadastrar = document.getElementById('btnCadastrar'); // Interage com a página, elementos visíveis ou eventos do navegador.

    // Atualiza cada requisito visual conforme a senha é digitada.
    novaSenha.addEventListener('input', () => { // Registra callback para responder a uma interação ou evento do navegador.
        const val = novaSenha.value; // Declara variável JavaScript val para reutilizar valor ou resultado.

        if (val.length >=8) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            reqLen.className = 'check-item check-valid'; // Atribui propriedade, resultado ou associação de chave e valor.
            reqLen.querySelector('.icon').textContent = '✓'; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } else { // Define ramo alternativo para condição anterior.
            reqLen.className = 'check-item check-invalid'; // Atribui propriedade, resultado ou associação de chave e valor.
            reqLen.querySelector('.icon').textContent = 'ⓘ'; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (/[A-Z]/.test(val)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            reqUpper.className = 'check-item check-valid'; // Atribui propriedade, resultado ou associação de chave e valor.
            reqUpper.querySelector('.icon').textContent = '✓'; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } else { // Define ramo alternativo para condição anterior.
            reqUpper.className = 'check-item check-invalid'; // Atribui propriedade, resultado ou associação de chave e valor.
            reqUpper.querySelector('.icon').textContent = 'ⓘ'; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (/[^a-zA-Z0-9]/.test(val)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            reqSpecial.className = 'check-item check-valid'; // Atribui propriedade, resultado ou associação de chave e valor.
            reqSpecial.querySelector('.icon').textContent = '✓'; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } else { // Define ramo alternativo para condição anterior.
            reqSpecial.className = 'check-item check-invalid'; // Atribui propriedade, resultado ou associação de chave e valor.
            reqSpecial.querySelector('.icon').textContent = 'ⓘ'; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Os botões revelam apenas o campo indicado pelo atributo data-toggle.
    document.querySelectorAll('[data-toggle]').forEach(btn => { // Interage com a página, elementos visíveis ou eventos do navegador.
        btn.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
            const targetId = btn.getAttribute('data-toggle'); // Declara variável JavaScript targetId para reutilizar valor ou resultado.
            const input = document.getElementById(targetId); // Interage com a página, elementos visíveis ou eventos do navegador.
            if (input) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const isPass = input.type === 'password'; // Declara variável JavaScript isPass para reutilizar valor ou resultado.
                input.type = isPass ? 'text' : 'password'; // Atribui propriedade, resultado ou associação de chave e valor.
                btn.classList.toggle('active', isPass); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                const image = btn.querySelector('img'); // Declara variável JavaScript image para reutilizar valor ou resultado.
                if (image) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    image.src = isPass ? '../img/olho_aberto.png' : '../img/olho_fechado.png'; // Atribui propriedade, resultado ou associação de chave e valor.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                btn.setAttribute('aria-label', isPass ? 'Ocultar senha' : 'Mostrar senha'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (formReset && btnCadastrar) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        formReset.addEventListener('submit', (e) => { // Registra callback para responder a uma interação ou evento do navegador.
            // Desabilita o botão depois da validação visual para impedir alterações duplicadas.
            if (btnCadastrar.disabled) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                e.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            btnCadastrar.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            btnCadastrar.textContent = 'Cadastrando...'; // Atribui propriedade, resultado ou associação de chave e valor.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
