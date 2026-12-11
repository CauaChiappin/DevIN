/*
 * REVISÃO DETALHADA DEVIN — js/doom.js
 * Finalidade: doom.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(function () { // Define função anônima usada como operação ou callback.
  'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

  const canvas = document.querySelector('[data-doom-canvas], #doom-canvas'); // Interage com a página, elementos visíveis ou eventos do navegador.
  // O jogo só cria controles e loop de desenho se o canvas estiver presente.
  if (!canvas) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

  const context = canvas.getContext('2d'); // Declara variável JavaScript context para reutilizar valor ou resultado.
  const healthOutput = document.querySelector('[data-doom-health]'); // Interage com a página, elementos visíveis ou eventos do navegador.
  const scoreOutput = document.querySelector('[data-doom-score]'); // Interage com a página, elementos visíveis ou eventos do navegador.
  const enemiesOutput = document.querySelector('[data-doom-enemies]'); // Interage com a página, elementos visíveis ou eventos do navegador.
  const message = document.querySelector('[data-doom-message]'); // Interage com a página, elementos visíveis ou eventos do navegador.
  const restartButton = document.querySelector('[data-doom-restart]'); // Interage com a página, elementos visíveis ou eventos do navegador.

  const map = [ // Declara variável JavaScript map para reutilizar valor ou resultado.
    '############', // Declara ou continua um valor literal usado pela instrução em andamento.
    '#..........#', // Declara ou continua um valor literal usado pela instrução em andamento.
    '#.##.###...#', // Declara ou continua um valor literal usado pela instrução em andamento.
    '#....#.....#', // Declara ou continua um valor literal usado pela instrução em andamento.
    '#.##.#.###.#', // Declara ou continua um valor literal usado pela instrução em andamento.
    '#....#.....#', // Declara ou continua um valor literal usado pela instrução em andamento.
    '#.####.##..#', // Declara ou continua um valor literal usado pela instrução em andamento.
    '#..........#', // Declara ou continua um valor literal usado pela instrução em andamento.
    '############' // Declara ou continua um valor literal usado pela instrução em andamento.
  ]; // Finaliza expressão, lista, função ou bloco sintático.
  const mapHeight = map.length; // Declara variável JavaScript mapHeight para reutilizar valor ou resultado.
  const mapWidth = map[0].length; // Declara variável JavaScript mapWidth para reutilizar valor ou resultado.
  const keys = new Set(); // Declara variável JavaScript keys para reutilizar valor ou resultado.
  const colors = ['#ef4444', '#22d3ee', '#f472b6', '#a3e635', '#fb923c']; // Declara variável JavaScript colors para reutilizar valor ou resultado.
  let player; // Declara variável JavaScript player para reutilizar valor ou resultado.
  let enemies; // Declara variável JavaScript enemies para reutilizar valor ou resultado.
  let shots; // Declara variável JavaScript shots para reutilizar valor ou resultado.
  let score; // Declara variável JavaScript score para reutilizar valor ou resultado.
  let gameState; // Declara variável JavaScript gameState para reutilizar valor ou resultado.
  let lastTime = 0; // Declara variável JavaScript lastTime para reutilizar valor ou resultado.
  let fireCooldown = 0; // Declara variável JavaScript fireCooldown para reutilizar valor ou resultado.
  let damageCooldown = 0; // Declara variável JavaScript damageCooldown para reutilizar valor ou resultado.

  // Reinicia jogador, inimigos, projéteis e indicadores para iniciar uma partida limpa.
  // Detalhe DevIN: Método resetGame: encapsula uma responsabilidade reutilizável do módulo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function resetGame() { // Declara função/método resetGame, com seus parâmetros e comportamento.
    player = { x: 2.5, y: 1.5, angle: 0, health: 100 }; // Atribui propriedade, resultado ou associação de chave e valor.
    enemies = [ // Atribui propriedade, resultado ou associação de chave e valor.
      { x: 9.5, y: 1.5, color: colors[0], health: 1 }, // Continua expressão ou bloco pertencente a função resetGame.
      { x: 4.5, y: 3.5, color: colors[1], health: 1 }, // Continua expressão ou bloco pertencente a função resetGame.
      { x: 9.5, y: 3.5, color: colors[2], health: 1 }, // Continua expressão ou bloco pertencente a função resetGame.
      { x: 2.5, y: 7.5, color: colors[3], health: 1 }, // Continua expressão ou bloco pertencente a função resetGame.
      { x: 9.5, y: 7.5, color: colors[4], health: 1 } // Continua expressão ou bloco pertencente a função resetGame.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
    shots = []; // Atribui propriedade, resultado ou associação de chave e valor.
    score = 0; // Atribui propriedade, resultado ou associação de chave e valor.
    gameState = 'playing'; // Atribui propriedade, resultado ou associação de chave e valor.
    fireCooldown = 0; // Atribui propriedade, resultado ou associação de chave e valor.
    damageCooldown = 0; // Atribui propriedade, resultado ou associação de chave e valor.
    setMessage(''); // Continua expressão ou bloco pertencente a função resetGame.
    updateHud(); // Continua expressão ou bloco pertencente a função resetGame.
    canvas.focus(); // Continua expressão ou bloco pertencente a função resetGame.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método setMessage: encapsula uma responsabilidade reutilizável do módulo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function setMessage(text) { // Declara função/método setMessage, com seus parâmetros e comportamento.
    if (!message) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    message.textContent = text; // Atribui propriedade, resultado ou associação de chave e valor.
    message.hidden = text === ''; // Atribui propriedade, resultado ou associação de chave e valor.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método updateHud: modifica apenas os dados previstos pela operação no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function updateHud() { // Declara função/método updateHud, com seus parâmetros e comportamento.
    if (healthOutput) healthOutput.textContent = String(Math.max(0, Math.ceil(player.health))); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (scoreOutput) scoreOutput.textContent = String(score); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (enemiesOutput) enemiesOutput.textContent = String(enemies.length); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Converte coordenadas do jogo em célula do mapa e trata bordas como parede.
  // Detalhe DevIN: Método isWall: verifica condições antes de liberar o próximo passo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function isWall(x, y) { // Declara função/método isWall, com seus parâmetros e comportamento.
    const column = Math.floor(x); // Declara variável JavaScript column para reutilizar valor ou resultado.
    const row = Math.floor(y); // Declara variável JavaScript row para reutilizar valor ou resultado.
    return row < 0 || row >= mapHeight || column < 0 || column >= mapWidth || map[row][column] === '#'; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método canMove: verifica condições antes de liberar o próximo passo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function canMove(x, y, radius) { // Declara função/método canMove, com seus parâmetros e comportamento.
    // Testa os quatro cantos do corpo para evitar atravessar paredes ao mover-se na diagonal.
    return !isWall(x - radius, y - radius) && !isWall(x + radius, y - radius) // Retorna ou produz resultado da função, conforme a expressão informada.
      && !isWall(x - radius, y + radius) && !isWall(x + radius, y + radius); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método moveEntity: encapsula uma responsabilidade reutilizável do módulo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function moveEntity(entity, dx, dy, radius) { // Declara função/método moveEntity, com seus parâmetros e comportamento.
    // Resolve os eixos separadamente e permite deslizar pela parede quando apenas um eixo está bloqueado.
    if (canMove(entity.x + dx, entity.y, radius)) entity.x += dx; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (canMove(entity.x, entity.y + dy, radius)) entity.y += dy; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método pressed: encapsula uma responsabilidade reutilizável do módulo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function pressed(...names) { // Declara função/método pressed, com seus parâmetros e comportamento.
    return names.some((name) => keys.has(name)); // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Atualiza movimento e colisões usando delta em segundos, independente da taxa de quadros.
  // Detalhe DevIN: Método update: modifica apenas os dados previstos pela operação no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function update(delta) { // Declara função/método update, com seus parâmetros e comportamento.
    if (gameState !== 'playing') return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    const moveX = (pressed('ArrowRight', 'd') ? 1 : 0) - (pressed('ArrowLeft', 'a') ? 1 : 0); // Declara variável JavaScript moveX para reutilizar valor ou resultado.
    const moveY = (pressed('ArrowDown', 's') ? 1 : 0) - (pressed('ArrowUp', 'w') ? 1 : 0); // Declara variável JavaScript moveY para reutilizar valor ou resultado.
    const magnitude = Math.hypot(moveX, moveY) || 1; // Declara variável JavaScript magnitude para reutilizar valor ou resultado.
    const speed = 3 * delta; // Declara variável JavaScript speed para reutilizar valor ou resultado.
    moveEntity(player, (moveX / magnitude) * speed, (moveY / magnitude) * speed, 0.22); // Continua expressão ou bloco pertencente a função update.
    if (moveX || moveY) player.angle = Math.atan2(moveY, moveX); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    fireCooldown -= delta; // Continua expressão ou bloco pertencente a função update.
    damageCooldown -= delta; // Continua expressão ou bloco pertencente a função update.
    if (pressed(' ', 'Space') && fireCooldown <= 0) fire(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    // Projéteis expiram ao bater em parede ou inimigo; um acerto também atualiza a pontuação.
    shots.forEach((shot) => { // Continua expressão ou bloco pertencente a função update.
      shot.x += shot.vx * delta; // Atribui propriedade, resultado ou associação de chave e valor.
      shot.y += shot.vy * delta; // Atribui propriedade, resultado ou associação de chave e valor.
      shot.ttl -= delta; // Continua expressão ou bloco pertencente a função update.
      if (isWall(shot.x, shot.y)) shot.ttl = 0; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      enemies.forEach((enemy) => { // Continua expressão ou bloco pertencente a função update.
        if (enemy.health > 0 && Math.hypot(enemy.x - shot.x, enemy.y - shot.y) < 0.35) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          enemy.health = 0; // Atribui propriedade, resultado ou associação de chave e valor.
          shot.ttl = 0; // Atribui propriedade, resultado ou associação de chave e valor.
          score += 100; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    shots = shots.filter((shot) => shot.ttl > 0); // Atribui propriedade, resultado ou associação de chave e valor.
    enemies = enemies.filter((enemy) => enemy.health > 0); // Atribui propriedade, resultado ou associação de chave e valor.

    enemies.forEach((enemy) => { // Continua expressão ou bloco pertencente a função update.
      const dx = player.x - enemy.x; // Declara variável JavaScript dx para reutilizar valor ou resultado.
      const dy = player.y - enemy.y; // Declara variável JavaScript dy para reutilizar valor ou resultado.
      const distance = Math.hypot(dx, dy) || 1; // Declara variável JavaScript distance para reutilizar valor ou resultado.
      if (distance > 0.55) moveEntity(enemy, (dx / distance) * 0.8 * delta, (dy / distance) * 0.8 * delta, 0.2); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (distance < 0.65 && damageCooldown <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        player.health -= 10; // Continua expressão ou bloco pertencente a função update.
        damageCooldown = 0.5; // Atribui propriedade, resultado ou associação de chave e valor.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (player.health <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      gameState = 'lost'; // Atribui propriedade, resultado ou associação de chave e valor.
      setMessage('DERROTA - pressione Reiniciar'); // Continua expressão ou bloco pertencente a função update.
    } else if (enemies.length === 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      gameState = 'won'; // Atribui propriedade, resultado ou associação de chave e valor.
      score += 250; // Atribui propriedade, resultado ou associação de chave e valor.
      setMessage('AREA LIMPA - pressione Reiniciar'); // Continua expressão ou bloco pertencente a função update.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    updateHud(); // Continua expressão ou bloco pertencente a função update.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método fire: encapsula uma responsabilidade reutilizável do módulo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function fire() { // Declara função/método fire, com seus parâmetros e comportamento.
    fireCooldown = 0.24; // Atribui propriedade, resultado ou associação de chave e valor.
    shots.push({ // Continua expressão ou bloco pertencente a função fire.
      x: player.x + Math.cos(player.angle) * 0.35, // Continua expressão ou bloco pertencente a função fire.
      y: player.y + Math.sin(player.angle) * 0.35, // Continua expressão ou bloco pertencente a função fire.
      vx: Math.cos(player.angle) * 8, // Continua expressão ou bloco pertencente a função fire.
      vy: Math.sin(player.angle) * 8, // Continua expressão ou bloco pertencente a função fire.
      ttl: 1.2 // Continua expressão ou bloco pertencente a função fire.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método resizeCanvas: encapsula uma responsabilidade reutilizável do módulo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function resizeCanvas() { // Declara função/método resizeCanvas, com seus parâmetros e comportamento.
    const bounds = canvas.getBoundingClientRect(); // Declara variável JavaScript bounds para reutilizar valor ou resultado.
    const ratio = window.devicePixelRatio || 1; // Interage com a página, elementos visíveis ou eventos do navegador.
    const width = Math.max(1, Math.floor(bounds.width * ratio)); // Declara variável JavaScript width para reutilizar valor ou resultado.
    const height = Math.max(1, Math.floor(bounds.height * ratio)); // Declara variável JavaScript height para reutilizar valor ou resultado.
    if (canvas.width !== width || canvas.height !== height) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      canvas.width = width; // Atribui propriedade, resultado ou associação de chave e valor.
      canvas.height = height; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    context.setTransform(ratio, 0, 0, ratio, 0, 0); // Continua expressão ou bloco pertencente a função resizeCanvas.
    return { width: bounds.width, height: bounds.height }; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método render: transforma ou normaliza dados para o formato esperado no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function render() { // Declara função/método render, com seus parâmetros e comportamento.
    const size = resizeCanvas(); // Declara variável JavaScript size para reutilizar valor ou resultado.
    const cell = Math.min(size.width / mapWidth, size.height / mapHeight); // Declara variável JavaScript cell para reutilizar valor ou resultado.
    const offsetX = (size.width - mapWidth * cell) / 2; // Declara variável JavaScript offsetX para reutilizar valor ou resultado.
    const offsetY = (size.height - mapHeight * cell) / 2; // Declara variável JavaScript offsetY para reutilizar valor ou resultado.

    context.clearRect(0, 0, size.width, size.height); // Continua expressão ou bloco pertencente a função render.
    context.fillStyle = '#05070d'; // Atribui propriedade, resultado ou associação de chave e valor.
    context.fillRect(0, 0, size.width, size.height); // Continua expressão ou bloco pertencente a função render.
    context.fillStyle = '#101827'; // Atribui propriedade, resultado ou associação de chave e valor.
    context.fillRect(offsetX, offsetY, mapWidth * cell, mapHeight * cell); // Continua expressão ou bloco pertencente a função render.

    map.forEach((row, y) => row.split('').forEach((tile, x) => { // Continua expressão ou bloco pertencente a função render.
      const px = offsetX + x * cell; // Declara variável JavaScript px para reutilizar valor ou resultado.
      const py = offsetY + y * cell; // Declara variável JavaScript py para reutilizar valor ou resultado.
      if (tile === '#') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        context.fillStyle = '#27364d'; // Atribui propriedade, resultado ou associação de chave e valor.
        context.fillRect(px + 1, py + 1, cell - 2, cell - 2); // Continua expressão ou bloco pertencente a função render.
        context.strokeStyle = '#526782'; // Atribui propriedade, resultado ou associação de chave e valor.
        context.strokeRect(px + 1.5, py + 1.5, cell - 3, cell - 3); // Continua expressão ou bloco pertencente a função render.
      } else { // Define ramo alternativo para condição anterior.
        context.strokeStyle = 'rgba(148, 163, 184, .08)'; // Atribui propriedade, resultado ou associação de chave e valor.
        context.strokeRect(px, py, cell, cell); // Continua expressão ou bloco pertencente a função render.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    })); // Finaliza expressão, lista, função ou bloco sintático.

    const point = (x, y) => ({ x: offsetX + x * cell, y: offsetY + y * cell }); // Declara variável JavaScript point para reutilizar valor ou resultado.
    shots.forEach((shot) => { // Continua expressão ou bloco pertencente a função render.
      const shotPoint = point(shot.x, shot.y); // Declara variável JavaScript shotPoint para reutilizar valor ou resultado.
      context.fillStyle = '#fde047'; // Atribui propriedade, resultado ou associação de chave e valor.
      context.beginPath(); // Continua expressão ou bloco pertencente a função render.
      context.arc(shotPoint.x, shotPoint.y, Math.max(2, cell * 0.08), 0, Math.PI * 2); // Continua expressão ou bloco pertencente a função render.
      context.fill(); // Continua expressão ou bloco pertencente a função render.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    enemies.forEach((enemy) => { // Continua expressão ou bloco pertencente a função render.
      const enemyPoint = point(enemy.x, enemy.y); // Declara variável JavaScript enemyPoint para reutilizar valor ou resultado.
      const radius = cell * 0.27; // Declara variável JavaScript radius para reutilizar valor ou resultado.
      context.fillStyle = enemy.color; // Atribui propriedade, resultado ou associação de chave e valor.
      context.beginPath(); // Continua expressão ou bloco pertencente a função render.
      context.arc(enemyPoint.x, enemyPoint.y, radius, 0, Math.PI * 2); // Continua expressão ou bloco pertencente a função render.
      context.fill(); // Continua expressão ou bloco pertencente a função render.
      context.fillStyle = '#111827'; // Atribui propriedade, resultado ou associação de chave e valor.
      context.beginPath(); // Continua expressão ou bloco pertencente a função render.
      context.arc(enemyPoint.x - radius * 0.35, enemyPoint.y - radius * 0.12, radius * 0.14, 0, Math.PI * 2); // Continua expressão ou bloco pertencente a função render.
      context.arc(enemyPoint.x + radius * 0.35, enemyPoint.y - radius * 0.12, radius * 0.14, 0, Math.PI * 2); // Continua expressão ou bloco pertencente a função render.
      context.fill(); // Continua expressão ou bloco pertencente a função render.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const playerPoint = point(player.x, player.y); // Declara variável JavaScript playerPoint para reutilizar valor ou resultado.
    context.save(); // Continua expressão ou bloco pertencente a função render.
    context.translate(playerPoint.x, playerPoint.y); // Continua expressão ou bloco pertencente a função render.
    context.rotate(player.angle); // Continua expressão ou bloco pertencente a função render.
    context.fillStyle = '#facc15'; // Atribui propriedade, resultado ou associação de chave e valor.
    context.beginPath(); // Continua expressão ou bloco pertencente a função render.
    context.moveTo(cell * 0.36, 0); // Continua expressão ou bloco pertencente a função render.
    context.lineTo(-cell * 0.26, -cell * 0.28); // Continua expressão ou bloco pertencente a função render.
    context.lineTo(-cell * 0.26, cell * 0.28); // Continua expressão ou bloco pertencente a função render.
    context.closePath(); // Continua expressão ou bloco pertencente a função render.
    context.fill(); // Continua expressão ou bloco pertencente a função render.
    context.restore(); // Continua expressão ou bloco pertencente a função render.

    context.strokeStyle = 'rgba(255, 255, 255, .7)'; // Atribui propriedade, resultado ou associação de chave e valor.
    context.beginPath(); // Continua expressão ou bloco pertencente a função render.
    context.moveTo(size.width / 2 - 8, size.height / 2); // Continua expressão ou bloco pertencente a função render.
    context.lineTo(size.width / 2 + 8, size.height / 2); // Continua expressão ou bloco pertencente a função render.
    context.moveTo(size.width / 2, size.height / 2 - 8); // Continua expressão ou bloco pertencente a função render.
    context.lineTo(size.width / 2, size.height / 2 + 8); // Continua expressão ou bloco pertencente a função render.
    context.stroke(); // Continua expressão ou bloco pertencente a função render.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Método frame: encapsula uma responsabilidade reutilizável do módulo no contexto de doom. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function frame(time) { // Declara função/método frame, com seus parâmetros e comportamento.
    const delta = Math.min((time - lastTime) / 1000 || 0, 0.05); // Declara variável JavaScript delta para reutilizar valor ou resultado.
    lastTime = time; // Atribui propriedade, resultado ou associação de chave e valor.
    update(delta); // Continua expressão ou bloco pertencente a função frame.
    render(); // Continua expressão ou bloco pertencente a função frame.
    window.requestAnimationFrame(frame); // Interage com a página, elementos visíveis ou eventos do navegador.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  window.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    if (['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight', ' ', 'Space'].includes(event.key)) event.preventDefault(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    keys.add(event.key); // Continua expressão ou bloco pertencente a função frame.
    canvas.focus(); // Continua expressão ou bloco pertencente a função frame.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  window.addEventListener('keyup', (event) => keys.delete(event.key)); // Registra callback para responder a uma interação ou evento do navegador.
  canvas.addEventListener('click', () => canvas.focus()); // Registra callback para responder a uma interação ou evento do navegador.
  window.addEventListener('resize', render); // Registra callback para responder a uma interação ou evento do navegador.
  if (restartButton) restartButton.addEventListener('click', resetGame); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

  resetGame(); // Continua expressão ou bloco pertencente a função frame.
  window.requestAnimationFrame(frame); // Interage com a página, elementos visíveis ou eventos do navegador.
}()); // Continua expressão ou bloco pertencente a função frame.
