/*
 * REVISÃO DETALHADA DEVIN — js/site-navigation.js
 * Finalidade: site navigation.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

    const init = (root = document) => { // Declara variável JavaScript init para reutilizar valor ou resultado.
        // Encontra o botão e o menu dentro do documento ou da raiz fornecida para reutilizar o módulo.
        const toggle = root.querySelector('[data-site-menu-toggle]'); // Declara variável JavaScript toggle para reutilizar valor ou resultado.
        const menu = root.querySelector('[data-site-menu]') || root.querySelector('.navegacao'); // Declara variável JavaScript menu para reutilizar valor ou resultado.

        if (!toggle || !menu) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        // Mantém estado visual e atributos acessíveis sincronizados.
        const setOpen = (open) => { // Declara variável JavaScript setOpen para reutilizar valor ou resultado.
            menu.classList.toggle('is-open', open); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            toggle.setAttribute('aria-expanded', String(open)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        const close = () => setOpen(false); // Declara variável JavaScript close para reutilizar valor ou resultado.

        setOpen(toggle.getAttribute('aria-expanded') === 'true'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        toggle.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
            setOpen(toggle.getAttribute('aria-expanded') !== 'true'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        menu.querySelectorAll('a').forEach((link) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            link.addEventListener('click', close); // Registra callback para responder a uma interação ou evento do navegador.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        root.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            if (event.key === 'Escape') close(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        root.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            const insideMenu = typeof menu.contains === 'function' && menu.contains(event.target); // Declara variável JavaScript insideMenu para reutilizar valor ou resultado.
            const insideToggle = typeof toggle.contains === 'function' && toggle.contains(event.target); // Declara variável JavaScript insideToggle para reutilizar valor ou resultado.
            if (!insideToggle && !insideMenu) close(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        return { close, setOpen }; // Retorna ou produz resultado da função, conforme a expressão informada.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (typeof window !== 'undefined') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        window.DevINSiteNavigation = { init }; // Interage com a página, elementos visíveis ou eventos do navegador.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (typeof document !== 'undefined') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (document.readyState === 'loading') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            document.addEventListener('DOMContentLoaded', () => init()); // Registra callback para responder a uma interação ou evento do navegador.
        } else { // Define ramo alternativo para condição anterior.
            init(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
})(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

document.addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    // Intercepta envios repetidos e marca o formulário como ocupado sem cancelar validações nativas.
    const form = event.target; // Declara variável JavaScript form para reutilizar valor ou resultado.
    if (!(form instanceof HTMLFormElement)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Formulários assíncronos controlam seus próprios estados de envio.
    if (form.matches('[data-chat-form]') || form.closest('#jarvisAdmin, [data-support-root]')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (event.defaultPrevented) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    if (form.dataset.submitPending === 'true') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    queueMicrotask(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (event.defaultPrevented || !form.checkValidity()) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        form.dataset.submitPending = 'true'; // Atribui propriedade, resultado ou associação de chave e valor.
        form.setAttribute('aria-busy', 'true'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}, false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
