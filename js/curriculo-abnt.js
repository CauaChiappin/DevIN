/*
 * REVISÃO DETALHADA DEVIN — js/curriculo-abnt.js
 * Finalidade: curriculo abnt.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

    const root = document.querySelector('[data-abnt-review]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const button = document.querySelector('[data-abnt-run]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const status = document.querySelector('[data-abnt-status]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const result = document.querySelector('[data-abnt-result]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!(root instanceof HTMLElement) || !(button instanceof HTMLButtonElement) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        || !(status instanceof HTMLElement) || !(result instanceof HTMLElement)) return; // Continua a expressão lógica, encadeamento ou associação do comando anterior.

    button.addEventListener('click', async () => { // Registra callback para responder a uma interação ou evento do navegador.
        button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        status.textContent = 'Analisando seu currículo...'; // Atribui propriedade, resultado ou associação de chave e valor.
        status.dataset.state = 'loading'; // Atribui propriedade, resultado ou associação de chave e valor.
        result.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.

        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const response = await fetch('../php/analisar_curriculo_abnt_api.php', { // Inicia solicitação HTTP assíncrona a um endereço configurado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                credentials: 'same-origin', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    'Content-Type': 'application/json', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'X-CSRF-Token': root.dataset.csrf || '', // Declara ou continua um valor literal usado pela instrução em andamento.
                }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                body: JSON.stringify({ consent: true }), // Converte dados entre estrutura interna e representação JSON.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            const payload = await response.json(); // Declara variável JavaScript payload para reutilizar valor ou resultado.
            if (!response.ok || payload.sucesso !== true || !payload.revisao) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new Error(payload.mensagem || 'Não foi possível revisar o currículo.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            result.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const summary = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
            summary.className = 'resume-review__summary'; // Atribui propriedade, resultado ou associação de chave e valor.
            summary.textContent = payload.revisao.resumo; // Atribui propriedade, resultado ou associação de chave e valor.
            const conclusion = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
            conclusion.className = 'resume-review__conclusion'; // Atribui propriedade, resultado ou associação de chave e valor.
            conclusion.textContent = payload.revisao.conclusao; // Atribui propriedade, resultado ou associação de chave e valor.
            result.append(summary, conclusion); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

            if (Array.isArray(payload.revisao.pontos) && payload.revisao.pontos.length > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const heading = document.createElement('h2'); // Interage com a página, elementos visíveis ou eventos do navegador.
                heading.textContent = 'Pontos para revisar'; // Atribui propriedade, resultado ou associação de chave e valor.
                const list = document.createElement('ul'); // Interage com a página, elementos visíveis ou eventos do navegador.
                payload.revisao.pontos.forEach((point) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    if (typeof point?.titulo !== 'string' || typeof point?.orientacao !== 'string') return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    const item = document.createElement('li'); // Interage com a página, elementos visíveis ou eventos do navegador.
                    const title = document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
                    title.textContent = point.titulo; // Atribui propriedade, resultado ou associação de chave e valor.
                    const advice = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
                    advice.textContent = point.orientacao; // Atribui propriedade, resultado ou associação de chave e valor.
                    item.append(title, advice); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    list.appendChild(item); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                result.append(heading, list); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            result.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
            status.textContent = 'Revisão concluída. Confira as sugestões e valide os dados do documento.'; // Atribui propriedade, resultado ou associação de chave e valor.
            status.dataset.state = 'success'; // Atribui propriedade, resultado ou associação de chave e valor.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            status.textContent = error instanceof Error ? error.message : 'Não foi possível revisar o currículo.'; // Atribui propriedade, resultado ou associação de chave e valor.
            status.dataset.state = 'error'; // Atribui propriedade, resultado ou associação de chave e valor.
            button.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
})(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.