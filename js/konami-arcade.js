/*
 * REVISÃO DETALHADA DEVIN — js/konami-arcade.js
 * Finalidade: konami arcade.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

    const sequence = [ // Declara variável JavaScript sequence para reutilizar valor ou resultado.
        'ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', // Declara ou continua um valor literal usado pela instrução em andamento.
        'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', // Declara ou continua um valor literal usado pela instrução em andamento.
        'KeyB', 'KeyA', 'Enter' // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
    let position = 0; // Declara variável JavaScript position para reutilizar valor ou resultado.
    let unlocking = false; // Declara variável JavaScript unlocking para reutilizar valor ou resultado.

    const isTyping = (target) => target instanceof HTMLElement // Declara variável JavaScript isTyping para reutilizar valor ou resultado.
        && (target.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(target.tagName)); // Continua a expressão lógica, encadeamento ou associação do comando anterior.

    const notify = (message) => { // Declara variável JavaScript notify para reutilizar valor ou resultado.
        let status = document.querySelector('[data-arcade-unlock-status]'); // Interage com a página, elementos visíveis ou eventos do navegador.
        if (!status) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            status = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
            status.dataset.arcadeUnlockStatus = ''; // Atribui propriedade, resultado ou associação de chave e valor.
            status.setAttribute('role', 'status'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            status.className = 'arcade-unlock-status'; // Atribui propriedade, resultado ou associação de chave e valor.
            document.body.appendChild(status); // Interage com a página, elementos visíveis ou eventos do navegador.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        status.textContent = message; // Atribui propriedade, resultado ou associação de chave e valor.
        status.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const unlock = async () => { // Declara variável JavaScript unlock para reutilizar valor ou resultado.
        unlocking = true; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const csrfResponse = await fetch('../php/csrf.php', { credentials: 'same-origin' }); // Inicia solicitação HTTP assíncrona a um endereço configurado.
            const csrfData = await csrfResponse.json(); // Declara variável JavaScript csrfData para reutilizar valor ou resultado.
            if (!csrfResponse.ok || csrfData.sucesso !== true || typeof csrfData.token !== 'string') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new Error('Não foi possível validar a sessão. Atualize o dashboard e tente novamente.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            const response = await fetch('../php/arcade_unlock.php', { // Inicia solicitação HTTP assíncrona a um endereço configurado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                credentials: 'same-origin', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                body: new URLSearchParams({ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    csrf_token: csrfData.token, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    sequencia: JSON.stringify(sequence) // Converte dados entre estrutura interna e representação JSON.
                }) // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            const result = await response.json(); // Declara variável JavaScript result para reutilizar valor ou resultado.
            if (!response.ok || result.sucesso !== true || typeof result.url !== 'string') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new Error(result.mensagem || 'Não foi possível liberar os jogos.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            window.location.assign(result.url); // Interage com a página, elementos visíveis ou eventos do navegador.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            position = 0; // Atribui propriedade, resultado ou associação de chave e valor.
            notify(error.message || 'Não foi possível liberar os jogos. Atualize o dashboard e tente novamente.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            unlocking = false; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (unlocking || event.repeat) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (isTyping(event.target)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            position = 0; // Atribui propriedade, resultado ou associação de chave e valor.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        const key = event.code; // Declara variável JavaScript key para reutilizar valor ou resultado.
        if (key === sequence[position]) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            position += 1; // Atribui propriedade, resultado ou associação de chave e valor.
            if (position === sequence.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                position = 0; // Atribui propriedade, resultado ou associação de chave e valor.
                unlock(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        position = key === sequence[0] ? 1 : 0; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
})(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
