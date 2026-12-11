/*
 * REVISÃO DETALHADA DEVIN — js/pacman.js
 * Finalidade: pacman.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(function () { // Define função anônima usada como operação ou callback.
    // Não inicializa o jogo em páginas que não possuem o tabuleiro correspondente.
    const board = document.querySelector("#pacman-board"); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!board) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    const scoreEl = document.querySelector("[data-score]"); // Interage com a página, elementos visíveis ou eventos do navegador.
    const levelEl = document.querySelector("[data-level]"); // Interage com a página, elementos visíveis ou eventos do navegador.
    const livesEl = document.querySelector("[data-lives]"); // Interage com a página, elementos visíveis ou eventos do navegador.
    const messageEl = document.querySelector("[data-message]"); // Interage com a página, elementos visíveis ou eventos do navegador.
    const restartButton = document.querySelector("[data-restart]"); // Interage com a página, elementos visíveis ou eventos do navegador.

    // Cada caractere do mapa representa parede, espaço, ponto, bônus ou posição inicial.
    const maps = [ // Declara variável JavaScript maps para reutilizar valor ou resultado.
        [ // Continua expressão ou bloco pertencente a função anônima.
            "#####################", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.........#.........#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.###.###.#.###.###.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#o###.###.#.###.###o#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#...................#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.###.#.#####.#.###.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.....#...#...#.....#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#####.### # ###.#####", // Declara ou continua um valor literal usado pela instrução em andamento.
            "    #.#       #.#    ", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#####.# ## ## #.#####", // Declara ou continua um valor literal usado pela instrução em andamento.
            "     .  #   #  .     ", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#####.# ##### #.#####", // Declara ou continua um valor literal usado pela instrução em andamento.
            "    #.#       #.#    ", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#####.# ##### #.#####", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.........#.........#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.###.###.#.###.###.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#o..#.....P.....#..o#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "###.#.#.#####.#.#.###", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.....#...#...#.....#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.#######.#.#######.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#...................#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#####################" // Declara ou continua um valor literal usado pela instrução em andamento.
        ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        [ // Continua expressão ou bloco pertencente a função anônima.
            "#####################", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#o......#...#......o#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.####.#.#.#.#.####.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#......#.#.#.#......#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "###.##.#.....#.##.###", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#...##.#######.##...#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.#...............#.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.#.##### # #####.#.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.#.#           #.#.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#...# ###   ### #...#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "###.# #       # #.###", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#...# ######### #...#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.#.#           #.#.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.#.##### # #####.#.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.#...............#.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#...##.#######.##...#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "###.##.#..P..#.##.###", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#......#.#.#.#......#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#.####.#.#.#.#.####.#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#o......#...#......o#", // Declara ou continua um valor literal usado pela instrução em andamento.
            "#####################" // Declara ou continua um valor literal usado pela instrução em andamento.
        ] // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    const directions = { // Declara variável JavaScript directions para reutilizar valor ou resultado.
        ArrowUp: { x: 0, y: -1, angle: -90 }, // Continua expressão ou bloco pertencente a função anônima.
        ArrowDown: { x: 0, y: 1, angle: 90 }, // Continua expressão ou bloco pertencente a função anônima.
        ArrowLeft: { x: -1, y: 0, angle: 180 }, // Continua expressão ou bloco pertencente a função anônima.
        ArrowRight: { x: 1, y: 0, angle: 0 } // Continua expressão ou bloco pertencente a função anônima.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    let level = 0; // Declara variável JavaScript level para reutilizar valor ou resultado.
    let score = 0; // Declara variável JavaScript score para reutilizar valor ou resultado.
    let lives = 3; // Declara variável JavaScript lives para reutilizar valor ou resultado.
    let grid = []; // Declara variável JavaScript grid para reutilizar valor ou resultado.
    let pellets = 0; // Declara variável JavaScript pellets para reutilizar valor ou resultado.
    let pacman = { x: 10, y: 16, dir: directions.ArrowLeft, next: directions.ArrowLeft }; // Declara variável JavaScript pacman para reutilizar valor ou resultado.
    let ghosts = []; // Declara variável JavaScript ghosts para reutilizar valor ou resultado.
    let tickId = null; // Declara variável JavaScript tickId para reutilizar valor ou resultado.
    let scaredUntil = 0; // Declara variável JavaScript scaredUntil para reutilizar valor ou resultado.
    let gameOver = false; // Declara variável JavaScript gameOver para reutilizar valor ou resultado.

    const cellSize = () => board.querySelector(".cell")?.offsetWidth || 24; // Declara variável JavaScript cellSize para reutilizar valor ou resultado.
    const offset = () => parseInt(getComputedStyle(board).paddingLeft, 10) || 0; // Declara variável JavaScript offset para reutilizar valor ou resultado.

    // Converte o mapa textual em células HTML e reposiciona jogador e fantasmas.
    // Detalhe DevIN: Método loadLevel: consulta e organiza dados sem presumir que o resultado seja único no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function loadLevel() { // Declara função/método loadLevel, com seus parâmetros e comportamento.
        grid = maps[level].map((row, y) => row.split("").map((tile, x) => { // Atribui propriedade, resultado ou associação de chave e valor.
            if (tile === "P") { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                pacman = { x, y, dir: directions.ArrowLeft, next: directions.ArrowLeft }; // Atribui propriedade, resultado ou associação de chave e valor.
                return "."; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            return tile; // Retorna ou produz resultado da função, conforme a expressão informada.
        })); // Finaliza expressão, lista, função ou bloco sintático.
        pellets = 0; // Atribui propriedade, resultado ou associação de chave e valor.
        board.innerHTML = ""; // Atribui propriedade, resultado ou associação de chave e valor.
        board.style.setProperty("--board-rows", grid.length); // Continua expressão ou bloco pertencente a função loadLevel.
        grid.forEach((row, y) => { // Continua expressão ou bloco pertencente a função loadLevel.
            row.forEach((tile, x) => { // Continua expressão ou bloco pertencente a função loadLevel.
                const cell = document.createElement("div"); // Interage com a página, elementos visíveis ou eventos do navegador.
                cell.className = "cell"; // Atribui propriedade, resultado ou associação de chave e valor.
                cell.dataset.x = x; // Atribui propriedade, resultado ou associação de chave e valor.
                cell.dataset.y = y; // Atribui propriedade, resultado ou associação de chave e valor.
                if (tile === "#") cell.classList.add("wall"); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                if (tile === ".") { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    cell.classList.add("pellet"); // Continua expressão ou bloco pertencente a função loadLevel.
                    pellets += 1; // Atribui propriedade, resultado ou associação de chave e valor.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if (tile === "o") { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    cell.classList.add("power"); // Continua expressão ou bloco pertencente a função loadLevel.
                    pellets += 1; // Atribui propriedade, resultado ou associação de chave e valor.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                board.appendChild(cell); // Continua expressão ou bloco pertencente a função loadLevel.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        board.appendChild(messageEl); // Continua expressão ou bloco pertencente a função loadLevel.

        const midY = Math.floor(grid.length / 2); // Declara variável JavaScript midY para reutilizar valor ou resultado.
        ghosts = [ // Atribui propriedade, resultado ou associação de chave e valor.
            { name: "blinky", x: 9, y: midY, startX: 9, startY: midY, dir: directions.ArrowLeft }, // Continua expressão ou bloco pertencente a função loadLevel.
            { name: "pinky", x: 10, y: midY, startX: 10, startY: midY, dir: directions.ArrowRight }, // Continua expressão ou bloco pertencente a função loadLevel.
            { name: "inky", x: 11, y: midY, startX: 11, startY: midY, dir: directions.ArrowUp }, // Continua expressão ou bloco pertencente a função loadLevel.
            { name: "clyde", x: 10, y: midY - 1, startX: 10, startY: midY - 1, dir: directions.ArrowDown } // Continua expressão ou bloco pertencente a função loadLevel.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
        createActors(); // Continua expressão ou bloco pertencente a função loadLevel.
        updateHud(); // Continua expressão ou bloco pertencente a função loadLevel.
        showMessage(""); // Continua expressão ou bloco pertencente a função loadLevel.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método createActors: cria registros após checagem da entrada no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function createActors() { // Declara função/método createActors, com seus parâmetros e comportamento.
        const pac = document.createElement("div"); // Interage com a página, elementos visíveis ou eventos do navegador.
        pac.className = "pacman"; // Atribui propriedade, resultado ou associação de chave e valor.
        pac.dataset.actor = "pacman"; // Atribui propriedade, resultado ou associação de chave e valor.
        board.appendChild(pac); // Continua expressão ou bloco pertencente a função createActors.
        ghosts.forEach((ghost) => { // Continua expressão ou bloco pertencente a função createActors.
            const el = document.createElement("div"); // Interage com a página, elementos visíveis ou eventos do navegador.
            el.className = `ghost ${ghost.name}`; // Atribui propriedade, resultado ou associação de chave e valor.
            el.dataset.actor = ghost.name; // Atribui propriedade, resultado ou associação de chave e valor.
            board.appendChild(el); // Continua expressão ou bloco pertencente a função createActors.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        positionActors(); // Continua expressão ou bloco pertencente a função createActors.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método canMove: verifica condições antes de liberar o próximo passo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function canMove(x, y) { // Declara função/método canMove, com seus parâmetros e comportamento.
        // Bloqueia linhas fora do mapa, mas permite que o jogador use o túnel e reapareça na outra lateral.
        if (y < 0 || y >= grid.length) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (x < 0 || x >= grid[y].length) return true; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return grid[y][x] !== "#"; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método wrap: encapsula uma responsabilidade reutilizável do módulo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function wrap(actor) { // Declara função/método wrap, com seus parâmetros e comportamento.
        if (actor.x < 0) actor.x = grid[0].length - 1; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (actor.x >= grid[0].length) actor.x = 0; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Aplica a direção solicitada quando possível, coleta itens e atualiza a pontuação.
    // Detalhe DevIN: Método movePacman: encapsula uma responsabilidade reutilizável do módulo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function movePacman() { // Declara função/método movePacman, com seus parâmetros e comportamento.
        if (canMove(pacman.x + pacman.next.x, pacman.y + pacman.next.y)) pacman.dir = pacman.next; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (canMove(pacman.x + pacman.dir.x, pacman.y + pacman.dir.y)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            pacman.x += pacman.dir.x; // Atribui propriedade, resultado ou associação de chave e valor.
            pacman.y += pacman.dir.y; // Atribui propriedade, resultado ou associação de chave e valor.
            wrap(pacman); // Continua expressão ou bloco pertencente a função movePacman.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // A célula é limpa após a coleta para que o mesmo ponto não some novamente à pontuação.
        const tile = grid[pacman.y][pacman.x]; // Declara variável JavaScript tile para reutilizar valor ou resultado.
        if (tile === "." || tile === "o") { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            score += tile === "o" ? 50 : 10; // Atribui propriedade, resultado ou associação de chave e valor.
            pellets -= 1; // Continua expressão ou bloco pertencente a função movePacman.
            if (tile === "o") scaredUntil = Date.now() + 6500; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            grid[pacman.y][pacman.x] = " "; // Atribui propriedade, resultado ou associação de chave e valor.
            board.querySelector(`[data-x="${pacman.x}"][data-y="${pacman.y}"]`)?.classList.remove("pellet", "power"); // Continua expressão ou bloco pertencente a função movePacman.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (pellets <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            level = (level + 1) % maps.length; // Atribui propriedade, resultado ou associação de chave e valor.
            score += 500; // Atribui propriedade, resultado ou associação de chave e valor.
            loadLevel(); // Continua expressão ou bloco pertencente a função movePacman.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método moveGhost: encapsula uma responsabilidade reutilizável do módulo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function moveGhost(ghost) { // Declara função/método moveGhost, com seus parâmetros e comportamento.
        const scared = Date.now() < scaredUntil; // Declara variável JavaScript scared para reutilizar valor ou resultado.
        const options = Object.values(directions).filter((dir) => canMove(ghost.x + dir.x, ghost.y + dir.y)); // Declara variável JavaScript options para reutilizar valor ou resultado.
        let best = options[0] || ghost.dir; // Declara variável JavaScript best para reutilizar valor ou resultado.
        let bestScore = scared ? -Infinity : Infinity; // Declara variável JavaScript bestScore para reutilizar valor ou resultado.

        options.forEach((dir) => { // Continua expressão ou bloco pertencente a função moveGhost.
            const nx = ghost.x + dir.x; // Declara variável JavaScript nx para reutilizar valor ou resultado.
            const ny = ghost.y + dir.y; // Declara variável JavaScript ny para reutilizar valor ou resultado.
            const dist = Math.abs(nx - pacman.x) + Math.abs(ny - pacman.y); // Declara variável JavaScript dist para reutilizar valor ou resultado.
            const rank = scared ? dist + Math.random() * 2 : dist - Math.random() * 2; // Declara variável JavaScript rank para reutilizar valor ou resultado.
            if ((scared && rank > bestScore) || (!scared && rank < bestScore)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                bestScore = rank; // Atribui propriedade, resultado ou associação de chave e valor.
                best = dir; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        ghost.dir = best; // Atribui propriedade, resultado ou associação de chave e valor.
        ghost.x += best.x; // Atribui propriedade, resultado ou associação de chave e valor.
        ghost.y += best.y; // Atribui propriedade, resultado ou associação de chave e valor.
        wrap(ghost); // Continua expressão ou bloco pertencente a função moveGhost.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método collisions: encapsula uma responsabilidade reutilizável do módulo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function collisions() { // Declara função/método collisions, com seus parâmetros e comportamento.
        ghosts.forEach((ghost) => { // Continua expressão ou bloco pertencente a função collisions.
            if (ghost.x !== pacman.x || ghost.y !== pacman.y) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (Date.now() < scaredUntil) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                score += 200; // Atribui propriedade, resultado ou associação de chave e valor.
                ghost.x = ghost.startX; // Atribui propriedade, resultado ou associação de chave e valor.
                ghost.y = ghost.startY; // Atribui propriedade, resultado ou associação de chave e valor.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            lives -= 1; // Continua expressão ou bloco pertencente a função collisions.
            if (lives <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                gameOver = true; // Atribui propriedade, resultado ou associação de chave e valor.
                showMessage("Fim de jogo"); // Continua expressão ou bloco pertencente a função collisions.
                clearInterval(tickId); // Continua expressão ou bloco pertencente a função collisions.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            pacman.x = 10; // Atribui propriedade, resultado ou associação de chave e valor.
            pacman.y = 16; // Atribui propriedade, resultado ou associação de chave e valor.
            showMessage("Cuidado!"); // Continua expressão ou bloco pertencente a função collisions.
            setTimeout(() => showMessage(""), 900); // Continua expressão ou bloco pertencente a função collisions.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método positionActors: encapsula uma responsabilidade reutilizável do módulo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function positionActors() { // Declara função/método positionActors, com seus parâmetros e comportamento.
        const size = cellSize(); // Declara variável JavaScript size para reutilizar valor ou resultado.
        const pad = offset(); // Declara variável JavaScript pad para reutilizar valor ou resultado.
        const place = (el, actor, angle) => { // Declara variável JavaScript place para reutilizar valor ou resultado.
            if (!el) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            el.style.transform = `translate(${pad + actor.x * size + 2}px, ${pad + actor.y * size + 2}px) rotate(${angle || 0}deg)`; // Atribui propriedade, resultado ou associação de chave e valor.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        place(board.querySelector('[data-actor="pacman"]'), pacman, pacman.dir.angle); // Continua expressão ou bloco pertencente a função positionActors.
        ghosts.forEach((ghost) => { // Continua expressão ou bloco pertencente a função positionActors.
            const el = board.querySelector(`[data-actor="${ghost.name}"]`); // Declara variável JavaScript el para reutilizar valor ou resultado.
            el?.classList.toggle("scared", Date.now() < scaredUntil); // Continua expressão ou bloco pertencente a função positionActors.
            place(el, ghost, 0); // Continua expressão ou bloco pertencente a função positionActors.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método updateHud: modifica apenas os dados previstos pela operação no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function updateHud() { // Declara função/método updateHud, com seus parâmetros e comportamento.
        scoreEl.textContent = score; // Atribui propriedade, resultado ou associação de chave e valor.
        levelEl.textContent = level + 1; // Atribui propriedade, resultado ou associação de chave e valor.
        livesEl.textContent = lives; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método showMessage: encapsula uma responsabilidade reutilizável do módulo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function showMessage(text) { // Declara função/método showMessage, com seus parâmetros e comportamento.
        messageEl.textContent = text; // Atribui propriedade, resultado ou associação de chave e valor.
        messageEl.style.display = text ? "block" : "none"; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método tick: encapsula uma responsabilidade reutilizável do módulo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function tick() { // Declara função/método tick, com seus parâmetros e comportamento.
        if (gameOver) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        movePacman(); // Continua expressão ou bloco pertencente a função tick.
        ghosts.forEach(moveGhost); // Continua expressão ou bloco pertencente a função tick.
        collisions(); // Continua expressão ou bloco pertencente a função tick.
        positionActors(); // Continua expressão ou bloco pertencente a função tick.
        updateHud(); // Continua expressão ou bloco pertencente a função tick.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método restart: encapsula uma responsabilidade reutilizável do módulo no contexto de pacman. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function restart() { // Declara função/método restart, com seus parâmetros e comportamento.
        clearInterval(tickId); // Continua expressão ou bloco pertencente a função restart.
        level = 0; // Atribui propriedade, resultado ou associação de chave e valor.
        score = 0; // Atribui propriedade, resultado ou associação de chave e valor.
        lives = 3; // Atribui propriedade, resultado ou associação de chave e valor.
        gameOver = false; // Atribui propriedade, resultado ou associação de chave e valor.
        scaredUntil = 0; // Atribui propriedade, resultado ou associação de chave e valor.
        loadLevel(); // Continua expressão ou bloco pertencente a função restart.
        tickId = setInterval(tick, 150); // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.addEventListener("keydown", (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!directions[event.key]) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        event.preventDefault(); // Continua expressão ou bloco pertencente a função restart.
        pacman.next = directions[event.key]; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    restartButton?.addEventListener("click", restart); // Registra callback para responder a uma interação ou evento do navegador.
    window.addEventListener("resize", positionActors); // Registra callback para responder a uma interação ou evento do navegador.
    restart(); // Continua expressão ou bloco pertencente a função restart.
})(); // Continua expressão ou bloco pertencente a função restart.
