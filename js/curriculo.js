/*
 * REVISÃO DETALHADA DEVIN — js/curriculo.js
 * Finalidade: curriculo.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

    const translate = (value) => typeof window.DevINTranslate === 'function' // Interage com a página, elementos visíveis ou eventos do navegador.
        ? window.DevINTranslate(value) // Interage com a página, elementos visíveis ou eventos do navegador.
        : value; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const consent = document.querySelector('[data-resume-consent]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const generateButton = document.querySelector('[data-generate-resume]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const printButton = document.querySelector('[data-print-resume]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const status = document.querySelector('[data-resume-status]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const output = document.querySelector('[data-resume-output]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const emptyState = document.querySelector('[data-resume-empty]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const content = document.querySelector('[data-resume-content]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (printButton instanceof HTMLButtonElement) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        printButton.addEventListener('click', () => window.print()); // Registra callback para responder a uma interação ou evento do navegador.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (!(consent instanceof HTMLInputElement) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        || !(status instanceof HTMLElement) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        || !(output instanceof HTMLElement) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        || !(emptyState instanceof HTMLElement) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        || !(content instanceof HTMLElement)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (!(generateButton instanceof HTMLButtonElement)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    const sections = [ // Declara variável JavaScript sections para reutilizar valor ou resultado.
        ['resumo', translate('Resumo profissional')], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        ['formacao', translate('Formação')], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        ['experiencia', translate('Experiência profissional')], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        ['cursos', translate('Cursos e certificações')], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        ['idiomas', translate('Idiomas')], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    consent.addEventListener('change', () => { // Registra callback para responder a uma interação ou evento do navegador.
        generateButton.disabled = !consent.checked; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    generateButton.addEventListener('click', async () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!consent.checked || generateButton.disabled) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        generateButton.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        consent.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        generateButton.textContent = translate('Gerando seu currículo...'); // Atribui propriedade, resultado ou associação de chave e valor.
        status.textContent = translate('A IA está organizando seus dados. Isso pode levar alguns segundos.'); // Atribui propriedade, resultado ou associação de chave e valor.
        status.dataset.state = 'loading'; // Atribui propriedade, resultado ou associação de chave e valor.

        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const response = await fetch('../php/gerar_curriculo_api.php', { // Inicia solicitação HTTP assíncrona a um endereço configurado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                credentials: 'same-origin', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    'Content-Type': 'application/json', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'X-CSRF-Token': document.querySelector('[data-resume-csrf]')?.getAttribute('data-resume-csrf') // Interage com a página, elementos visíveis ou eventos do navegador.
                        || '', // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                body: JSON.stringify({ consent: true }), // Converte dados entre estrutura interna e representação JSON.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            let result; // Declara variável JavaScript result para reutilizar valor ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                result = await response.json(); // Atribui propriedade, resultado ou associação de chave e valor.
            } catch { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                throw new Error(response.redirected // Interrompe o fluxo atual levantando exceção ou erro.
                    ? translate('Sua sessão expirou. Entre novamente e tente gerar o currículo.') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : translate('O serviço de geração retornou uma resposta inválida. Tente novamente.')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (!response.ok || result.sucesso !== true || !result.curriculo) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new Error(translate(result.mensagem || 'Não foi possível gerar o currículo.')); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            content.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const name = document.createElement('h2'); // Interage com a página, elementos visíveis ou eventos do navegador.
            name.textContent = result.curriculo.nome; // Atribui propriedade, resultado ou associação de chave e valor.
            content.appendChild(name); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

            sections.forEach(([key, title]) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                const value = result.curriculo[key]; // Declara variável JavaScript value para reutilizar valor ou resultado.
                const editorField = document.querySelector(`[name="resume[${key}]"]`); // Interage com a página, elementos visíveis ou eventos do navegador.
                if (editorField instanceof HTMLTextAreaElement) editorField.value = value; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                if (typeof value !== 'string' || value.trim() === '') return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const section = document.createElement('section'); // Interage com a página, elementos visíveis ou eventos do navegador.
                section.className = 'dashboard-resume__section'; // Atribui propriedade, resultado ou associação de chave e valor.
                const heading = document.createElement('h3'); // Interage com a página, elementos visíveis ou eventos do navegador.
                heading.textContent = title; // Atribui propriedade, resultado ou associação de chave e valor.
                const paragraph = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
                paragraph.textContent = value; // Atribui propriedade, resultado ou associação de chave e valor.
                section.append(heading, paragraph); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                content.appendChild(section); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            emptyState.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
            content.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
            output.classList.remove('dashboard-resume__paper--empty'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            if (printButton) printButton.hidden = false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            status.textContent = translate('Currículo gerado. Revise todas as informações antes de imprimir ou salvar em PDF.'); // Atribui propriedade, resultado ou associação de chave e valor.
            status.dataset.state = 'success'; // Atribui propriedade, resultado ou associação de chave e valor.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            status.textContent = error instanceof Error // Atribui propriedade, resultado ou associação de chave e valor.
                ? translate(error.message) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : translate('Não foi possível gerar o currículo. Tente novamente.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            status.dataset.state = 'error'; // Atribui propriedade, resultado ou associação de chave e valor.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            consent.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
            generateButton.textContent = translate(content.hidden // Atribui propriedade, resultado ou associação de chave e valor.
                ? '✦ Tentar gerar novamente' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : '✦ Gerar novamente'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            generateButton.disabled = !consent.checked; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const generatorPanel = generateButton.closest('[data-resume-auto-generate]'); // Declara variável JavaScript generatorPanel para reutilizar valor ou resultado.
    if (generatorPanel?.getAttribute('data-resume-auto-generate') === 'true') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        consent.checked = true; // Atribui propriedade, resultado ou associação de chave e valor.
        generateButton.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
        generateButton.click(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
})(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
