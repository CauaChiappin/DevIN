/*
 * REVISÃO DETALHADA DEVIN — js/jarvis-admin.js
 * Finalidade: tratar comandos do JARVIS e apresentar confirmações.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

/* JARVIS Admin — widgets e dados de rede são renderizados apenas com textContent. */
(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
  const root = document.getElementById('jarvisAdmin'); // Interage com a página, elementos visíveis ou eventos do navegador.
  if (!root) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
  const $ = (selector) => root.querySelector(selector); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const panel = $('#jarvisAdminPanel'); // Declara variável JavaScript panel para reutilizar valor ou resultado.
  const launcher = $('[data-jarvis-toggle]'); // Declara variável JavaScript launcher para reutilizar valor ou resultado.
  const input = $('[data-jarvis-input]'); // Declara variável JavaScript input para reutilizar valor ou resultado.
  const messages = $('[data-jarvis-messages]'); // Declara variável JavaScript messages para reutilizar valor ou resultado.
  const status = $('[data-jarvis-status]'); // Declara variável JavaScript status para reutilizar valor ou resultado.
  const taskStatus = $('[data-jarvis-task-status]'); // Declara variável JavaScript taskStatus para reutilizar valor ou resultado.
  const send = $('[data-jarvis-send]'); // Declara variável JavaScript send para reutilizar valor ou resultado.
  const conversationSelect = $('[data-jarvis-conversation]'); // Declara variável JavaScript conversationSelect para reutilizar valor ou resultado.
  const taskList = $('[data-jarvis-tasks-list]'); // Declara variável JavaScript taskList para reutilizar valor ou resultado.
  let conversationId = null; // Declara variável JavaScript conversationId para reutilizar valor ou resultado.
  let historyRestored = false; // Restaura o último chat salvo uma única vez por abertura de página.
  let localCaseLog = null; // Fila de mensagens locais associadas à conversa atualmente aberta.
  let busy = false; // Declara variável JavaScript busy para reutilizar valor ou resultado.
  let activeTab = 'chat'; // Declara variável JavaScript activeTab para reutilizar valor ou resultado.
  let searchTimer = null; // Declara variável JavaScript searchTimer para reutilizar valor ou resultado.
  let conversationSearchVersion = 0; // Declara variável JavaScript searchTimer para reutilizar valor ou resultado.

  // Persistência local: salva apenas lado e altura proporcional, nunca credenciais.
  const docking = window.DevInJarvisDock; // Interage com a página, elementos visíveis ou eventos do navegador.
  const dockStorageKey = 'devin:jarvisdevin:dock:v1'; // Declara variável JavaScript dockStorageKey para reutilizar valor ou resultado.
  let savedDock = null; // Declara variável JavaScript savedDock para reutilizar valor ou resultado.
  let dockSide = 'left'; // Declara variável JavaScript dockSide para reutilizar valor ou resultado.
  let pointerDrag = null; // Declara variável JavaScript pointerDrag para reutilizar valor ou resultado.
  let suppressDragClick = false; // Declara variável JavaScript suppressDragClick para reutilizar valor ou resultado.
  try { // Inicia bloco de operação com tratamento de possíveis falhas.
    const stored = JSON.parse(window.localStorage.getItem(dockStorageKey) || 'null'); // Converte dados entre estrutura interna e representação JSON.
    if (stored && ['left', 'right'].includes(stored.side) && Number.isFinite(stored.yRatio)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      savedDock = {side: stored.side, yRatio: stored.yRatio}; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } catch (_) { // Captura exceção ou erro para tratar a falha de execução.
    // Navegação anônima/bloqueio de armazenamento: apenas não persiste.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  function positionPanelNearLauncher() { // Declara função/método positionPanelNearLauncher, com seus parâmetros e comportamento.
    if (panel.hidden) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (window.matchMedia('(max-width:600px)').matches) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      panel.style.position = ''; // Atribui propriedade, resultado ou associação de chave e valor.
      panel.style.left = ''; // Atribui propriedade, resultado ou associação de chave e valor.
      panel.style.top = ''; // Atribui propriedade, resultado ou associação de chave e valor.
      panel.style.right = ''; // Atribui propriedade, resultado ou associação de chave e valor.
      panel.style.bottom = ''; // Atribui propriedade, resultado ou associação de chave e valor.
      return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    panel.style.position = 'fixed'; // Atribui propriedade, resultado ou associação de chave e valor.
    panel.style.right = 'auto'; // Atribui propriedade, resultado ou associação de chave e valor.
    panel.style.bottom = 'auto'; // Atribui propriedade, resultado ou associação de chave e valor.
    const rect = launcher.getBoundingClientRect(); // Declara variável JavaScript rect para reutilizar valor ou resultado.
    const width = panel.getBoundingClientRect().width; // Declara variável JavaScript width para reutilizar valor ou resultado.
    const height = panel.getBoundingClientRect().height; // Declara variável JavaScript height para reutilizar valor ou resultado.
    const limitX = Math.max(12, window.innerWidth - width - 12); // Interage com a página, elementos visíveis ou eventos do navegador.
    const limitY = Math.max(12, window.innerHeight - height - 12); // Interage com a página, elementos visíveis ou eventos do navegador.
    const desiredX = dockSide === 'right' ? rect.right - width : rect.left; // Declara variável JavaScript desiredX para reutilizar valor ou resultado.
    let desiredY = rect.top - height - 10; // Declara variável JavaScript desiredY para reutilizar valor ou resultado.
    if (desiredY < 12) desiredY = rect.bottom + 10; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    panel.style.left = Math.round(Math.max(12, Math.min(limitX, desiredX))) + 'px'; // Atribui propriedade, resultado ou associação de chave e valor.
    panel.style.top = Math.round(Math.max(12, Math.min(limitY, desiredY))) + 'px'; // Atribui propriedade, resultado ou associação de chave e valor.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  function placeLauncher(position) { // Declara função/método placeLauncher, com seus parâmetros e comportamento.
    dockSide = position.side; // Atribui propriedade, resultado ou associação de chave e valor.
    root.dataset.dockSide = dockSide; // Atribui propriedade, resultado ou associação de chave e valor.
    root.style.left = Math.round(position.left) + 'px'; // Atribui propriedade, resultado ou associação de chave e valor.
    root.style.top = Math.round(position.top) + 'px'; // Atribui propriedade, resultado ou associação de chave e valor.
    root.style.right = 'auto'; // Atribui propriedade, resultado ou associação de chave e valor.
    root.style.bottom = 'auto'; // Atribui propriedade, resultado ou associação de chave e valor.
    positionPanelNearLauncher(); // Continua expressão ou bloco pertencente a função placeLauncher.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  function restoreLauncher() { // Declara função/método restoreLauncher, com seus parâmetros e comportamento.
    if (!docking || pointerDrag) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    placeLauncher(docking.restore(savedDock, window.innerWidth, window.innerHeight, // Interage com a página, elementos visíveis ou eventos do navegador.
      launcher.offsetWidth, launcher.offsetHeight)); // Continua expressão ou bloco pertencente a função restoreLauncher.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  function persistLauncher(position) { // Declara função/método persistLauncher, com seus parâmetros e comportamento.
    savedDock = {side: position.side, yRatio: position.yRatio}; // Atribui propriedade, resultado ou associação de chave e valor.
    try { window.localStorage.setItem(dockStorageKey, JSON.stringify(savedDock)); } // Inicia bloco de operação com tratamento de possíveis falhas.
    catch (_) { /* Disponibilidade de storage não afeta a navegação. */ }
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  function initLauncherDocking() { // Declara função/método initLauncherDocking, com seus parâmetros e comportamento.
    if (!docking || !window.PointerEvent) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    restoreLauncher(); // Continua expressão ou bloco pertencente a função initLauncherDocking.
    launcher.addEventListener('pointerdown', event => { // Registra callback para responder a uma interação ou evento do navegador.
      if (event.button !== 0 || event.isPrimary === false) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      suppressDragClick = false; // Atribui propriedade, resultado ou associação de chave e valor.
      const rect = launcher.getBoundingClientRect(); // Declara variável JavaScript rect para reutilizar valor ou resultado.
      pointerDrag = { // Atribui propriedade, resultado ou associação de chave e valor.
        id: event.pointerId, startX: event.clientX, startY: event.clientY, // Continua expressão ou bloco pertencente a função initLauncherDocking.
        left: rect.left, top: rect.top, moved: false // Continua expressão ou bloco pertencente a função initLauncherDocking.
      }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      try { launcher.setPointerCapture(event.pointerId); } catch (_) {} // Inicia bloco de operação com tratamento de possíveis falhas.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    launcher.addEventListener('pointermove', event => { // Registra callback para responder a uma interação ou evento do navegador.
      const state = pointerDrag; // Declara variável JavaScript state para reutilizar valor ou resultado.
      if (!state || state.id !== event.pointerId) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const dx = event.clientX - state.startX; // Declara variável JavaScript dx para reutilizar valor ou resultado.
      const dy = event.clientY - state.startY; // Declara variável JavaScript dy para reutilizar valor ou resultado.
      if (!state.moved && Math.hypot(dx, dy) < 8) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      state.moved = true; // Atribui propriedade, resultado ou associação de chave e valor.
      launcher.classList.add('is-dragging'); // Continua expressão ou bloco pertencente a função initLauncherDocking.
      const width = launcher.offsetWidth; // Declara variável JavaScript width para reutilizar valor ou resultado.
      const height = launcher.offsetHeight; // Declara variável JavaScript height para reutilizar valor ou resultado.
      const maxX = Math.max(12, window.innerWidth - width - 12); // Interage com a página, elementos visíveis ou eventos do navegador.
      const maxY = Math.max(12, window.innerHeight - height - 12); // Interage com a página, elementos visíveis ou eventos do navegador.
      root.style.left = Math.round(docking.clamp(state.left + dx, 12, maxX)) + 'px'; // Atribui propriedade, resultado ou associação de chave e valor.
      root.style.top = Math.round(docking.clamp(state.top + dy, 12, maxY)) + 'px'; // Atribui propriedade, resultado ou associação de chave e valor.
      root.style.right = 'auto'; // Atribui propriedade, resultado ou associação de chave e valor.
      root.style.bottom = 'auto'; // Atribui propriedade, resultado ou associação de chave e valor.
      positionPanelNearLauncher(); // Continua expressão ou bloco pertencente a função initLauncherDocking.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    function finishDrag(event) { // Declara função/método finishDrag, com seus parâmetros e comportamento.
      const state = pointerDrag; // Declara variável JavaScript state para reutilizar valor ou resultado.
      if (!state || state.id !== event.pointerId) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      pointerDrag = null; // Atribui propriedade, resultado ou associação de chave e valor.
      launcher.classList.remove('is-dragging'); // Continua expressão ou bloco pertencente a função finishDrag.
      try { launcher.releasePointerCapture(event.pointerId); } catch (_) {} // Inicia bloco de operação com tratamento de possíveis falhas.
      if (!state.moved) return; // Toque simples continua abrindo o chat.
      suppressDragClick = true; // Atribui propriedade, resultado ou associação de chave e valor.
      const rect = launcher.getBoundingClientRect(); // Declara variável JavaScript rect para reutilizar valor ou resultado.
      const target = docking.snap(rect.left + rect.width / 2, rect.top, // Declara variável JavaScript target para reutilizar valor ou resultado.
        window.innerWidth, window.innerHeight, rect.width, rect.height); // Interage com a página, elementos visíveis ou eventos do navegador.
      placeLauncher(target); // Continua expressão ou bloco pertencente a função finishDrag.
      persistLauncher(target); // Continua expressão ou bloco pertencente a função finishDrag.
      event.preventDefault(); // Continua expressão ou bloco pertencente a função finishDrag.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    launcher.addEventListener('pointerup', finishDrag); // Registra callback para responder a uma interação ou evento do navegador.
    launcher.addEventListener('pointercancel', finishDrag); // Registra callback para responder a uma interação ou evento do navegador.
    launcher.addEventListener('keydown', event => { // Registra callback para responder a uma interação ou evento do navegador.
      if (!event.altKey || !['ArrowLeft','ArrowRight'].includes(event.key)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      event.preventDefault(); // Continua expressão ou bloco pertencente a função finishDrag.
      const targetSide = event.key === 'ArrowLeft' ? 'left' : 'right'; // Declara variável JavaScript targetSide para reutilizar valor ou resultado.
      const rect = launcher.getBoundingClientRect(); // Declara variável JavaScript rect para reutilizar valor ou resultado.
      const target = docking.snap(targetSide === 'left' ? 0 : window.innerWidth, // Interage com a página, elementos visíveis ou eventos do navegador.
        rect.top, window.innerWidth, window.innerHeight, rect.width, rect.height); // Interage com a página, elementos visíveis ou eventos do navegador.
      placeLauncher(target); // Continua expressão ou bloco pertencente a função finishDrag.
      persistLauncher(target); // Continua expressão ou bloco pertencente a função finishDrag.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    window.addEventListener('resize', restoreLauncher); // Registra callback para responder a uma interação ou evento do navegador.
    window.addEventListener('orientationchange', restoreLauncher); // Registra callback para responder a uma interação ou evento do navegador.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  initLauncherDocking(); // Continua expressão ou bloco pertencente a função finishDrag.

  // Timeout impede consultas e formulários de permanecerem bloqueados indefinidamente.
  async function api(url, body = null) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const controller = new AbortController(); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const timeout = window.setTimeout(() => controller.abort(), body === null ? 20000 : 90000); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const options = {credentials: 'same-origin', cache: 'no-store', // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      signal: controller.signal, headers: {Accept: 'application/json'}}; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    if (body !== null) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      options.method = 'POST'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      options.headers['Content-Type'] = 'application/json'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      options.headers['X-CSRF-Token'] = root.dataset.csrf; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      options.body = JSON.stringify(body); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    try { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      const response = await fetch(url, options); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      const data = await response.json().catch(() => null); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      if (!data || !response.ok || data.success !== true) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        throw new Error(data?.message || 'Falha ao consultar o servidor. Verifique sua sessão.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      return data; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    } catch (error) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      if (error?.name === 'AbortError') throw new Error(body === null // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        ? 'A consulta demorou demais. Tente novamente.' // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        : 'Tempo limite atingido. Verifique o histórico antes de repetir; a operação pode ter sido concluída.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      throw error; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    } finally { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      window.clearTimeout(timeout); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  function open(show) { // Declara função/método open, com seus parâmetros e comportamento.
    panel.hidden = !show; // Atribui propriedade, resultado ou associação de chave e valor.
    launcher.setAttribute('aria-expanded', String(show)); // Continua expressão ou bloco pertencente a função open.
    if (show) positionPanelNearLauncher(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (show) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      loadConversations($('[data-jarvis-search]').value.trim()).catch(error => { // Captura exceção ou erro para tratar a falha de execução.
        status.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (activeTab === 'tasks') void loadTasks(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      else if (activeTab === 'outbox') void loadDrafts(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      else if (activeTab === 'audit') void loadAudit(); // Detalhe DevIN: Atualiza auditoria sob demanda.
      else if (activeTab === 'overview') void loadAdminOverview(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      else if (activeTab === 'lookup') $('[data-jarvis-record-query]').focus(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      else input.focus(); // Define ramo alternativo para condição anterior.
    } else { // Define ramo alternativo para condição anterior.
      launcher.focus(); // Continua expressão ou bloco pertencente a função open.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function tab(name) { // Declara função/método tab, com seus parâmetros e comportamento.
    activeTab = name; // Atribui propriedade, resultado ou associação de chave e valor.
    root.querySelectorAll('[data-jarvis-tab]').forEach((button) => { // Continua expressão ou bloco pertencente a função tab.
      const selected = button.dataset.jarvisTab === name; // Declara variável JavaScript selected para reutilizar valor ou resultado.
      button.classList.toggle('is-active', selected); // Continua expressão ou bloco pertencente a função tab.
      button.setAttribute('aria-pressed', String(selected)); // Continua expressão ou bloco pertencente a função tab.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    root.querySelectorAll('[data-jarvis-pane]').forEach((pane) => { // Continua expressão ou bloco pertencente a função tab.
      pane.hidden = pane.dataset.jarvisPane !== name; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (name === 'tasks') loadTasks(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    else if (name === 'outbox') void loadDrafts(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    else if (name === 'audit') void loadAudit(); // Detalhe DevIN: Atualiza auditoria sob demanda.
    else if (name === 'overview') void loadAdminOverview(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    else if (name === 'lookup') $('[data-jarvis-record-query]').focus(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    else input.focus(); // Define ramo alternativo para condição anterior.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  // Render a deliberately limited Markdown subset using DOM nodes only, never raw HTML.
  function renderJarvisMarkdown(container, value) { // Declara função/método renderJarvisMarkdown, com seus parâmetros e comportamento.
    const lines = String(value).slice(0, 12000).replace(/\r\n?/g, '\n').split('\n'); // Declara variável JavaScript lines para reutilizar valor ou resultado.
    const doc = container.ownerDocument; // Declara variável JavaScript doc para reutilizar valor ou resultado.
    function inline(node, input) { // Declara função/método inline, com seus parâmetros e comportamento.
      const pattern = /(\*\*[^*\n]+\*\*|__[^_\n]+__|`[^`\n]+`|\*[^*\n]+\*)/g;
      let end = 0;
      for (const match of input.matchAll(pattern)) {
        node.append(doc.createTextNode(input.slice(end, match.index)));
        const token = match[0];
        const strong = token.startsWith('**') || token.startsWith('__');
        const el = doc.createElement(strong ? 'strong' : token.startsWith('`') ? 'code' : 'em');
        el.textContent = token.slice(strong ? 2 : 1, strong ? -2 : -1); // Atribui propriedade, resultado ou associação de chave e valor.
        node.append(el); // Continua expressão ou bloco pertencente a função inline.
        end = match.index + token.length; // Atribui propriedade, resultado ou associação de chave e valor.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      node.append(doc.createTextNode(input.slice(end))); // Continua expressão ou bloco pertencente a função inline.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    function add(tag, text, parent = container) { // Declara função/método add, com seus parâmetros e comportamento.
      const node = doc.createElement(tag); // Declara variável JavaScript node para reutilizar valor ou resultado.
      inline(node, text); // Continua expressão ou bloco pertencente a função add.
      parent.append(node); // Continua expressão ou bloco pertencente a função add.
      return node; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const cells = line => line.trim().replace(/^\||\|$/g, '').split('|').map(s => s.trim()); // Declara variável JavaScript cells para reutilizar valor ou resultado.
    const separator = line => /^\s*\|?\s*:?-{3,}:?\s*(?:\|\s*:?-{3,}:?\s*)+\|?\s*$/.test(line || ''); // Declara variável JavaScript separator para reutilizar valor ou resultado.
    for (let i = 0; i < lines.length;) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
      const line = lines[i]; // Declara variável JavaScript line para reutilizar valor ou resultado.
      if (!line.trim()) { i++; continue; } // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (/^\s*```/.test(line)) {
        const pre = doc.createElement('pre');
        const code = doc.createElement('code');
        const block = [];
        for (i++; i < lines.length && !/^\s*```/.test(lines[i]); i++) block.push(lines[i]);
        code.textContent = block.join('\n'); // Atribui propriedade, resultado ou associação de chave e valor.
        pre.append(code); container.append(pre); // Continua expressão ou bloco pertencente a função add.
        if (i < lines.length) i++; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        continue; // Controla a continuação ou saída de laço/seleção.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (line.includes('|') && separator(lines[i+1])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const wrap = doc.createElement('div'); // Declara variável JavaScript wrap para reutilizar valor ou resultado.
        wrap.className = 'jarvis-markdown-table'; // Atribui propriedade, resultado ou associação de chave e valor.
        const table = doc.createElement('table'); // Declara variável JavaScript table para reutilizar valor ou resultado.
        const head = doc.createElement('thead'); // Declara variável JavaScript head para reutilizar valor ou resultado.
        const body = doc.createElement('tbody'); // Declara variável JavaScript body para reutilizar valor ou resultado.
        const header = cells(line); // Declara variável JavaScript header para reutilizar valor ou resultado.
        const row = doc.createElement('tr'); // Declara variável JavaScript row para reutilizar valor ou resultado.
        header.forEach(cell => add('th', cell, row)); // Continua expressão ou bloco pertencente a função add.
        head.append(row); table.append(head,body); i += 2; // Continua expressão ou bloco pertencente a função add.
        while (i < lines.length && lines[i].trim() && lines[i].includes('|') && cells(lines[i]).length === header.length) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
          const tr = doc.createElement('tr'); // Declara variável JavaScript tr para reutilizar valor ou resultado.
          cells(lines[i++]).forEach(cell => add('td',cell,tr)); // Continua expressão ou bloco pertencente a função add.
          body.append(tr); // Continua expressão ou bloco pertencente a função add.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        wrap.append(table); container.append(wrap); continue; // Continua expressão ou bloco pertencente a função add.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      const heading = /^(#{1,6})\s+(.+)$/.exec(line); // Declara variável JavaScript heading para reutilizar valor ou resultado.
      if (heading) { add('h'+Math.min(heading[1].length+2,6),heading[2]); i++; continue; } // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (/^\s*(?:---+|\*\*\*+)\s*$/.test(line)) { container.append(doc.createElement('hr')); i++; continue; } // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const list = /^\s*(?:(\d+)\.|[-*+])\s+(.+)$/.exec(line); // Declara variável JavaScript list para reutilizar valor ou resultado.
      if (list) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const ordered = Boolean(list[1]); // Declara variável JavaScript ordered para reutilizar valor ou resultado.
        const group = doc.createElement(ordered ? 'ol' : 'ul'); // Declara variável JavaScript group para reutilizar valor ou resultado.
        if (ordered) group.start = Number(list[1]); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        while (i < lines.length) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
          const item = /^\s*(?:(\d+)\.|[-*+])\s+(.+)$/.exec(lines[i]); // Declara variável JavaScript item para reutilizar valor ou resultado.
          if (!item || Boolean(item[1]) !== ordered) break; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          add('li',item[2],group); i++; // Continua expressão ou bloco pertencente a função add.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        container.append(group); continue; // Continua expressão ou bloco pertencente a função add.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (/^>\s?/.test(line)) { add('blockquote',line.replace(/^>\s?/,'')); i++; continue; } // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      add('p', line); i++; // Continua expressão ou bloco pertencente a função add.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  function addMessage(role, content, metadata = null) { // Declara função/método addMessage, com seus parâmetros e comportamento.
    $('[data-jarvis-welcome]').hidden = true; // Continua expressão ou bloco pertencente a função addMessage.
    const item = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
    item.className = 'jarvis-admin__message' + (role === 'user' ? ' is-user' : ''); // Atribui propriedade, resultado ou associação de chave e valor.
    const label = document.createElement('span'); // Interage com a página, elementos visíveis ou eventos do navegador.
    label.className = 'jarvis-admin__message-label'; // Atribui propriedade, resultado ou associação de chave e valor.
    label.textContent = role === 'user' ? 'Você' : 'JarvisDevIn'; // Atribui propriedade, resultado ou associação de chave e valor.
    const text = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
    text.className = 'jarvis-admin__message-body'; // Atribui propriedade, resultado ou associação de chave e valor.
    if (role === 'assistant') renderJarvisMarkdown(text, content); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    else text.textContent = String(content); // Atribui propriedade, resultado ou associação de chave e valor.
    item.append(label, text); // Continua expressão ou bloco pertencente a função addMessage.
    if (role === 'assistant' && metadata) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const details = []; // Declara variável JavaScript details para reutilizar valor ou resultado.
      if (metadata.source === 'local') details.push('Fonte: banco DevIN'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (metadata.source === 'aggregate') details.push('Fonte: indicadores DevIN + IA'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (Number.isFinite(metadata.latency_ms)) details.push('Tempo: ' + (metadata.latency_ms / 1000).toFixed(2) + ' s'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (typeof metadata.model === 'string') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        details.push('Modelo: ' + String(metadata.provider || 'API') + ' / ' + metadata.model); // Continua expressão ou bloco pertencente a função addMessage.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (metadata.fallback_used === true) details.push('Modelo gratuito de reserva'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (metadata.key_used === 'backup') details.push('Chave reserva utilizada'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (Array.isArray(metadata.skills) && metadata.skills.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        details.push('Habilidades: ' + metadata.skills.map(s => String(s.label || '')).filter(Boolean).join(', ')); // Continua expressão ou bloco pertencente a função addMessage.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (metadata.history_used === true) details.push('Contexto anterior utilizado'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (details.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const meta = document.createElement('small'); // Interage com a página, elementos visíveis ou eventos do navegador.
        meta.className = 'jarvis-admin__response-meta'; // Atribui propriedade, resultado ou associação de chave e valor.
        meta.textContent = details.join(' · '); // Atribui propriedade, resultado ou associação de chave e valor.
        item.append(meta); // Continua expressão ou bloco pertencente a função addMessage.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    messages.append(item); // Continua expressão ou bloco pertencente a função addMessage.
    messages.scrollTop = messages.scrollHeight; // Atribui propriedade, resultado ou associação de chave e valor.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function clearMessages() { // Declara função/método clearMessages, com seus parâmetros e comportamento.
    messages.querySelectorAll('.jarvis-admin__message').forEach(node => node.remove()); // Continua expressão ou bloco pertencente a função clearMessages.
    $('[data-jarvis-welcome]').hidden = false; // Continua expressão ou bloco pertencente a função clearMessages.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function resize() { // Declara função/método resize, com seus parâmetros e comportamento.
    input.style.height = 'auto'; // Atribui propriedade, resultado ou associação de chave e valor.
    input.style.height = Math.min(input.scrollHeight, 150) + 'px'; // Atribui propriedade, resultado ou associação de chave e valor.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  // Os cartões de casos e mensagens de erro eram apenas elementos temporários do navegador.
  // Este registro é um transcript do chat, NÃO uma trilha de auditoria de decisões oficiais.
  function saveVisibleMessage(role, content) { // Declara função/método saveVisibleMessage, com seus parâmetros e comportamento.
    const value = String(content || '').trim().slice(0, 5000); // Declara variável JavaScript value para reutilizar valor ou resultado.
    if (!value || (role !== 'user' && role !== 'assistant')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    historyRestored = true; // Atribui propriedade, resultado ou associação de chave e valor.
    const session = localCaseLog || (localCaseLog = { // Declara variável JavaScript session para reutilizar valor ou resultado.
      id: conversationId, // Continua expressão ou bloco pertencente a função saveVisibleMessage.
      title: role === 'user' ? value.slice(0, 80) : 'Atendimento JARVIS', // Continua expressão ou bloco pertencente a função saveVisibleMessage.
      pending: Promise.resolve() // Continua expressão ou bloco pertencente a função saveVisibleMessage.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    session.pending = session.pending.then(async () => { // Atribui propriedade, resultado ou associação de chave e valor.
      const saved = await api(root.dataset.conversations, { // Declara variável JavaScript saved para reutilizar valor ou resultado.
        action: 'append', conversation_id: session.id, title: session.title, // Continua expressão ou bloco pertencente a função saveVisibleMessage.
        entries: [{role, content: value}] // Continua expressão ou bloco pertencente a função saveVisibleMessage.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      session.id = Number(saved.conversation_id); // Atribui propriedade, resultado ou associação de chave e valor.
      if (localCaseLog === session) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        conversationId = session.id; // Atribui propriedade, resultado ou associação de chave e valor.
        await loadConversations($('[data-jarvis-search]').value.trim()); // Continua expressão ou bloco pertencente a função saveVisibleMessage.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }).catch(error => { // Captura exceção ou erro para tratar a falha de execução.
      if (localCaseLog === session) status.textContent = 'Histórico não salvo: ' + error.message; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  async function loadConversations(search = '') { // Declara função/método loadConversations, com seus parâmetros e comportamento.
    const version = ++conversationSearchVersion; // Declara função/método loadConversations, com seus parâmetros e comportamento.
    const data = await api(root.dataset.conversations + '?q=' + encodeURIComponent(search)); // Declara variável JavaScript data para reutilizar valor ou resultado.
    if (version !== conversationSearchVersion) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    $('[data-jarvis-search-status]').textContent = search ? (data.conversations.length ? data.conversations.length + ' conversa(s) encontrada(s).' : 'Nenhuma conversa encontrada.') : ''; // Continua expressão ou bloco pertencente a função loadConversations.
    const previous = String(conversationId ?? ''); // Declara variável JavaScript previous para reutilizar valor ou resultado.
    conversationSelect.replaceChildren(); // Continua expressão ou bloco pertencente a função loadConversations.
    const empty = document.createElement('option'); // Interage com a página, elementos visíveis ou eventos do navegador.
    empty.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
    empty.textContent = 'Nova conversa'; // Atribui propriedade, resultado ou associação de chave e valor.
    conversationSelect.append(empty); // Continua expressão ou bloco pertencente a função loadConversations.
    data.conversations.forEach(row => { // Continua expressão ou bloco pertencente a função loadConversations.
      const option = document.createElement('option'); // Interage com a página, elementos visíveis ou eventos do navegador.
      option.value = String(row.id); // Atribui propriedade, resultado ou associação de chave e valor.
      option.textContent = String(row.title); // Atribui propriedade, resultado ou associação de chave e valor.
      conversationSelect.append(option); // Continua expressão ou bloco pertencente a função loadConversations.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    conversationSelect.value = previous; // Atribui propriedade, resultado ou associação de chave e valor.
    const restore = !historyRestored && !search && !conversationId && data.conversations.length > 0; // Declara variável JavaScript restore para reutilizar valor ou resultado.
    historyRestored = true; // Atribui propriedade, resultado ou associação de chave e valor.
    if (restore && !input.value.trim() && !busy) await switchConversation(String(data.conversations[0].id)); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  // Confirm before losing unsent text; never transfer it across conversation IDs.
  function mayLeaveDraft() { // Declara função/método mayLeaveDraft, com seus parâmetros e comportamento.
    return !input.value.trim() || window.confirm('Descartar o texto ainda não enviado desta conversa?'); // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function clearComposerDraft() { // Declara função/método clearComposerDraft, com seus parâmetros e comportamento.
    input.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
    resize(); // Continua expressão ou bloco pertencente a função clearComposerDraft.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  async function switchConversation(id) { // Declara função/método switchConversation, com seus parâmetros e comportamento.
    const previous = String(conversationId ?? ''); // Declara variável JavaScript previous para reutilizar valor ou resultado.
    if (String(id) === previous) return true; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (busy || !mayLeaveDraft()) { conversationSelect.value = previous; return false; } // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    busy = true; // Atribui propriedade, resultado ou associação de chave e valor.
    send.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
    input.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
    try { await loadConversation(id); return true; } // Inicia bloco de operação com tratamento de possíveis falhas.
    catch (error) { conversationSelect.value = previous; throw error; } // Captura exceção ou erro para tratar a falha de execução.
    finally { busy = false; send.disabled = false; input.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  async function loadConversation(id) { // Declara função/método loadConversation, com seus parâmetros e comportamento.
    if (localCaseLog) await localCaseLog.pending; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    localCaseLog = null; // Atribui propriedade, resultado ou associação de chave e valor.
    caseChat?.reset(); // Continua expressão ou bloco pertencente a função loadConversation.
    if (!id) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      clearComposerDraft(); // Continua expressão ou bloco pertencente a função switchConversation.
      conversationId = null; // Atribui propriedade, resultado ou associação de chave e valor.
      caseChat?.reset(); // Continua expressão ou bloco pertencente a função loadConversation.
      clearMessages(); // Continua expressão ou bloco pertencente a função loadConversation.
      status.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
      return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const data = await api(root.dataset.conversations + '?id=' + encodeURIComponent(String(id))); // Declara variável JavaScript data para reutilizar valor ou resultado.
    clearComposerDraft(); // Continua expressão ou bloco pertencente a função switchConversation.
    conversationId = Number(id); // Atribui propriedade, resultado ou associação de chave e valor.
    clearMessages(); // Continua expressão ou bloco pertencente a função loadConversation.
    data.messages.forEach(m => addMessage(m.role, m.content)); // Continua expressão ou bloco pertencente a função loadConversation.
    conversationSelect.value = String(id); // Atribui propriedade, resultado ou associação de chave e valor.
    status.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  // Commands use explicit numerical IDs; the model never executes SQL.
  // Interpretar apenas comandos explícitos; conteúdo de cadastro jamais é instrução.
  // Nomes e títulos não identificam registros univocamente: sempre mostrar opções.
  /**
   * Reconhece comandos administrativos literais e retorna intenção estruturada:
   * type (search/message/delete), kind, id, name e body.
   * Sem ID, a intenção não identifica por si só uma linha do banco.
   * Texto livre é mantido no navegador; a IA externa não decide os alvos.
   */
  // Detalhe DevIN: Transforma texto escrito no chat em intenção controlada; não consulta o banco nem permite que um modelo decida qual registro modificar.
  function parseAdminCommand(message) { // Declara função/método parseAdminCommand, com seus parâmetros e comportamento.
    // Consulta local primeiro; conserva o parser histórico como fallback caso
    // o interpretador ainda não esteja carregado neste tipo de página.
    const natural = typeof window !== 'undefined' // Declara variável JavaScript natural para reutilizar valor ou resultado.
      ? window.DevInJarvisAdminNatural?.classify(message) : null; // Interage com a página, elementos visíveis ou eventos do navegador.
    if (natural) return natural; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
 // Declara função/método parseAdminCommand, com seus parâmetros e comportamento.
    // O pedido explícito de suporte permite ao JARVIS consultar dados
    // autorizados, sem passar nomes/e-mails de usuários ao modelo remoto.
    const supportRequest = message.normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Declara variável JavaScript supportRequest para reutilizar valor ou resultado.
      .toLowerCase().replace(/^jarvis[,!: ]*/, '').trim(); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    if (/^(?:(?:mostre|mostrar|liste|listar|veja|ver|consulte|consultar|busque|buscar|quais sao)\s+)?(?:(?:os|as|meus)\s+)?(?:chamados?|tickets?|mensagens?)\s+(?:do\s+|de\s+)?suporte\b/.test(supportRequest) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        || /^(?:suporte|chamados de suporte)[.!?\s]*$/.test(supportRequest)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      return {type:'support',name:'suporte',id:0}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
 // Declara função/método parseAdminCommand, com seus parâmetros e comportamento.
    // Detalhe DevIN: Define expressões aceitas para vagas, pessoas e empresas, incluindo plural e variações com acentos; não permite nomes arbitrários de tabelas.
    const kindPattern='(vagas?|an[uú]ncios?|candidatos?|candidatas?|pessoas?|usu[aá]rios?|usu[aá]rias?|empresas?)'; // Declara variável JavaScript kindPattern para reutilizar valor ou resultado.
    // Detalhe DevIN: Aceita formas educadas como Jarvis e por favor sem obrigar o ADM a decorar uma sintaxe rígida.
    const prefix='^(?:(?:jarvis)[,:!\\s]*|(?:por favor)[,\\s]*)?'; // Declara variável JavaScript prefix para reutilizar valor ou resultado.
    // Detalhe DevIN: Converte sinônimos para as três categorias internas autorizadas; por exemplo, candidato e pessoa usam a mesma tabela.
    const kinds={ // Declara variável JavaScript kinds para reutilizar valor ou resultado.
      vaga:'vaga',vagas:'vaga',anuncio:'vaga','anúncio':'vaga', // Continua expressão ou bloco pertencente a função parseAdminCommand.
      anuncios:'vaga','anúncios':'vaga',candidato:'pessoa',candidatos:'pessoa', // Continua expressão ou bloco pertencente a função parseAdminCommand.
      candidata:'pessoa',candidatas:'pessoa',pessoa:'pessoa',pessoas:'pessoa', // Continua expressão ou bloco pertencente a função parseAdminCommand.
      usuario:'pessoa','usuário':'pessoa',usuarios:'pessoa','usuários':'pessoa', // Continua expressão ou bloco pertencente a função parseAdminCommand.
      usuaria:'pessoa','usuária':'pessoa',usuarias:'pessoa','usuárias':'pessoa', // Continua expressão ou bloco pertencente a função parseAdminCommand.
      empresa:'empresa',empresas:'empresa' // Continua expressão ou bloco pertencente a função parseAdminCommand.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Separa tipo e identificador informado; pode retornar ID ou nome, nunca os dois como indicação inequívoca de uma conta.
    function target(kind, raw) { // Declara função/método target, com seus parâmetros e comportamento.
      // Detalhe DevIN: Retira marcadores como #, espaços e pontuação no fim sem alterar o cadastro armazenado no MySQL.
      const cleaned=raw.trim().replace(/^[#:]\s*/, '').replace(/[!?\.]+$/, '').trim(); // Declara variável JavaScript cleaned para reutilizar valor ou resultado.
      // Detalhe DevIN: Reconhece apenas IDs inteiros explícitos ou números isolados; nomes como Empresa 123 Ltda continuam texto para busca.
      const numeric=/^(?:(?:id|n[uú]mero|n[ºo])\s*[:#-]?\s*|#\s*)?(\d{1,10})$/i.exec(cleaned); // Declara variável JavaScript numeric para reutilizar valor ou resultado.
      // Detalhe DevIN: Registra se houve correspondência ao padrão de ID para impedir conversão de nomes misturados com algarismos.
      const exact=Boolean(numeric); // Declara variável JavaScript exact para reutilizar valor ou resultado.
      // Detalhe DevIN: Quando o termo representa um ID, ele pode seguir diretamente para prévia; nos demais casos exige consulta e seleção.
      const id=exact ? Number(numeric[1]) : null; // Declara variável JavaScript id para reutilizar valor ou resultado.
      // Detalhe DevIN: Preserva a expressão textual para procurar registros no servidor, removendo apenas prefixos descritivos comuns.
      const name=exact ? '' : cleaned.replace(/^(?:com\s+o\s+nome|de\s+nome|chamad[oa]|intitulad[oa])\s+/i,'').trim(); // Declara variável JavaScript name para reutilizar valor ou resultado.
      return {kind:kinds[kind.toLowerCase()],id,name}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Interpreta pedidos explícitos de exclusão; não executa DELETE neste ponto, apenas identifica tipo e alvo pretendido.
    const deletion=new RegExp(prefix+'(?:exclua|excluir|delete|deletar|remova|remover|apague|apagar)\\s+(?:(?:a|o|uma|um)\\s+)?'+kindPattern+'\\s+(.+)$','i').exec(message.trim()); // Declara variável JavaScript deletion para reutilizar valor ou resultado.
    // Detalhe DevIN: Devolve a intenção estruturada ao fluxo de confirmação; uma frase jamais serve como autorização final.
    if(deletion) return {type:'delete',...target(deletion[1],deletion[2])}; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Detalhe DevIN: Reconhece comandos de criar ou enviar mensagem com destinatário indicado, sem transmitir imediatamente a mensagem.
    const sendPrefix=new RegExp(prefix+'(?:envie|enviar|mande|mandar|escreva|escrever)\\s+(?:uma\\s+)?mensagem\\s+(?:para\\s+)?(?:(?:a|o|ao|à)\\s+)?'+kindPattern+'\\s+(.+)$','i').exec(message.trim()); // Declara variável JavaScript sendPrefix para reutilizar valor ou resultado.
    if(sendPrefix) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const rest=sendPrefix[2]; // Declara variável JavaScript rest para reutilizar valor ou resultado.
      // Detalhe DevIN: Divide a frase entre destinatário e texto após dizendo, que diga ou com o texto, preservando a mensagem original.
      const withText=/^(.+?)\s+(?:dizendo|que\s+diga|com\s+(?:o\s+)?texto)\s*[:,-]?\s*([\s\S]+)$/i.exec(rest) // Declara variável JavaScript withText para reutilizar valor ou resultado.
        || /^(.+?)\s*:\s*([\s\S]+)$/.exec(rest); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      const recipient=target(sendPrefix[1],withText ? withText[1] : rest); // Declara variável JavaScript recipient para reutilizar valor ou resultado.
      // Detalhe DevIN: Impede mensagem para uma vaga, pois apenas contas de candidatos e empresas são destinatários válidos.
      return {type:recipient.kind==='vaga'?'unsupported':'message',...recipient, // Retorna ou produz resultado da função, conforme a expressão informada.
        body:withText ? withText[2].trim() : ''}; // Continua expressão ou bloco pertencente a função target.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Interpreta consultas como procure vagas Desenvolvedor PHP, solicitando lista de correspondências sem mutação.
    const find=new RegExp(prefix+'(?:procure|procurar|pesquise|pesquisar|encontre|buscar|busque|localize|mostre)\\s+(?:(?:por|a|o|as|os|uma|um)\\s+)*'+kindPattern+'\\s+(?:com\\s+(?:o\\s+)?nome\\s+|chamad[oa]s?\\s+|intitulad[oa]s?\\s+)?(.+)$','i').exec(message.trim()); // Declara variável JavaScript find para reutilizar valor ou resultado.
    if(find) return {type:'search',...target(find[1],find[2])}; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // If the ADM omitted a category, show possible people, companies or jobs.
    // Detalhe DevIN: Cria versão sem vocativo para aceitar buscas e ações quando a categoria do usuário não foi mencionada.
    const simple=message.trim().replace(/^jarvis[,:!\s]*|^por favor[,\s]*/i,''); // Declara variável JavaScript simple para reutilizar valor ou resultado.
    const gsend=/^(?:envie|enviar|mande|mandar|escreva|escrever)\s+/i.exec(simple); // Declara variável JavaScript gsend para reutilizar valor ou resultado.
    // Detalhe DevIN: Quando o pedido é enviar mensagem sem dizer candidato ou empresa, pesquisa ambas as categorias e pede escolha.
    if(gsend && /\bmensagem\b/i.test(simple)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const raw=simple.replace(/^(?:envie|enviar|mande|mandar|escreva|escrever)\s+/i,''); // Declara variável JavaScript raw para reutilizar valor ou resultado.
      const rest=raw.replace(/^(?:uma\s+)?mensagem\s+(?:para\s+)?(?:a\s+|o\s+|ao\s+|à\s+)?/i,''); // Declara variável JavaScript rest para reutilizar valor ou resultado.
      // Detalhe DevIN: Extrai o corpo para revisão pelo ADM: a confirmação de envio continua sendo uma etapa separada.
      const bodyMatch=/^(.+?)\s+(?:dizendo|que\s+diga|com\s+o?\s*texto)\s*[:,-]?\s*([\s\S]+)$/i.exec(rest); // Declara variável JavaScript bodyMatch para reutilizar valor ou resultado.
      const second=bodyMatch || /^(.+?)\s*:\s*([\s\S]+)$/.exec(rest); // Declara variável JavaScript second para reutilizar valor ou resultado.
      return { // Retorna ou produz resultado da função, conforme a expressão informada.
        type:'message',kind:null,id:null, // Continua expressão ou bloco pertencente a função target.
        name:(second ? second[1] : rest).trim(), // Continua expressão ou bloco pertencente a função target.
        body:second ? second[2].trim() : '' // Continua expressão ou bloco pertencente a função target.
      }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const gdelete=/^(?:exclua|excluir|delete|deletar|remova|remover|apague|apagar)\s+(.+)$/i.exec(simple); // Declara variável JavaScript gdelete para reutilizar valor ou resultado.
    // Detalhe DevIN: Exclusões sem categoria são tratadas como consultas para seleção, nunca como remoção do primeiro resultado.
    if(gdelete) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const what=gdelete[1].trim(); // Declara variável JavaScript what para reutilizar valor ou resultado.
      const categoryOnly=/^(?:a|o|uma|um)\s+(?:empresa|vaga|pessoa|candidato|candidata)$/i; // Declara variável JavaScript categoryOnly para reutilizar valor ou resultado.
      // Detalhe DevIN: Caso seja digitado apenas Exclua a empresa, exige o nome ou ID em vez de agir sem alvo definido.
      if(categoryOnly.test(what)) return {type:'incomplete'}; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return {type:'delete',kind:null,id:null,name:what}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Habilita busca geral por nome sem exigir termos técnicos como candidato, empresa ou vaga.
    const gfind=/^(?:procure|pesquise|encontre|busque|localize|mostre)\s+(.+)$/i.exec(simple); // Declara variável JavaScript gfind para reutilizar valor ou resultado.
    if(gfind) return {type:'search',kind:null,id:null,name:gfind[1].trim()}; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if(new RegExp(prefix+'(?:exclua|excluir|delete|deletar|remova|remover|apague|apagar|envie|enviar|mande|mandar)\\b','i').test(message)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return {type:'incomplete'}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Se não existe comando administrativo reconhecido, a mensagem segue para o chat convencional e não aciona ferramentas.
    return null; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Cria uma resposta visual no chat para prévia e seleção; o texto exibido não é uma autorização de backend.
  function chatActionCard(text) { // Declara função/método chatActionCard, com seus parâmetros e comportamento.
    addMessage('assistant',text); // Continua expressão ou bloco pertencente a função chatActionCard.
    return messages.lastElementChild; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Detalhe DevIN: Gera um botão de ação com callback específico; apenas o clique real do ADM inicia a próxima etapa.
  function actionButton(label,callback) { // Declara função/método actionButton, com seus parâmetros e comportamento.
    const button=document.createElement('button'); // Interage com a página, elementos visíveis ou eventos do navegador.
    button.type='button'; // Atribui propriedade, resultado ou associação de chave e valor.
    button.textContent=label; // Atribui propriedade, resultado ou associação de chave e valor.
    button.addEventListener('click',()=>void callback(button)); // Registra callback para responder a uma interação ou evento do navegador.
    return button; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  /**
   * Controla o fluxo da conversa administrativa sem executar SQL no browser.
   * selected é preenchido somente ao clicar em um resultado identificado.
   * Requisições usam o endpoint autenticado com limite de uso e CSRF.
   * A aprovação de uma ação ocorre em outra chamada, depois da prévia.
   */
  // Detalhe DevIN: Orquestra consulta, seleção e confirmação no frontend, utilizando apenas endpoints autenticados da aplicação.
  // Todas as mensagens dos casos são exibidas e persistidas em ordem no MySQL do ADM.
  const addCaseMessage = (role, text, metadata = null) => { // Declara variável JavaScript addCaseMessage para reutilizar valor ou resultado.
    addMessage(role, text, metadata); // Continua expressão ou bloco pertencente a função actionButton.
    saveVisibleMessage(role, text); // Continua expressão ou bloco pertencente a função actionButton.
  }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  const caseCard = text => { // Declara variável JavaScript caseCard para reutilizar valor ou resultado.
    addCaseMessage('assistant', text); // Continua expressão ou bloco pertencente a função actionButton.
    return messages.lastElementChild; // Retorna ou produz resultado da função, conforme a expressão informada.
  }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  const caseChat = window.DevInJarvisCases?.init({ // Interage com a página, elementos visíveis ou eventos do navegador.
    root, api, addMessage: addCaseMessage, chatActionCard: caseCard, actionButton // Continua expressão ou bloco pertencente a função actionButton.
  }) || null; // Continua expressão ou bloco pertencente a função actionButton.

  async function handleAdminCommand(message, selected=null) { // Declara função/método handleAdminCommand, com seus parâmetros e comportamento.
    // Detalhe DevIN: Um resultado já escolhido prevalece sobre a interpretação original da frase: usa o ID da seleção para evitar ambiguidade.
    const command=selected || parseAdminCommand(message); // Declara variável JavaScript command para reutilizar valor ou resultado.
    if(!command) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Detalhe DevIN: Exibe a pergunta do ADM somente uma vez; a seleção posterior não duplica a mensagem no histórico visual.
    if(!selected) addMessage('user',message); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    // O roteador natural só utiliza ações já existentes e autorizadas do backend.
    // Mostrar um resultado NÃO autoriza criar tarefas, enviar mensagens ou excluir registros.
    if (command.type === 'browse') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const result = await api(root.dataset.tools + '?action=search&kind=' // Declara variável JavaScript result para reutilizar valor ou resultado.
          + encodeURIComponent(command.kind) + '&q='); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        const rows = (result.records || []).slice(0, 12); // Declara variável JavaScript rows para reutilizar valor ou resultado.
        const card = chatActionCard('Registros recentes encontrados: ' + rows.length // Declara variável JavaScript card para reutilizar valor ou resultado.
          + ' (máximo de 12). Para pesquisa específica, informe nome, título ou ID.'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        const list = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
        list.className = 'jarvis-admin__tool-results'; // Atribui propriedade, resultado ou associação de chave e valor.
        card.append(list); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        for (const record of rows) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
          const item = document.createElement('article'); // Interage com a página, elementos visíveis ou eventos do navegador.
          item.className = 'jarvis-admin__tool-card'; // Atribui propriedade, resultado ou associação de chave e valor.
          const title = document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
          title.textContent = (command.kind === 'vaga' ? 'Vaga' : command.kind === 'empresa' ? 'Empresa' : 'Pessoa') // Atribui propriedade, resultado ou associação de chave e valor.
            + ' #' + record.id + ' — ' + (record.title || ''); // Continua expressão ou bloco pertencente a função handleAdminCommand.
          const inspect = actionButton('Ver detalhes', async button => { // Declara variável JavaScript inspect para reutilizar valor ou resultado.
            button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
              const detail = await api(root.dataset.tools + '?action=inspect&kind=' // Declara variável JavaScript detail para reutilizar valor ou resultado.
                + encodeURIComponent(command.kind) + '&id=' + encodeURIComponent(record.id)); // Continua expressão ou bloco pertencente a função handleAdminCommand.
              addMessage('assistant', 'Registro #' + record.id + ':\n' + // Continua expressão ou bloco pertencente a função handleAdminCommand.
                Object.entries(detail.record || {}).map(([k,v]) => k + ': ' + String(v)).join('\n').slice(0, 900)); // Continua expressão ou bloco pertencente a função handleAdminCommand.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
              addMessage('assistant', 'Não foi possível abrir os detalhes: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
            } finally { button.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
          }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          item.append(title, inspect); list.append(item); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!rows.length) addMessage('assistant', 'Não há resultados disponíveis nessa categoria.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Não foi possível consultar os registros: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (command.type === 'task_list') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const result = await api(root.dataset.tasks); // Declara variável JavaScript result para reutilizar valor ou resultado.
        const tasks = result.tasks || []; // Declara variável JavaScript tasks para reutilizar valor ou resultado.
        addMessage('assistant', tasks.length // Continua expressão ou bloco pertencente a função handleAdminCommand.
          ? 'Suas atividades registradas (não são ações automáticas sobre vagas):\n' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
              + tasks.slice(0, 30).map(t => '#' + t.id + ' · ' + t.title + ' · ' + t.status).join('\n') // Continua expressão ou bloco pertencente a função handleAdminCommand.
          : 'Nenhuma atividade registrada na sua fila.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Não foi possível consultar suas tarefas: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (command.type === 'task_create') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const title = String(command.title || '').trim(); // Declara variável JavaScript title para reutilizar valor ou resultado.
      if (!title || title.length > 120) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', 'Informe um título de tarefa de até 120 caracteres.'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      const card = chatActionCard('Nova tarefa sugerida: "' + title // Declara variável JavaScript card para reutilizar valor ou resultado.
        + '". Isso apenas cria uma atividade de acompanhamento, sem executar trabalho em vagas ou contas.'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      const create = actionButton('Confirmar criação da tarefa', async button => { // Declara variável JavaScript create para reutilizar valor ou resultado.
        if (!window.confirm('Registrar a tarefa "' + title + '" na sua fila?')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
          const saved = await api(root.dataset.tasks, {action:'create',title,description:''}); // Declara variável JavaScript saved para reutilizar valor ou resultado.
          addMessage('assistant', 'Tarefa #' + saved.task_id + ' registrada na sua fila.'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
          card.remove(); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
          addMessage('assistant', 'Tarefa não criada: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
          button.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      card.append(create); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (command.type === 'task_update') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const result = await api(root.dataset.tasks); // Declara variável JavaScript result para reutilizar valor ou resultado.
        const task = (result.tasks || []).find(t => Number(t.id) === Number(command.id)); // Declara variável JavaScript task para reutilizar valor ou resultado.
        if (!task) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          addMessage('assistant', 'A tarefa #' + command.id + ' não está na sua fila.'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
          return true; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const captions = {start:'Iniciar',complete:'Concluir',cancel:'Cancelar'}; // Declara variável JavaScript captions para reutilizar valor ou resultado.
        const card = chatActionCard('Tarefa #' + task.id + ' · ' + task.title // Declara variável JavaScript card para reutilizar valor ou resultado.
          + '\nEstado atual: ' + task.status + '\nA mudança exige sua confirmação.'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        const button = actionButton(captions[command.action] + ' tarefa', async control => { // Declara variável JavaScript button para reutilizar valor ou resultado.
          if (!window.confirm(captions[command.action] + ' a tarefa #' + task.id + '?')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          control.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
          try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const saved = await api(root.dataset.tasks, { // Declara variável JavaScript saved para reutilizar valor ou resultado.
              action:command.action,task_id:Number(task.id) // Continua expressão ou bloco pertencente a função handleAdminCommand.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            addMessage('assistant', 'Tarefa #' + task.id + ' atualizada: ' + saved.status); // Continua expressão ou bloco pertencente a função handleAdminCommand.
            card.remove(); // Continua expressão ou bloco pertencente a função handleAdminCommand.
          } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            addMessage('assistant', 'Não foi possível atualizar a tarefa: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
            control.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
          } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        card.append(button); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Não foi possível verificar a tarefa: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (command.type === 'drafts') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const response = await api(root.dataset.tools + '?action=drafts'); // Declara variável JavaScript response para reutilizar valor ou resultado.
        const rows = (response.drafts || []).slice(0, 25); // Declara variável JavaScript rows para reutilizar valor ou resultado.
        addMessage('assistant', rows.length // Continua expressão ou bloco pertencente a função handleAdminCommand.
          ? 'Seus rascunhos e mensagens preparados:\n' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            + rows.map(row => '#' + row.id + ' · ' // Continua expressão ou bloco pertencente a função handleAdminCommand.
              + (row.recipient_type === 'pessoa' ? 'Pessoa' : 'Empresa') // Continua expressão ou bloco pertencente a função handleAdminCommand.
              + ' #' + row.recipient_id + ' · ' + row.status + ' · ' // Continua expressão ou bloco pertencente a função handleAdminCommand.
              + String(row.body || '').slice(0, 100)).join('\n') // Continua expressão ou bloco pertencente a função handleAdminCommand.
            + '\nPara revisar e enviar, abra a aba Consultar > Mensagens.' // Continua expressão ou bloco pertencente a função handleAdminCommand.
          : 'Você ainda não tem mensagens preparadas.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Não foi possível consultar as mensagens: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (command.type === 'activity') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const response = await api(root.dataset.tools + '?action=history'); // Declara variável JavaScript response para reutilizar valor ou resultado.
        const rows = (response.events || []).slice(0, 20); // Declara variável JavaScript rows para reutilizar valor ou resultado.
        addMessage('assistant', rows.length // Continua expressão ou bloco pertencente a função handleAdminCommand.
          ? 'Registro de ações administrativas recentes:\n' + rows.map(row => // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            (row.created_at || '') + ' · ' + row.event_name + ' · ' // Continua expressão ou bloco pertencente a função handleAdminCommand.
            + row.status + ' · ' + row.target_type // Continua expressão ou bloco pertencente a função handleAdminCommand.
            + (row.target_id ? ' #' + row.target_id : '')).join('\n') // Continua expressão ou bloco pertencente a função handleAdminCommand.
          : 'Nenhuma ação registrada no histórico administrativo.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Não foi possível consultar a auditoria: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (command.type === 'conversation_history') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const response = await api(root.dataset.conversations); // Declara variável JavaScript response para reutilizar valor ou resultado.
        const rows = (response.conversations || []).slice(0, 30); // Declara variável JavaScript rows para reutilizar valor ou resultado.
        const card = chatActionCard(rows.length // Declara variável JavaScript card para reutilizar valor ou resultado.
          ? 'Conversas salvas na sua conta: ' + rows.length + ' recentes.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
          : 'Você não tem conversas salvas.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        const list = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
        list.className = 'jarvis-admin__tool-results'; // Atribui propriedade, resultado ou associação de chave e valor.
        card.append(list); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        for (const row of rows) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
          const choose = actionButton(String(row.title || 'Conversa') + ' #' + row.id, // Declara variável JavaScript choose para reutilizar valor ou resultado.
            async button => { // Continua expressão ou bloco pertencente a função handleAdminCommand.
              button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
              try { await switchConversation(row.id); } // Inicia bloco de operação com tratamento de possíveis falhas.
              catch (error) { addMessage('assistant', 'Não foi possível abrir a conversa: ' + error.message); } // Captura exceção ou erro para tratar a falha de execução.
              finally { button.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          list.append(choose); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Não foi possível consultar o histórico: ' + error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (command.type === 'incomplete' && command.message) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      addMessage('assistant', command.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Detalhe DevIN: Recusa categorias incompatíveis com a operação, como tentar enviar mensagem diretamente a uma vaga.
    if(command.type==='support') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      // Esta consulta não executa ações de escrita nem expõe anexos ao modelo.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const data=await api(root.dataset.tools+'?action=support'); // Declara variável JavaScript data para reutilizar valor ou resultado.
        const rows=data.tickets || []; // Declara variável JavaScript rows para reutilizar valor ou resultado.
        const card=chatActionCard(rows.length // Declara variável JavaScript card para reutilizar valor ou resultado.
          ? 'Chamados de suporte recebidos: '+rows.length+' registros recentes.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
          : 'Não há chamados recentes no suporte.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        const list=document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
        list.className='jarvis-admin__tool-results'; // Atribui propriedade, resultado ou associação de chave e valor.
        card.append(list); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        for(const ticket of rows){ // Inicia repetição ou seleção de casos a partir de expressão de controle.
          const item=document.createElement('article'); // Interage com a página, elementos visíveis ou eventos do navegador.
          item.className='jarvis-admin__tool-card'; // Atribui propriedade, resultado ou associação de chave e valor.
          const name=document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
          name.textContent='#'+ticket.id+' · '+ticket.requester_name+' · '+ticket.requester_email; // Atribui propriedade, resultado ou associação de chave e valor.
          const description=document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
          description.textContent='Categoria: '+ticket.category+' · '+ticket.status+' · '+ticket.description; // Atribui propriedade, resultado ou associação de chave e valor.
          const details=actionButton('Ver respostas',async button=>{ // Declara variável JavaScript details para reutilizar valor ou resultado.
            button.disabled=true; // Atribui propriedade, resultado ou associação de chave e valor.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
              const response=await api(root.dataset.tools+'?action=support&id='+encodeURIComponent(ticket.id)); // Declara variável JavaScript response para reutilizar valor ou resultado.
              const replies=(response.replies||[]).map(r=>'ADM: '+r.message).join('\n\n'); // Declara variável JavaScript replies para reutilizar valor ou resultado.
              addMessage('assistant','Chamado #'+ticket.id+'\n'+response.ticket.description+ // Continua expressão ou bloco pertencente a função handleAdminCommand.
                '\n\n'+(replies || 'Ainda sem respostas.')); // Declara ou continua um valor literal usado pela instrução em andamento.
            } catch(error) { addMessage('assistant',error.message); } // Captura exceção ou erro para tratar a falha de execução.
            finally { button.disabled=false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
          }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          item.append(name,description,details);list.append(item); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      } catch(error) { addMessage('assistant','Não foi possível consultar o suporte: '+error.message); } // Captura exceção ou erro para tratar a falha de execução.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if(command.type==='unsupported') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      addMessage('assistant','Mensagens podem ser enviadas a candidatos ou empresas, não a vagas.'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Impede continuar quando faltam nome/ID ou quando um suposto ID não é número inteiro positivo seguro.
    if(command.type==='incomplete' || (!command.name && (!Number.isSafeInteger(command.id) || command.id<1))) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      addMessage('assistant','Informe o tipo e um nome/título ou ID. Exemplos: "Exclua a vaga Desenvolvedor PHP" ou "Envie mensagem para empresa Acme dizendo: Olá".'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Se veio um nome sem resultado selecionado, consultar o MySQL.
    // No modo "search" somente exibir resultados, sem ações.
    // Cada opção conserva seu ID verdadeiro e a classificação textual.
    // Até 12 candidatos são mostrados; o ADM escolhe manualmente.
    // Detalhe DevIN: Nomes e títulos podem se repetir: mostra alternativas em vez de escolher automaticamente a primeira.
    if(command.name && !selected || command.type==='search') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      // Detalhe DevIN: Explica que a ordenação por similaridade é heurística; não é uma porcentagem confiável de identificação.
      const resultsCard=chatActionCard('Pesquisando no banco DevIN: "'+(command.name || command.id)+'". '+(command.titleOnly ? 'Consulta literal de título ou ID.' : 'Os resultados abaixo são ordenados por similaridade, não representam uma probabilidade de acerto.')); // Declara variável JavaScript resultsCard para reutilizar valor ou resultado.
      const results=document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
      results.className='jarvis-admin__tool-results'; // Atribui propriedade, resultado ou associação de chave e valor.
      resultsCard.append(results); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      // Detalhe DevIN: Escolhe categorias a consultar: para mensagens só pessoas/empresas; para buscas/exclusões, inclui vagas.
      const kinds=command.kind ? [command.kind] : (command.type==='message' ? ['pessoa','empresa'] : ['pessoa','empresa','vaga']); // Declara variável JavaScript kinds para reutilizar valor ou resultado.
      // Detalhe DevIN: Agrega os candidatos retornados pelo banco; cada item conserva categoria, ID, título e motivo da correspondência.
      const choices=[]; // Declara variável JavaScript choices para reutilizar valor ou resultado.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        // Detalhe DevIN: Consulta cada categoria aprovada separadamente para impedir consulta SQL genérica construída a partir da frase do ADM.
        for(const kind of kinds) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
          const literalTitle = command.type==='search' && kind==='vaga' && command.titleOnly===true; // Declara variável JavaScript literalTitle para reutilizar valor ou resultado.
          const answer=await api(root.dataset.tools+'?action='+(literalTitle?'search':'suggest')+'&kind='+encodeURIComponent(kind)+'&q='+encodeURIComponent(command.name || String(command.id))); // Declara variável JavaScript answer para reutilizar valor ou resultado.
          choices.push(...(literalTitle ? answer.records.map(record=>({...record,kind:'vaga',score:100,match:'Título ou ID encontrado'})) : answer.records)); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      }catch(error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant','Falha na pesquisa de nomes: '+error.message); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      const typeNames={vaga:'Vaga',pessoa:'Candidato',empresa:'Empresa'}; // Declara variável JavaScript typeNames para reutilizar valor ou resultado.
      // Detalhe DevIN: Ordena por relevância e depois ID; empate não elimina candidatos nem dispensa confirmação da identidade.
      choices.sort((x,y)=>y.score-x.score || y.id-x.id); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      // Detalhe DevIN: Quando não há resultados, informa que nada foi encontrado e não tenta inventar ou inferir IDs.
      if(!choices.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const none=document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
        none.textContent='Nenhum registro encontrado. Tente outro nome, parte do título ou pesquise pelo ID.'; // Atribui propriedade, resultado ou associação de chave e valor.
        results.append(none); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      // Detalhe DevIN: Mostra até doze cartões para o ADM comparar registros homônimos, incluindo empresa associada quando disponível.
      for(const record of choices.slice(0,12)) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        const card=document.createElement('article'); // Interage com a página, elementos visíveis ou eventos do navegador.
        card.className='jarvis-admin__tool-card'; // Atribui propriedade, resultado ou associação de chave e valor.
        const title=document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
        title.textContent=typeNames[record.kind]+' #'+record.id+' — '+record.title; // Atribui propriedade, resultado ou associação de chave e valor.
        const desc=document.createElement('small'); // Interage com a página, elementos visíveis ou eventos do navegador.
        desc.textContent=[record.subtitle,record.match].filter(Boolean).join(' · '); // Atribui propriedade, resultado ou associação de chave e valor.
        const controls=document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
        controls.className='jarvis-admin__tool-actions'; // Atribui propriedade, resultado ou associação de chave e valor.
        // Detalhe DevIN: Ver detalhes abre um resumo do registro específico selecionado, sem executar ações de escrita no banco.
        const inspect=actionButton('Ver detalhes',async button=>{ // Declara variável JavaScript inspect para reutilizar valor ou resultado.
          button.disabled=true; // Atribui propriedade, resultado ou associação de chave e valor.
          try{ // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhe DevIN: Consulta dados limitados do registro pelo ID real; o frontend apenas apresenta o resumo retornado pelo backend.
            const data=await api(root.dataset.tools+'?action=inspect&kind='+encodeURIComponent(record.kind)+'&id='+encodeURIComponent(record.id)); // Declara variável JavaScript data para reutilizar valor ou resultado.
            const details=document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
            details.textContent=Object.entries(data.record).filter(([key])=>!['id'].includes(key)).map(([key,value])=>key+': '+String(value)).join(' · ').slice(0,850); // Atribui propriedade, resultado ou associação de chave e valor.
            const old=card.querySelector('[data-jarvis-suggest-details]'); // Declara variável JavaScript old para reutilizar valor ou resultado.
            if(old)old.remove(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            details.dataset.jarvisSuggestDetails=''; // Atribui propriedade, resultado ou associação de chave e valor.
            card.append(details); // Continua expressão ou bloco pertencente a função handleAdminCommand.
          }catch(error){addMessage('assistant','Não foi possível consultar detalhes: '+error.message);} // Captura exceção ou erro para tratar a falha de execução.
          finally{button.disabled=false;} // Declara limpeza ou finalização executada ao encerrar a tentativa.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        controls.append(inspect); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        if(command.type!=='search') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          // Detalhe DevIN: Selecionar transforma um resultado de pesquisa em alvo concreto para a ação original, mas ainda não envia nem exclui.
          const choose=actionButton('Selecionar '+typeNames[record.kind].toLowerCase(),async button=>{ // Declara variável JavaScript choose para reutilizar valor ou resultado.
            button.disabled=true; // Atribui propriedade, resultado ou associação de chave e valor.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
              await handleAdminCommand(message,{...command,id:record.id,kind:record.kind,name:''}); // Continua expressão ou bloco pertencente a função handleAdminCommand.
              results.querySelectorAll('button').forEach(item=>{item.disabled=true;}); // Continua expressão ou bloco pertencente a função handleAdminCommand.
            }catch(error){addMessage('assistant','Falha na seleção: '+error.message);button.disabled=false;} // Captura exceção ou erro para tratar a falha de execução.
          }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          controls.append(choose); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        card.append(title,desc,controls);results.append(card); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const toolUrl=root.dataset.tools; // Declara variável JavaScript toolUrl para reutilizar valor ou resultado.
    // Nunca excluir pelo nome recebido em texto: o backend prepara uma
    // prévia do registro já escolhido por ID, com nonce temporário.
    // Só enviar confirm_delete após confirmação e palavra EXCLUIR.
    // A API revalida o registro e registra a operação na auditoria.
    // Detalhe DevIN: Após a escolha, pede ao backend uma prévia vinculada ao administrador e ao registro, sem executar DELETE.
    if(command.type==='delete') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      let preview; // Declara variável JavaScript preview para reutilizar valor ou resultado.
      // Detalhe DevIN: A API gera um nonce efêmero e confirma que o registro ainda existe antes de exibir a opção de exclusão.
      try {preview=(await api(toolUrl,{action:'preview_delete',kind:command.kind,id:command.id})).proposal;} // Inicia bloco de operação com tratamento de possíveis falhas.
      catch(error) {addMessage('assistant','Não foi possível preparar a exclusão: '+error.message);return true;} // Captura exceção ou erro para tratar a falha de execução.
      const record=preview.record; // Declara variável JavaScript record para reutilizar valor ou resultado.
      const card=chatActionCard('Confirme o registro: '+record.kind+' #'+record.id+' — '+record.title+ // Declara variável JavaScript card para reutilizar valor ou resultado.
        '. Exclusão definitiva, sujeita a vínculos no banco. Nenhuma alteração foi feita.'); // Declara ou continua um valor literal usado pela instrução em andamento.
      const controls=document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
      controls.className='jarvis-admin__tool-actions'; // Atribui propriedade, resultado ou associação de chave e valor.
      const cancel=actionButton('Cancelar',async()=>{controls.remove();status.textContent='Exclusão cancelada.';}); // Declara variável JavaScript cancel para reutilizar valor ou resultado.
      // Detalhe DevIN: A exclusão requer clique no botão, janela de confirmação e palavra EXCLUIR; nenhuma resposta da IA pula essas etapas.
      const approve=actionButton('Confirmar exclusão',async button=>{ // Declara variável JavaScript approve para reutilizar valor ou resultado.
        if(!window.confirm('Excluir definitivamente '+record.kind+' #'+record.id+' — '+record.title+'?'))return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if(window.prompt('Digite EXCLUIR para confirmar a exclusão:')!=='EXCLUIR')return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        button.disabled=true; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
          // Detalhe DevIN: Apenas a chamada final pode alterar o banco; o servidor valida nonce, prazo, ID e registra auditoria.
          const result=await api(toolUrl,{action:'confirm_delete',kind:record.kind,id:record.id,confirmation:preview.confirmation,approval:'EXCLUIR'}); // Declara variável JavaScript result para reutilizar valor ou resultado.
          controls.remove(); // Continua expressão ou bloco pertencente a função handleAdminCommand.
          addMessage('assistant',result.message+' ID #'+record.id+'.'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        }catch(error){addMessage('assistant','Exclusão não realizada: '+error.message);controls.remove();} // Captura exceção ou erro para tratar a falha de execução.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      controls.append(approve,cancel);card.append(controls); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Primeiro criar um rascunho para um destinatário de ID confirmado.
    // O ADM pode editar o conteúdo; o envio só ocorre em chamada
    // separada com confirmação explícita ENVIAR.
    // A mensagem não é enviada automaticamente quando o texto é escrito.
    // Detalhe DevIN: Mensagens seguem fluxo próprio: preparar rascunho, mostrar nome da conta, revisar o texto e confirmar o envio.
    if(command.type==='message') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      // Detalhe DevIN: Não cria rascunho vazio nem com mais de 1200 caracteres; solicita um texto válido ao ADM.
      if(!command.body || command.body.length>1200) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant','Informe o texto completo da mensagem, com até 1.200 caracteres. Exemplo: "Envie mensagem para pessoa ID 12 dizendo: Olá, precisamos revisar sua vaga."'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      let draft; // Declara variável JavaScript draft para reutilizar valor ou resultado.
      // Detalhe DevIN: Cria rascunho para um destinatário confirmado, mas não envia a mensagem nem dispara notificação.
      try {draft=(await api(toolUrl,{action:'manual_draft',recipient_type:command.kind,recipient_id:command.id,body:command.body})).draft;} // Inicia bloco de operação com tratamento de possíveis falhas.
      catch(error){addMessage('assistant','Não foi possível preparar a mensagem: '+error.message);return true;} // Captura exceção ou erro para tratar a falha de execução.
      const recipient=draft.recipient; // Declara variável JavaScript recipient para reutilizar valor ou resultado.
      const card=chatActionCard('Rascunho para '+recipient.type+' #'+recipient.id+' — '+recipient.name+ // Declara variável JavaScript card para reutilizar valor ou resultado.
        '. Confira o texto antes de enviar. Nada foi enviado ainda.'); // Declara ou continua um valor literal usado pela instrução em andamento.
      // Detalhe DevIN: Oferece edição final do conteúdo pelo ADM; este texto é o efetivamente revisado antes de enviar.
      const editor=document.createElement('textarea'); // Interage com a página, elementos visíveis ou eventos do navegador.
      editor.rows=4;editor.maxLength=1200;editor.value=draft.body; // Atribui propriedade, resultado ou associação de chave e valor.
      editor.setAttribute('aria-label','Revise a mensagem antes do envio'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      const controls=document.createElement('div');controls.className='jarvis-admin__tool-actions'; // Interage com a página, elementos visíveis ou eventos do navegador.
      const cancel=actionButton('Descartar',async button=>{ // Declara variável JavaScript cancel para reutilizar valor ou resultado.
        button.disabled=true; // Atribui propriedade, resultado ou associação de chave e valor.
        try{await api(toolUrl,{action:'cancel',draft_id:Number(draft.id)});controls.remove();editor.remove();} // Inicia bloco de operação com tratamento de possíveis falhas.
        catch(error){addMessage('assistant','Falha ao descartar: '+error.message);button.disabled=false;} // Captura exceção ou erro para tratar a falha de execução.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      // Detalhe DevIN: Mostra conteúdo e identidade do destinatário, exigindo confirmação humana explícita para uma entrega única.
      const approve=actionButton('Revisar e enviar',async button=>{ // Declara variável JavaScript approve para reutilizar valor ou resultado.
        const body=editor.value.trim(); // Declara variável JavaScript body para reutilizar valor ou resultado.
        if(!body || body.length>1200){addMessage('assistant','Texto inválido.');return;} // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if(!window.confirm('Enviar esta mensagem para '+recipient.name+' (#'+recipient.id+')?\n\n'+body))return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if(window.prompt('Digite ENVIAR para confirmar o envio único:')!=='ENVIAR')return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        button.disabled=true; // Atribui propriedade, resultado ou associação de chave e valor.
        try{ // Inicia bloco de operação com tratamento de possíveis falhas.
          if(body!==draft.body) await api(toolUrl,{action:'revise',draft_id:Number(draft.id),body}); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          // Detalhe DevIN: Envia a mensagem ao outbox do DevIN somente depois de revisão e ENVIAR; erros não são apresentados como sucesso.
          await api(toolUrl,{action:'send',draft_id:Number(draft.id),confirmed:true,approval:'ENVIAR'}); // Continua expressão ou bloco pertencente a função handleAdminCommand.
          controls.remove();editor.readOnly=true; // Continua expressão ou bloco pertencente a função handleAdminCommand.
          addMessage('assistant','Mensagem enviada pelo DevIN a '+recipient.name+' (#'+recipient.id+').'); // Continua expressão ou bloco pertencente a função handleAdminCommand.
        }catch(error){addMessage('assistant','Envio não confirmado: '+error.message);button.disabled=false;} // Captura exceção ou erro para tratar a falha de execução.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      controls.append(approve,cancel);card.append(editor,controls); // Continua expressão ou bloco pertencente a função handleAdminCommand.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return false; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  async function chat(mode, message = '') { // Declara função/método chat, com seus parâmetros e comportamento.
    if (busy) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    busy = true; // Atribui propriedade, resultado ou associação de chave e valor.
    send.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
    status.textContent = 'Consultando...'; // Atribui propriedade, resultado ou associação de chave e valor.
    if (mode === 'chat') addMessage('user', message); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      if (mode === 'chat' && localCaseLog) await localCaseLog.pending; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const data = await api(root.dataset.endpoint, { // Declara variável JavaScript data para reutilizar valor ou resultado.
        mode, message, page: root.dataset.page || 'inicio', conversation_id: conversationId, // Continua expressão ou bloco pertencente a função chat.
        use_history: $('[data-jarvis-use-history]').checked // Continua expressão ou bloco pertencente a função chat.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      addMessage('assistant', data.reply || 'Sem resposta.', data); // Continua expressão ou bloco pertencente a função chat.
      if (mode === 'chat') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        conversationId = Number(data.conversation_id); // Atribui propriedade, resultado ou associação de chave e valor.
        await loadConversations($('[data-jarvis-search]').value.trim()).catch(() => {}); // Captura exceção ou erro para tratar a falha de execução.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      status.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
    } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
      // O erro não é salvo no histórico, pois o provedor não confirmou a resposta.
      const visibleError = 'Falha: ' + error.message; // Declara variável JavaScript visibleError para reutilizar valor ou resultado.
      addMessage('assistant', visibleError); // Continua expressão ou bloco pertencente a função chat.
      if (mode === 'chat') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        saveVisibleMessage('user', message); // Continua expressão ou bloco pertencente a função chat.
        saveVisibleMessage('assistant', visibleError); // Continua expressão ou bloco pertencente a função chat.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      status.textContent = 'Solicitação não concluída.'; // Atribui propriedade, resultado ou associação de chave e valor.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
      busy = false; // Atribui propriedade, resultado ou associação de chave e valor.
      send.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
      if (!panel.hidden && activeTab === 'chat') input.focus(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  const labels = {pending: 'Pendente', in_progress: 'Em análise', done: 'Concluída', cancelled: 'Cancelada'}; // Declara variável JavaScript labels para reutilizar valor ou resultado.
  function taskButton(label, action, id) { // Declara função/método taskButton, com seus parâmetros e comportamento.
    const button = document.createElement('button'); // Interage com a página, elementos visíveis ou eventos do navegador.
    button.type = 'button'; // Atribui propriedade, resultado ou associação de chave e valor.
    button.textContent = label; // Atribui propriedade, resultado ou associação de chave e valor.
    button.dataset.taskAction = action; // Atribui propriedade, resultado ou associação de chave e valor.
    button.dataset.taskId = String(id); // Atribui propriedade, resultado ou associação de chave e valor.
    return button; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function renderTasks(rows) { // Declara função/método renderTasks, com seus parâmetros e comportamento.
    taskList.replaceChildren(); // Continua expressão ou bloco pertencente a função renderTasks.
    if (!rows.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const info = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
      info.className = 'jarvis-admin__tasks-empty'; // Atribui propriedade, resultado ou associação de chave e valor.
      info.textContent = 'Nenhuma atividade registrada.'; // Atribui propriedade, resultado ou associação de chave e valor.
      taskList.append(info); // Continua expressão ou bloco pertencente a função renderTasks.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    rows.forEach(task => { // Continua expressão ou bloco pertencente a função renderTasks.
      const card = document.createElement('article'); // Interage com a página, elementos visíveis ou eventos do navegador.
      card.className = 'jarvis-admin__task'; // Atribui propriedade, resultado ou associação de chave e valor.
      const heading = document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
      heading.textContent = task.title; // Atribui propriedade, resultado ou associação de chave e valor.
      const state = document.createElement('span'); // Interage com a página, elementos visíveis ou eventos do navegador.
      state.className = 'jarvis-admin__task-status'; // Atribui propriedade, resultado ou associação de chave e valor.
      state.textContent = labels[task.status] || task.status; // Atribui propriedade, resultado ou associação de chave e valor.
      const desc = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
      desc.textContent = task.description || 'Sem descrição.'; // Atribui propriedade, resultado ou associação de chave e valor.
      const actions = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
      actions.className = 'jarvis-admin__task-actions'; // Atribui propriedade, resultado ou associação de chave e valor.
      if (task.status === 'pending') actions.append(taskButton('Iniciar análise', 'start', task.id)); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (task.status === 'in_progress') actions.append(taskButton('Concluir registro', 'complete', task.id)); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (['pending', 'in_progress'].includes(task.status)) actions.append(taskButton('Cancelar', 'cancel', task.id)); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      card.append(heading, state, desc, actions); // Continua expressão ou bloco pertencente a função renderTasks.
      taskList.append(card); // Continua expressão ou bloco pertencente a função renderTasks.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  async function loadTasks() { // Declara função/método loadTasks, com seus parâmetros e comportamento.
    taskStatus.textContent = 'Carregando...'; // Atribui propriedade, resultado ou associação de chave e valor.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      const data = await api(root.dataset.tasks); // Declara variável JavaScript data para reutilizar valor ou resultado.
      renderTasks(data.tasks); // Continua expressão ou bloco pertencente a função loadTasks.
      taskStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
    } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
      taskStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.


  // As ferramentas são uma API separada. Nunca há comando de moderação.
  const toolUrl = root.dataset.tools; // Declara variável JavaScript toolUrl para reutilizar valor ou resultado.
  const lookupStatus = $('[data-jarvis-lookup-status]'); // Declara variável JavaScript lookupStatus para reutilizar valor ou resultado.
  const recordResults = $('[data-jarvis-record-results]'); // Declara variável JavaScript recordResults para reutilizar valor ou resultado.
  const analysisArea = $('[data-jarvis-analysis]'); // Declara variável JavaScript analysisArea para reutilizar valor ou resultado.
  const outboxStatus = $('[data-jarvis-outbox-status]'); // Declara variável JavaScript outboxStatus para reutilizar valor ou resultado.
  const outboxList = $('[data-jarvis-outbox-list]'); // Declara variável JavaScript outboxList para reutilizar valor ou resultado.
  const auditStatus = $('[data-jarvis-audit-status]'); // Declara variável JavaScript auditStatus para reutilizar valor ou resultado.
  const auditList = $('[data-jarvis-audit-list]'); // Declara variável JavaScript auditList para reutilizar valor ou resultado.

  function toolNotice(node, text) { node.textContent = String(text); } // Declara função/método toolNotice, com seus parâmetros e comportamento.

  // Reutiliza as métricas locais existentes do dashboard, sem duplicar SQL.
  async function loadAdminOverview() { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const info = $('[data-jarvis-overview-status]'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const list = $('[data-jarvis-overview-list]'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    toolNotice(info, 'Carregando indicadores...'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    try { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      const response = await api(toolUrl + '?action=overview'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      const counts = response.overview || {}; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      const fields = [['pessoas','Candidatos'],['empresas','Empresas'],['vagas','Vagas'], // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        ['candidaturas','Candidaturas'],['contratacoes','Contratações'], // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        ['denuncias_pendentes','Denúncias pendentes'],['suporte_aberto','Chamados abertos']]; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      list.replaceChildren(); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      for (const [key,label] of fields) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        const card = document.createElement('article'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        card.className = 'jarvis-admin__tool-card'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        const heading = document.createElement('strong'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        heading.textContent = label; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        const value = document.createElement('p'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        value.textContent = Number.isFinite(counts[key]) // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          ? new Intl.NumberFormat('pt-BR').format(counts[key]) : 'Indisponível'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        card.append(heading,value); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        list.append(card); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      for (const [page,label] of [['inicio','Estatísticas e visão geral'],['candidatos','Candidatos'], // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        ['posts','Vagas'],['reports','Denúncias'],['suporte','Suporte']]) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        const link = document.createElement('a'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        link.href = 'adm.php?pagina=' + encodeURIComponent(page); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        link.textContent = 'Abrir ' + label; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        link.className = 'jarvis-admin__tool-card'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        list.append(link); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      toolNotice(info, 'Indicadores consultados no MySQL.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    } catch (error) { toolNotice(info, error.message); } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.

  $('[data-jarvis-overview-refresh]').addEventListener('click', () => void loadAdminOverview()); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.

  async function loadDrafts() { // Declara função/método loadDrafts, com seus parâmetros e comportamento.
    toolNotice(outboxStatus, 'Carregando rascunhos...'); // Continua expressão ou bloco pertencente a função loadDrafts.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      const data = await api(toolUrl + '?action=drafts'); // Declara variável JavaScript data para reutilizar valor ou resultado.
      outboxList.replaceChildren(); // Continua expressão ou bloco pertencente a função loadDrafts.
      if (!data.drafts.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const info = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
        info.textContent = 'Nenhuma mensagem preparada.'; // Atribui propriedade, resultado ou associação de chave e valor.
        outboxList.append(info); // Continua expressão ou bloco pertencente a função loadDrafts.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      data.drafts.forEach(row => { // Continua expressão ou bloco pertencente a função loadDrafts.
        const card = document.createElement('article'); // Interage com a página, elementos visíveis ou eventos do navegador.
        card.className = 'jarvis-admin__tool-card'; // Atribui propriedade, resultado ou associação de chave e valor.
        const heading = document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
        heading.textContent = (row.recipient_type === 'pessoa' ? 'Candidato' : 'Empresa') // Atribui propriedade, resultado ou associação de chave e valor.
          + ' #' + row.recipient_id + ' · ' + row.status + ' · ' + (row.source === 'ai' ? 'IA' : 'ADM'); // Continua expressão ou bloco pertencente a função loadDrafts.
        const body = document.createElement('textarea'); // Interage com a página, elementos visíveis ou eventos do navegador.
        body.rows = 4; // Atribui propriedade, resultado ou associação de chave e valor.
        body.maxLength = 1200; // Atribui propriedade, resultado ou associação de chave e valor.
        body.value = row.body; // Atribui propriedade, resultado ou associação de chave e valor.
        body.readOnly = row.status !== 'draft'; // Atribui propriedade, resultado ou associação de chave e valor.
        body.setAttribute('aria-label', 'Conteúdo da mensagem para revisão'); // Continua expressão ou bloco pertencente a função loadDrafts.
        const actions = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
        actions.className = 'jarvis-admin__tool-actions'; // Atribui propriedade, resultado ou associação de chave e valor.
        if (row.status === 'draft' || row.status === 'failed') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          const send = document.createElement('button'); // Interage com a página, elementos visíveis ou eventos do navegador.
          send.type = 'button'; // Atribui propriedade, resultado ou associação de chave e valor.
          send.textContent = 'Revisar e enviar'; // Atribui propriedade, resultado ou associação de chave e valor.
          send.addEventListener('click', async () => { // Registra callback para responder a uma interação ou evento do navegador.
            if (send.disabled) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (row.status === 'draft' && body.value.trim() !== row.body) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
              try { // Inicia bloco de operação com tratamento de possíveis falhas.
                await api(toolUrl, {action:'revise', draft_id:Number(row.id), body:body.value.trim()}); // Continua expressão ou bloco pertencente a função loadDrafts.
              } catch (error) {toolNotice(outboxStatus,error.message);return;} // Captura exceção ou erro para tratar a falha de execução.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            const recipient = (row.recipient_type === 'pessoa' ? 'candidato' : 'empresa') + ' #' + row.recipient_id; // Declara variável JavaScript recipient para reutilizar valor ou resultado.
            const confirmed = window.prompt('Confira o destinatário (' + recipient // Interage com a página, elementos visíveis ou eventos do navegador.
              + ') e o texto acima. Digite ENVIAR para confirmar o envio único:'); // Continua expressão ou bloco pertencente a função loadDrafts.
            if (confirmed !== 'ENVIAR') return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            send.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
              await api(toolUrl, {action:'send', draft_id:Number(row.id), confirmed:true, approval:'ENVIAR'}); // Continua expressão ou bloco pertencente a função loadDrafts.
              toolNotice(outboxStatus, 'Mensagem enviada como Support DevIN.'); // Continua expressão ou bloco pertencente a função loadDrafts.
              await loadDrafts(); // Continua expressão ou bloco pertencente a função loadDrafts.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
              toolNotice(outboxStatus, error.message); // Continua expressão ou bloco pertencente a função loadDrafts.
              send.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          actions.append(send); // Continua expressão ou bloco pertencente a função loadDrafts.
          const cancel = document.createElement('button'); // Interage com a página, elementos visíveis ou eventos do navegador.
          cancel.type = 'button'; // Atribui propriedade, resultado ou associação de chave e valor.
          cancel.textContent = 'Descartar'; // Atribui propriedade, resultado ou associação de chave e valor.
          cancel.addEventListener('click', async () => { // Registra callback para responder a uma interação ou evento do navegador.
            if (!window.confirm('Descartar o rascunho?')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            cancel.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
              await api(toolUrl, {action:'cancel', draft_id:Number(row.id)}); // Continua expressão ou bloco pertencente a função loadDrafts.
              await loadDrafts(); // Continua expressão ou bloco pertencente a função loadDrafts.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
              toolNotice(outboxStatus,error.message);cancel.disabled = false; // Continua expressão ou bloco pertencente a função loadDrafts.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          actions.append(cancel); // Continua expressão ou bloco pertencente a função loadDrafts.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        card.append(heading,body,actions); // Continua expressão ou bloco pertencente a função loadDrafts.
        outboxList.append(card); // Continua expressão ou bloco pertencente a função loadDrafts.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (!data.drafts.length) toolNotice(outboxStatus, ''); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      else if (outboxStatus.textContent === 'Carregando rascunhos...') toolNotice(outboxStatus,''); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } catch (error) {toolNotice(outboxStatus,error.message);} // Captura exceção ou erro para tratar a falha de execução.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  async function loadAudit() { // Declara função/método loadAudit, com seus parâmetros e comportamento.
    toolNotice(auditStatus,'Carregando histórico...'); // Continua expressão ou bloco pertencente a função loadAudit.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      const data = await api(toolUrl + '?action=history'); // Declara variável JavaScript data para reutilizar valor ou resultado.
      auditList.replaceChildren(); // Continua expressão ou bloco pertencente a função loadAudit.
      if (!data.events.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const text = document.createElement('p');text.textContent='Ainda não há ações registradas.'; // Interage com a página, elementos visíveis ou eventos do navegador.
        auditList.append(text); // Continua expressão ou bloco pertencente a função loadAudit.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      data.events.forEach(row => { // Continua expressão ou bloco pertencente a função loadAudit.
        const card=document.createElement('article'); // Interage com a página, elementos visíveis ou eventos do navegador.
        card.className='jarvis-admin__tool-card jarvis-admin__audit-entry'; // Atribui propriedade, resultado ou associação de chave e valor.
        const heading=document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
        heading.textContent=(row.origin === 'ai'?'IA':row.origin === 'admin'?'ADM':'Sistema') // Atribui propriedade, resultado ou associação de chave e valor.
          + ' · ADM #' + row.admin_id + ' · ' + row.event_name + ' · ' + row.status; // Continua expressão ou bloco pertencente a função loadAudit.
        const detail=document.createElement('small'); // Interage com a página, elementos visíveis ou eventos do navegador.
        detail.textContent=row.created_at + ' · ' + row.target_type // Atribui propriedade, resultado ou associação de chave e valor.
          + (row.target_id ? ' #' + row.target_id : ''); // Continua expressão ou bloco pertencente a função loadAudit.
        card.append(heading,detail); // Continua expressão ou bloco pertencente a função loadAudit.
        auditList.append(card); // Continua expressão ou bloco pertencente a função loadAudit.
      }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      toolNotice(auditStatus,''); // Continua expressão ou bloco pertencente a função loadAudit.
    } catch (error) {toolNotice(auditStatus,error.message);} // Captura exceção ou erro para tratar a falha de execução.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  $('[data-jarvis-audit-refresh]').addEventListener('click', () => void loadAudit()); // Registra callback para responder a uma interação ou evento do navegador.
  $('[data-jarvis-lookup-form]').addEventListener('submit', async event => { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    event.preventDefault(); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const submit = event.currentTarget.querySelector('button[type="submit"]'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    if (submit.disabled) return; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    submit.disabled = true; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    submit.textContent = 'Consultando...'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    toolNotice(lookupStatus,'Consultando registros...'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    analysisArea.textContent=''; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    recordResults.replaceChildren(); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const kind=$('[data-jarvis-record-kind]').value; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const query=$('[data-jarvis-record-query]').value.trim(); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    try { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      const data=await api(toolUrl + '?action=search&kind=' + encodeURIComponent(kind) // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        + '&q=' + encodeURIComponent(query)); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      data.records.forEach(record => { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        const card=document.createElement('article'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        card.className='jarvis-admin__tool-card'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        const title=document.createElement('strong'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        title.textContent='#'+record.id+' · '+(record.title||record.name||kind); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        const subtitle=document.createElement('small'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        subtitle.textContent=[record.subtitle,record.motivo,record.status].filter(Boolean).join(' · '); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        const button=document.createElement('button'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        button.type='button';button.textContent='Analisar com IA'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        button.addEventListener('click',async()=>{ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          if (button.disabled) return; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          button.disabled=true; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          toolNotice(lookupStatus,'Analisando registro selecionado...'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          try { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            const result=await api(toolUrl,{ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              action:'analyze',kind,id:Number(record.id), // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              question:$('[data-jarvis-record-question]').value.trim() // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            analysisArea.textContent=result.reply; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            toolNotice(lookupStatus,'Análise concluída. Nenhum dado foi alterado.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          } catch (error) {toolNotice(lookupStatus,error.message);} // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          finally {button.disabled=false;} // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        if (['vaga','pessoa','empresa'].includes(kind)) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          const remove=document.createElement('button'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          remove.type='button'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          remove.textContent='Solicitar exclusão'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          remove.addEventListener('click',async()=>{ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            if (remove.disabled) return; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            remove.disabled=true; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            try { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              const result=await api(toolUrl,{ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
                action:'preview_delete',kind,id:Number(record.id) // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              const proposal=result.proposal; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              const label=proposal.record.kind+' #'+proposal.record.id+' — '+proposal.record.title; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              const agreed=window.confirm('Confirme o registro que deseja excluir:\n'+label+ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
                '\n\nEsta exclusão é definitiva e pode afetar dados relacionados. Continuar?'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              if (!agreed) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
                toolNotice(lookupStatus,'Exclusão cancelada; nenhuma alteração realizada.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
                return; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              const typed=window.prompt('Para excluir '+label+', digite EXCLUIR:'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              if (typed !== 'EXCLUIR') { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
                toolNotice(lookupStatus,'Confirmação recusada. Nenhuma alteração realizada.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
                return; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              const done=await api(toolUrl,{ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
                action:'confirm_delete',kind,id:Number(record.id), // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
                confirmation:proposal.confirmation,approval:typed // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              toolNotice(lookupStatus,done.message); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
              card.remove(); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            } catch(error) {toolNotice(lookupStatus,error.message);} // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
            finally {remove.disabled=false;} // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          card.append(title,subtitle,button,remove); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        } else { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
          card.append(title,subtitle,button); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        recordResults.append(card); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      if (!data.records.length) toolNotice(lookupStatus,'Nenhum resultado encontrado.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      else toolNotice(lookupStatus,'Registros encontrados: '+data.records.length+'.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    } catch (error) {toolNotice(lookupStatus,error.message);} // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    finally { submit.disabled = false; submit.textContent = 'Consultar registros'; } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.

  $('[data-jarvis-compose-form]').addEventListener('submit',async event=>{ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    event.preventDefault(); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const submit=event.target.querySelector('button[type="submit"]'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    if (submit.disabled) return; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    submit.disabled=true; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    const originalText = submit.textContent; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    submit.textContent = 'Gerando rascunho...'; // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    toolNotice(outboxStatus,'Gerando rascunho, sem enviar...'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    try { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      const result=await api(toolUrl,{ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        action:'generate', // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        recipient_type:$('[data-jarvis-recipient-type]').value, // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        recipient_id:Number($('[data-jarvis-recipient-id]').value), // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        brief:$('[data-jarvis-brief]').value.trim() // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      await loadDrafts(); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      toolNotice(outboxStatus,'Rascunho para '+result.draft.recipient.name+ // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
        ' criado. Revise o texto antes de qualquer envio.'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    } catch(error) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
      await loadDrafts(); // Reconciliar possível rascunho criado mesmo após falha de rede.
      toolNotice(outboxStatus,error.message); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    finally {submit.disabled=false;submit.textContent=originalText;} // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  }); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.

  launcher.addEventListener('click', event => { // Registra callback para responder a uma interação ou evento do navegador.
    if (suppressDragClick && event.detail !== 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      suppressDragClick = false; // Atribui propriedade, resultado ou associação de chave e valor.
      event.preventDefault(); // Continua expressão ou bloco pertencente a função loadAudit.
      return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    suppressDragClick = false; // Atribui propriedade, resultado ou associação de chave e valor.
    open(panel.hidden); // Continua expressão ou bloco pertencente a função loadAudit.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  $('[data-jarvis-close]').addEventListener('click', () => open(false)); // Registra callback para responder a uma interação ou evento do navegador.
  $('[data-jarvis-expand]').addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
    const expanded = panel.classList.toggle('is-expanded'); // Declara variável JavaScript expanded para reutilizar valor ou resultado.
    const control = $('[data-jarvis-expand]'); // Declara variável JavaScript control para reutilizar valor ou resultado.
    const label = expanded ? 'Restaurar tamanho' : 'Expandir chat'; // Declara variável JavaScript label para reutilizar valor ou resultado.
    control.setAttribute('aria-label', label); // Continua expressão ou bloco pertencente a função switchConversation.
    control.setAttribute('aria-pressed', String(expanded)); // Continua expressão ou bloco pertencente a função switchConversation.
    control.title = label; // Continua expressão ou bloco pertencente a função loadAudit.
    positionPanelNearLauncher(); // Continua expressão ou bloco pertencente a função loadAudit.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  root.querySelectorAll('[data-jarvis-tab]').forEach(button => button.addEventListener('click', () => tab(button.dataset.jarvisTab))); // Registra callback para responder a uma interação ou evento do navegador.
  $('[data-jarvis-new]').addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
    if (busy || !mayLeaveDraft()) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    clearComposerDraft(); // Registra callback para responder a uma interação ou evento do navegador.
    historyRestored = true; // Atribui propriedade, resultado ou associação de chave e valor.
    localCaseLog = null; // Atribui propriedade, resultado ou associação de chave e valor.
    caseChat?.reset(); // Continua expressão ou bloco pertencente a função loadAudit.
    conversationId = null; // Atribui propriedade, resultado ou associação de chave e valor.
    conversationSelect.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
    clearMessages(); // Continua expressão ou bloco pertencente a função loadAudit.
    status.textContent = 'Nova conversa iniciada.'; // Atribui propriedade, resultado ou associação de chave e valor.
    input.focus(); // Continua expressão ou bloco pertencente a função loadAudit.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  $('[data-jarvis-delete]').addEventListener('click', async () => { // Registra callback para responder a uma interação ou evento do navegador.
    if (busy || !conversationId || !window.confirm('Excluir esta conversa salva?') || !mayLeaveDraft()) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      await api(root.dataset.conversations, {action: 'delete', conversation_id: conversationId}); // Continua expressão ou bloco pertencente a função switchConversation.
      clearComposerDraft(); // Continua expressão ou bloco pertencente a função loadAudit.
      conversationId = null; // Atribui propriedade, resultado ou associação de chave e valor.
      localCaseLog = null; // Isola os registros da conversa recém-excluída.
      caseChat?.reset(); // Não reutiliza o caso selecionado após excluir a conversa.
      clearMessages(); // Continua expressão ou bloco pertencente a função loadAudit.
      await loadConversations($('[data-jarvis-search]').value.trim()); // Continua expressão ou bloco pertencente a função loadAudit.
      status.textContent = 'Conversa excluída.'; // Atribui propriedade, resultado ou associação de chave e valor.
    } catch (error) {status.textContent = error.message;} // Captura exceção ou erro para tratar a falha de execução.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  conversationSelect.addEventListener('change', async () => { // Registra callback para responder a uma interação ou evento do navegador.
    try { await switchConversation(conversationSelect.value); } // Inicia bloco de operação com tratamento de possíveis falhas.
    catch (error) { status.textContent = error.message; } // Captura exceção ou erro para tratar a falha de execução.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  $('[data-jarvis-search]').addEventListener('input', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    window.clearTimeout(searchTimer); // Interage com a página, elementos visíveis ou eventos do navegador.
    const query = event.target.value.trim(); // Declara variável JavaScript query para reutilizar valor ou resultado.
    ++conversationSearchVersion; // Declara variável JavaScript query para reutilizar valor ou resultado.
    searchTimer = window.setTimeout(() => loadConversations(query).catch(error => {status.textContent = error.message;}), 350); // Captura exceção ou erro para tratar a falha de execução.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  $('[data-jarvis-summary]').addEventListener('click', async () => { // Registra callback para responder a uma interação ou evento do navegador.
    if (busy) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (root.dataset.toolsEnabled !== '1') { void chat('summary'); return; } // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    busy = true; // Atribui propriedade, resultado ou associação de chave e valor.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      const data = await api(root.dataset.tools + '?action=overview'); // Declara variável JavaScript data para reutilizar valor ou resultado.
      const overview = data.overview || {}; // Declara variável JavaScript overview para reutilizar valor ou resultado.
      const captions = [['empresas','Empresas'], ['pessoas','Pessoas'], ['vagas','Vagas'], ['candidaturas','Candidaturas'], ['contratacoes','Contratações confirmadas'], ['denuncias_pendentes','Denúncias pendentes'], ['suporte_aberto','Chamados abertos']]; // Declara variável JavaScript captions para reutilizar valor ou resultado.
      const text = 'Resumo verificado do DevIN (MySQL):\n' + captions.map(([key,label]) => label + ': ' + (Number.isFinite(overview[key]) ? new Intl.NumberFormat('pt-BR').format(overview[key]) : 'indisponível')).join('\n'); // Declara variável JavaScript text para reutilizar valor ou resultado.
      addMessage('assistant', text, {source:'local'}); // Continua expressão ou bloco pertencente a função loadAudit.
    } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
      addMessage('assistant', 'Não foi possível consultar agora as estatísticas do MySQL: ' + error.message); // Continua expressão ou bloco pertencente a função loadAudit.
    } finally { busy = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
 // Registra callback para responder a uma interação ou evento do navegador.
  input.addEventListener('input', resize); // Registra callback para responder a uma interação ou evento do navegador.
  input.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      event.preventDefault(); // Continua expressão ou bloco pertencente a função loadAudit.
      $('[data-jarvis-form]').requestSubmit(); // Continua expressão ou bloco pertencente a função loadAudit.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  // Fallback somente para consultas administrativas não reconhecidas pelos parsers locais.
  // Nunca usamos a decisão do modelo para autorização, SQL ou qualquer escrita.
  async function semanticFallback(value) { // Declara função/método semanticFallback, com seus parâmetros e comportamento.
    const semantic = window.DevInJarvisSemantic; // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!semantic?.eligible(value) || !root.dataset.semantic) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      await chat('chat', value); // Continua expressão ou bloco pertencente a função semanticFallback.
      return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    busy = true; // Atribui propriedade, resultado ou associação de chave e valor.
    send.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
    status.textContent = 'Identificando a consulta...'; // Atribui propriedade, resultado ou associação de chave e valor.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      const response = await api(root.dataset.semantic, {message: value}); // Declara variável JavaScript response para reutilizar valor ou resultado.
      const suggestion = semantic.proposed(response.intent); // Declara variável JavaScript suggestion para reutilizar valor ou resultado.
      if (!suggestion) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const text = response.status === 'unavailable' // Declara variável JavaScript text para reutilizar valor ou resultado.
          ? 'A interpretação adicional não está disponível. As consultas locais continuam funcionando. Indique: chamados, vagas, empresas, candidatos, tarefas ou estatísticas.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
          : 'Não identifiquei uma consulta administrativa com segurança. Reformule indicando o tipo de informação ou faça uma pergunta geral ao JARVIS.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        addMessage('user', value); // Continua expressão ou bloco pertencente a função semanticFallback.
        addMessage('assistant', text); // Continua expressão ou bloco pertencente a função semanticFallback.
        saveVisibleMessage('user', value); // Continua expressão ou bloco pertencente a função semanticFallback.
        saveVisibleMessage('assistant', text); // Continua expressão ou bloco pertencente a função semanticFallback.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (suggestion.target === 'case') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!caseChat) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          addMessage('user', value); // Continua expressão ou bloco pertencente a função semanticFallback.
          addMessage('assistant', 'A consulta de casos está indisponível nesta página.'); // Continua expressão ou bloco pertencente a função semanticFallback.
          return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        await caseChat.handle(value, {type: suggestion.type, filter: suggestion.filter}); // Continua expressão ou bloco pertencente a função semanticFallback.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      // O LLM devolve apenas tipo fixo. Identificadores e nomes jamais são aceitos dele.
      addMessage('user', value); // Continua expressão ou bloco pertencente a função semanticFallback.
      saveVisibleMessage('user', value); // Continua expressão ou bloco pertencente a função semanticFallback.
      await handleAdminCommand(value, {type: suggestion.type, kind: suggestion.kind}); // Continua expressão ou bloco pertencente a função semanticFallback.
    } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
      addMessage('user', value); // Continua expressão ou bloco pertencente a função semanticFallback.
      const warning = 'Não foi possível interpretar a frase. Nenhuma ação administrativa foi executada. Tente uma consulta mais específica.'; // Declara variável JavaScript warning para reutilizar valor ou resultado.
      addMessage('assistant', warning); // Continua expressão ou bloco pertencente a função semanticFallback.
      saveVisibleMessage('user', value); // Continua expressão ou bloco pertencente a função semanticFallback.
      saveVisibleMessage('assistant', warning); // Continua expressão ou bloco pertencente a função semanticFallback.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
      status.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
      busy = false; // Atribui propriedade, resultado ou associação de chave e valor.
      send.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Encaminha o ranking ao endpoint de leitura antes do classificador genérico.
  function isJobRankingRequest(value) { // Declara função/método isJobRankingRequest, com seus parâmetros e comportamento.
    let text = String(value).normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/\s+/g,' ').trim(); // Declara variável JavaScript text para reutilizar valor ou resultado.
    // Match the PHP allowlist: a source/privacy qualifier is not a separate intent.
    text = text.replace(/[.!?;,]\s+(?:use (?:a )?consulta (?:do|ao) devin(?: e nao inclua dados pessoais)?|nao inclua dados pessoais|sem dados pessoais|somente dados do devin)[.!?]*$/, ''); // Atribui propriedade, resultado ou associação de chave e valor.
    if (/\b(?:exclua|excluir|apague|remova|envie|mande|publique|altere|crie|como|explique|para mim|meu perfil)\b/.test(text)) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (/^(?:jarvis(?:devin)?[,!: ]*)?(?:qual (?:e )?|quais (?:sao )?)(?:a |as )?vagas? (?:da|do|de|das|dos|na|no) ([\p{L}\p{N}][\p{L}\p{N} &.\x27’-]{0,99}?) (?:tem|possui|possuem|oferece|oferecem|com) (?:o )?maior salario[.!?]?$/u.test(text)) return true; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    return /^(?:jarvis(?:devin)?[,!: ]*)?(?:(?:qual (?:e |sao )?|quais (?:sao )?|mostre |liste |me mostre |encontre |compare |ranking (?:de |das )?)(?:a |as |o |os )?)?(?:(?:melhor(?:es)?|mais bem pagas?) vagas?|vagas? (?:melhor(?:es)? remuneradas?|(?:com|possui|possuem|tem|oferece|oferecem) (?:o )?maior salario|mais bem pagas?))(?: (?:disponivel|disponiveis|ativa|ativas|do devin|no devin))*(?: (?:da|do|de|das|dos|na|no) (?:empresa )?[\p{L}\p{N}][\p{L}\p{N} &.'’-]{0,99})?[.!?]?$/u.test(text); // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  $('[data-jarvis-form]').addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    event.preventDefault(); // Continua expressão ou bloco pertencente a função semanticFallback.
    const value = input.value.trim(); // Declara variável JavaScript value para reutilizar valor ou resultado.
    if (!value || busy) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    input.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
    resize(); // Continua expressão ou bloco pertencente a função semanticFallback.
    if (isJobRankingRequest(value)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      void chat('chat', value); // Continua expressão ou bloco pertencente a função isJobRankingRequest.
    } else if (caseChat?.matches(value)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      busy = true; send.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
      void caseChat.handle(value).catch(error => { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Não foi possível consultar o caso: ' + error.message); // Continua expressão ou bloco pertencente a função semanticFallback.
      }).finally(() => { busy = false; send.disabled = false; }); // Continua expressão ou bloco pertencente a função semanticFallback.
    } else if (parseAdminCommand(value)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (busy) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      busy=true;send.disabled=true; // Atribui propriedade, resultado ou associação de chave e valor.
      void handleAdminCommand(value).catch(error=>{ // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant','Não foi possível processar o comando: '+error.message); // Continua expressão ou bloco pertencente a função semanticFallback.
      }).finally(()=>{busy=false;send.disabled=false;}); // Continua expressão ou bloco pertencente a função semanticFallback.
    } else { // Define ramo alternativo para condição anterior.
      void semanticFallback(value); // Continua expressão ou bloco pertencente a função semanticFallback.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  const taskExamples = { // Declara variável JavaScript taskExamples para reutilizar valor ou resultado.
    reports: { // Continua expressão ou bloco pertencente a função semanticFallback.
      title: 'Analisar denúncias pendentes', // Continua expressão ou bloco pertencente a função semanticFallback.
      description: 'Abrir a aba Reports, revisar os fatos de cada denúncia e registrar uma decisão humana.' // Continua expressão ou bloco pertencente a função semanticFallback.
    }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    jobs: { // Continua expressão ou bloco pertencente a função semanticFallback.
      title: 'Revisar vagas publicadas', // Continua expressão ou bloco pertencente a função semanticFallback.
      description: 'Verificar descrições incompletas, anúncios repetidos e informações inconsistentes na lista de vagas.' // Continua expressão ou bloco pertencente a função semanticFallback.
    }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    metrics: { // Continua expressão ou bloco pertencente a função semanticFallback.
      title: 'Preparar resumo de indicadores', // Continua expressão ou bloco pertencente a função semanticFallback.
      description: 'Conferir a contagem de candidatos, empresas, vagas e denúncias; preparar um relatório para a equipe.' // Continua expressão ou bloco pertencente a função semanticFallback.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  root.querySelectorAll('[data-jarvis-task-example]').forEach(button => { // Continua expressão ou bloco pertencente a função semanticFallback.
    button.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
      const example = taskExamples[button.dataset.jarvisTaskExample]; // Declara variável JavaScript example para reutilizar valor ou resultado.
      if (!example) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const titleField = $('[data-jarvis-task-title]'); // Declara variável JavaScript titleField para reutilizar valor ou resultado.
      const descriptionField = $('[data-jarvis-task-description]'); // Declara variável JavaScript descriptionField para reutilizar valor ou resultado.
      if ((titleField.value.trim() || descriptionField.value.trim()) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          && (titleField.value !== example.title || descriptionField.value !== example.description) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
          && !window.confirm('Substituir o título e a descrição já preenchidos pelo exemplo?')) return; // Interage com a página, elementos visíveis ou eventos do navegador.
      titleField.value = example.title; // Atribui propriedade, resultado ou associação de chave e valor.
      descriptionField.value = example.description; // Atribui propriedade, resultado ou associação de chave e valor.
      taskStatus.textContent = 'Exemplo preenchido. Revise e toque em Adicionar à fila.'; // Atribui propriedade, resultado ou associação de chave e valor.
      $('[data-jarvis-task-title]').focus(); // Continua expressão ou bloco pertencente a função semanticFallback.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  $('[data-jarvis-task-form]').addEventListener('submit', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    event.preventDefault(); // Continua expressão ou bloco pertencente a função semanticFallback.
    const title = $('[data-jarvis-task-title]').value.trim(); // Declara variável JavaScript title para reutilizar valor ou resultado.
    const description = $('[data-jarvis-task-description]').value.trim(); // Declara variável JavaScript description para reutilizar valor ou resultado.
    if (!title) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const button = $('[data-jarvis-task-add]'); // Declara variável JavaScript button para reutilizar valor ou resultado.
    button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      await api(root.dataset.tasks, {action: 'create', title, description}); // Continua expressão ou bloco pertencente a função semanticFallback.
      event.target.reset(); // Continua expressão ou bloco pertencente a função semanticFallback.
      await loadTasks(); // Continua expressão ou bloco pertencente a função semanticFallback.
    } catch (error) {taskStatus.textContent = error.message;} // Captura exceção ou erro para tratar a falha de execução.
    finally {button.disabled = false;} // Declara limpeza ou finalização executada ao encerrar a tentativa.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  taskList.addEventListener('click', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    const button = event.target.closest('[data-task-action]'); // Declara variável JavaScript button para reutilizar valor ou resultado.
    if (!button) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const action = button.dataset.taskAction; // Declara variável JavaScript action para reutilizar valor ou resultado.
    const actionLabel = {start:'iniciar a análise',complete:'concluir o registro',cancel:'cancelar a atividade'}[action]; // Declara variável JavaScript actionLabel para reutilizar valor ou resultado.
    if (!actionLabel || !window.confirm('Confirmar: ' + actionLabel + '? Isto não modifica vagas ou contas.')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
      await api(root.dataset.tasks, {action, task_id: Number(button.dataset.taskId)}); // Continua expressão ou bloco pertencente a função semanticFallback.
      await loadTasks(); // Continua expressão ou bloco pertencente a função semanticFallback.
    } catch (error) {taskStatus.textContent = error.message;button.disabled = false;} // Captura exceção ou erro para tratar a falha de execução.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  document.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
    if (event.key === 'Escape' && !panel.hidden) open(false); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  // O chat, histórico e a fila exigem sessão ADM no backend.
})(); // Continua expressão ou bloco pertencente a função semanticFallback.
