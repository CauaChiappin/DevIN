/**
 * Catálogo de jogos do DevIN.
 * Filtra botões já renderizados no HTML, sem acesso ao banco, sem cookies e
 * sem interferir na validação dos recordes. O botão aleatório escolhe apenas
 * jogos visíveis segundo a pesquisa/categoria aplicada pelo usuário.
 */
(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
    const library = document.querySelector('.portal-library'); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!library) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const search = library.querySelector('[data-arcade-search]'); // Declara variável JavaScript search para reutilizar valor ou resultado.
    const cards = Array.from(library.querySelectorAll('[data-launch-game]')); // Declara variável JavaScript cards para reutilizar valor ou resultado.
    const filters = Array.from(library.querySelectorAll('[data-arcade-filter]')); // Declara variável JavaScript filters para reutilizar valor ou resultado.
    const counter = library.querySelector('[data-arcade-count]'); // Declara variável JavaScript counter para reutilizar valor ou resultado.
    const empty = library.querySelector('[data-arcade-empty]'); // Declara variável JavaScript empty para reutilizar valor ou resultado.
    const random = library.querySelector('[data-random-game]'); // Declara variável JavaScript random para reutilizar valor ou resultado.
    let category = 'todos'; // Declara variável JavaScript category para reutilizar valor ou resultado.

    // Normalização local permite encontrar palavras com ou sem acentos.
    const normalize = (text) => String(text || '').normalize('NFD') // Declara variável JavaScript normalize para reutilizar valor ou resultado.
        .replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('pt-BR'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.

    function applyFilters() { // Declara função/método applyFilters, com seus parâmetros e comportamento.
        const query = normalize(search?.value.trim()); // Declara variável JavaScript query para reutilizar valor ou resultado.
        let visible = 0; // Declara variável JavaScript visible para reutilizar valor ou resultado.
        cards.forEach((card) => { // Continua expressão ou bloco pertencente a função applyFilters.
            const genre = card.dataset.genre || ''; // Declara variável JavaScript genre para reutilizar valor ou resultado.
            const words = normalize(card.textContent); // Declara variável JavaScript words para reutilizar valor ou resultado.
            const matchesGenre = category === 'todos' || genre === category; // Declara variável JavaScript matchesGenre para reutilizar valor ou resultado.
            const show = matchesGenre && (!query || words.includes(query)); // Declara variável JavaScript show para reutilizar valor ou resultado.
            card.hidden = !show; // Atribui propriedade, resultado ou associação de chave e valor.
            if (show) visible += 1; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (counter) counter.textContent = visible === 1 ? '1 jogo encontrado' : visible + ' jogos encontrados'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (empty) empty.hidden = visible !== 0; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (random) random.disabled = visible === 0; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    search?.addEventListener('input', applyFilters); // Registra callback para responder a uma interação ou evento do navegador.
    filters.forEach((filter) => filter.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        category = filter.dataset.arcadeFilter || 'todos'; // Atribui propriedade, resultado ou associação de chave e valor.
        filters.forEach((item) => { // Continua expressão ou bloco pertencente a função applyFilters.
            const selected = item === filter; // Declara variável JavaScript selected para reutilizar valor ou resultado.
            item.classList.toggle('is-selected', selected); // Continua expressão ou bloco pertencente a função applyFilters.
            item.setAttribute('aria-pressed', String(selected)); // Continua expressão ou bloco pertencente a função applyFilters.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        applyFilters(); // Continua expressão ou bloco pertencente a função applyFilters.
    })); // Finaliza expressão, lista, função ou bloco sintático.

    random?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        const options = cards.filter((card) => !card.hidden); // Declara variável JavaScript options para reutilizar valor ou resultado.
        if (!options.length) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const chosen = options[Math.floor(Math.random() * options.length)]; // Declara variável JavaScript chosen para reutilizar valor ou resultado.
        chosen.click(); // Continua expressão ou bloco pertencente a função applyFilters.
        chosen.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); // Continua expressão ou bloco pertencente a função applyFilters.
        const player = document.querySelector('.arcade-play-panel'); // Interage com a página, elementos visíveis ou eventos do navegador.
        if (window.matchMedia('(max-width: 980px)').matches) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            player?.scrollIntoView({ behavior: 'smooth', block: 'start' }); // Continua expressão ou bloco pertencente a função applyFilters.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Ao selecionar um jogo no celular, revelar imediatamente a prévia,
    // sem obrigar a rolar por todo o catálogo até encontrar o canvas.
    cards.forEach((card) => card.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (window.matchMedia('(max-width: 980px)').matches) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            document.querySelector('.arcade-play-panel')?.scrollIntoView({ // Interage com a página, elementos visíveis ou eventos do navegador.
                behavior: 'smooth', block: 'start' // Continua expressão ou bloco pertencente a função applyFilters.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    })); // Finaliza expressão, lista, função ou bloco sintático.
    applyFilters(); // Continua expressão ou bloco pertencente a função applyFilters.
})(); // Continua expressão ou bloco pertencente a função applyFilters.