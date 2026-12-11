/*
 * REVISÃO DETALHADA DEVIN — js/lenis-global.js
 * Finalidade: lenis global.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

    if (typeof window === 'undefined' || typeof document === 'undefined' || window.__devinLenis) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const stylesheet = document.createElement('link'); // Interage com a página, elementos visíveis ou eventos do navegador.
    stylesheet.rel = 'stylesheet'; // Atribui propriedade, resultado ou associação de chave e valor.
    stylesheet.href = 'https://unpkg.com/lenis@1.3.23/dist/lenis.css'; // Atribui propriedade, resultado ou associação de chave e valor.
    document.head.appendChild(stylesheet); // Interage com a página, elementos visíveis ou eventos do navegador.

    const script = document.createElement('script'); // Interage com a página, elementos visíveis ou eventos do navegador.
    script.src = 'https://unpkg.com/lenis@1.3.23/dist/lenis.min.js'; // Atribui propriedade, resultado ou associação de chave e valor.
    script.async = true; // Atribui propriedade, resultado ou associação de chave e valor.
    script.onload = () => { // Atribui propriedade, resultado ou associação de chave e valor.
        if (typeof window.Lenis !== 'function') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            console.error('Lenis carregou sem disponibilizar o construtor esperado.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // Nos dashboards a rolagem acontece em .lista-area, não na janela.
        const dashboardArea = document.querySelector('.dashboard-shell .lista-area'); // Interage com a página, elementos visíveis ou eventos do navegador.
        const useDashboardArea = dashboardArea // Declara variável JavaScript useDashboardArea para reutilizar valor ou resultado.
            && /(auto|scroll)/.test(window.getComputedStyle(dashboardArea).overflowY); // Interage com a página, elementos visíveis ou eventos do navegador.
        const boundary = useDashboardArea ? dashboardArea : document.body; // Interage com a página, elementos visíveis ou eventos do navegador.

        const preventNativeScroll = (node) => { // Declara variável JavaScript preventNativeScroll para reutilizar valor ou resultado.
            if (!(node instanceof Element)) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (node.closest('dialog, [data-lenis-prevent]')) return true; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            for ( // Inicia repetição ou seleção de casos a partir de expressão de controle.
                let element = node; // Declara variável JavaScript element para reutilizar valor ou resultado.
                element && element !== boundary && element !== document.body && element !== document.documentElement; // Interage com a página, elementos visíveis ou eventos do navegador.
                element = element.parentElement // Atribui propriedade, resultado ou associação de chave e valor.
            ) { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                const overflowY = window.getComputedStyle(element).overflowY; // Interage com a página, elementos visíveis ou eventos do navegador.
                if (/(auto|scroll)/.test(overflowY) && element.scrollHeight > element.clientHeight) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    return true; // Retorna ou produz resultado da função, conforme a expressão informada.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            return false; // Retorna ou produz resultado da função, conforme a expressão informada.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        const lenis = new window.Lenis({ // Interage com a página, elementos visíveis ou eventos do navegador.
            smoothWheel: true, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            smoothTouch: true, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            lerp: 0.08, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            prevent: preventNativeScroll, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            ...(useDashboardArea ? { wrapper: dashboardArea, content: dashboardArea, eventsTarget: dashboardArea } : {}) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        window.__devinLenis = lenis; // Interage com a página, elementos visíveis ou eventos do navegador.

        if (useDashboardArea) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // O conteúdo da lista muda sem redimensionar o wrapper (filtros, abas, footer).
            new MutationObserver(() => lenis.resize()).observe(dashboardArea, { childList: true, subtree: true }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            window.addEventListener('load', () => lenis.resize()); // Registra callback para responder a uma interação ou evento do navegador.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        const raf = (time) => { // Declara variável JavaScript raf para reutilizar valor ou resultado.
            lenis.raf(time); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            window.requestAnimationFrame(raf); // Interage com a página, elementos visíveis ou eventos do navegador.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        window.requestAnimationFrame(raf); // Interage com a página, elementos visíveis ou eventos do navegador.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    script.onerror = () => { // Atribui propriedade, resultado ou associação de chave e valor.
        console.error('Não foi possível carregar o Lenis; a rolagem nativa continuará ativa.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    document.head.appendChild(script); // Interage com a página, elementos visíveis ou eventos do navegador.
})(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
