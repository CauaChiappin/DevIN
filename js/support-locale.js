/**
 * Tradução determinística da Central de Suporte.
 * Isola o atendimento da tradução automática do navegador e do observador global.
 * Nunca traduz relato, nome, e-mail, anexo ou outra informação fornecida por usuários.
 */
(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
    const root = document.querySelector('[data-support-root]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!root || typeof window.DevINTranslate !== 'function') return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const translate = window.DevINTranslate; // Interage com a página, elementos visíveis ou eventos do navegador.
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT); // Interage com a página, elementos visíveis ou eventos do navegador.
    let node = null; // Declara variável JavaScript node para reutilizar valor ou resultado.
    while ((node = walker.nextNode())) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        const parent = node.parentElement; // Declara variável JavaScript parent para reutilizar valor ou resultado.
        if (!parent || parent.closest('script, style, textarea, input, [data-support-list], [data-support-detail], [data-support-feedback], [data-support-mobile-message], [data-support-file-preview]')) continue; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (parent.tagName === 'STRONG' && parent.closest('[data-support-create]')) continue; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const value = translate(node.nodeValue); // Declara variável JavaScript value para reutilizar valor ou resultado.
        if (value !== node.nodeValue) node.nodeValue = value; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    root.querySelectorAll('[placeholder], [aria-label], [title]').forEach(element => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        for (const name of ['placeholder', 'aria-label', 'title']) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            if (!element.hasAttribute(name)) continue; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const original = element.getAttribute(name); // Declara variável JavaScript original para reutilizar valor ou resultado.
            const translated = translate(original); // Declara variável JavaScript translated para reutilizar valor ou resultado.
            if (translated !== original) element.setAttribute(name, translated); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const counter = root.querySelector('[data-support-description-counter]'); // Declara variável JavaScript counter para reutilizar valor ou resultado.
    if (counter) counter.textContent = counter.textContent.replace(/caracteres$/, translate('caracteres')); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
})(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
