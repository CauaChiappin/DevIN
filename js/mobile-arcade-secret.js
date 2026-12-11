/**
 * Entrada secreta do Arcade por cinco toques no título "Time fundador".
 * Não depende de long-press, do tipo de dispositivo ou de um botão de jogos.
 * O servidor permanece responsável por sessão, CSRF e desbloqueio temporário.
 */
(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
    const target = document.querySelector('[data-mobile-arcade-secret]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!target) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const requiredTaps = 5; // Declara variável JavaScript requiredTaps para reutilizar valor ou resultado.
    const maxGap = 1700; // Declara variável JavaScript maxGap para reutilizar valor ou resultado.
    let taps = 0; // Declara variável JavaScript taps para reutilizar valor ou resultado.
    let lastTap = 0; // Declara variável JavaScript lastTap para reutilizar valor ou resultado.
    let unlocking = false; // Declara variável JavaScript unlocking para reutilizar valor ou resultado.

    async function unlock() { // Declara função/método unlock, com seus parâmetros e comportamento.
        if (unlocking) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        unlocking = true; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const csrfResponse = await fetch(new URL('csrf.php', window.location.href).toString(), { credentials: 'same-origin', cache: 'no-store' }); // Inicia solicitação HTTP assíncrona a um endereço configurado.
            const csrfData = await csrfResponse.json(); // Declara variável JavaScript csrfData para reutilizar valor ou resultado.
            if (!csrfResponse.ok || csrfData.sucesso !== true || typeof csrfData.token !== 'string') throw new Error('Não foi possível validar a sessão.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const response = await fetch(new URL('arcade_unlock.php', window.location.href).toString(), { // Inicia solicitação HTTP assíncrona a um endereço configurado.
                method: 'POST', // Continua expressão ou bloco pertencente a função unlock.
                credentials: 'same-origin', // Continua expressão ou bloco pertencente a função unlock.
                cache: 'no-store', // Continua expressão ou bloco pertencente a função unlock.
                headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' }, // Continua expressão ou bloco pertencente a função unlock.
                body: new URLSearchParams({ csrf_token: csrfData.token, modo: 'toque' }) // Continua expressão ou bloco pertencente a função unlock.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            const result = await response.json(); // Declara variável JavaScript result para reutilizar valor ou resultado.
            if (!response.ok || result.sucesso !== true || typeof result.url !== 'string') throw new Error(result.mensagem || 'Não foi possível liberar os jogos.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            window.location.assign(result.url); // Interage com a página, elementos visíveis ou eventos do navegador.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            unlocking = false; // Atribui propriedade, resultado ou associação de chave e valor.
            if (typeof window.alert === 'function') window.alert(error.message || 'Não foi possível abrir o Arcade.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    target.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (unlocking) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const now = Date.now(); // Declara variável JavaScript now para reutilizar valor ou resultado.
        if (!lastTap || now - lastTap > maxGap) taps = 0; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        lastTap = now; // Atribui propriedade, resultado ou associação de chave e valor.
        taps += 1; // Atribui propriedade, resultado ou associação de chave e valor.
        if (taps < requiredTaps) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        taps = 0; // Atribui propriedade, resultado ou associação de chave e valor.
        void unlock(); // Continua expressão ou bloco pertencente a função unlock.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    document.addEventListener('visibilitychange', () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (document.hidden) { taps = 0; lastTap = 0; } // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
})(); // Continua expressão ou bloco pertencente a função unlock.
