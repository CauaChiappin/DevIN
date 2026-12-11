/*
 * REVISÃO DETALHADA DEVIN — js/jarvis-dock.js
 * Finalidade: jarvis dock.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

/* Geometria pura do encaixe do botão JarvisDevIN, sem dependência do DOM. */
(function (host, factory) { // Define função anônima usada como operação ou callback.
  'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
  const docking = factory(); // Declara variável JavaScript docking para reutilizar valor ou resultado.
  if (typeof module === 'object' && module.exports) module.exports = docking; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
  if (host) host.DevInJarvisDock = docking; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
})(typeof window === 'undefined' ? null : window, function () { // Define função anônima usada como operação ou callback.
  'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
  const MARGIN = 12; // Declara variável JavaScript MARGIN para reutilizar valor ou resultado.
  // Detalhe DevIN: Método clamp: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis dock. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function clamp(value, low, high) { // Declara função/método clamp, com seus parâmetros e comportamento.
    return Math.max(low, Math.min(high, value)); // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  // Detalhe DevIN: Método snap: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis dock. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function snap(centerX, desiredTop, viewportWidth, viewportHeight, width, height, margin = MARGIN) { // Declara função/método snap, com seus parâmetros e comportamento.
    const safeWidth = Math.max(1, viewportWidth); // Declara variável JavaScript safeWidth para reutilizar valor ou resultado.
    const safeHeight = Math.max(1, viewportHeight); // Declara variável JavaScript safeHeight para reutilizar valor ou resultado.
    const safeMargin = Math.max(0, margin); // Declara variável JavaScript safeMargin para reutilizar valor ou resultado.
    const maxLeft = Math.max(0, safeWidth - Math.max(0, width) - safeMargin); // Declara variável JavaScript maxLeft para reutilizar valor ou resultado.
    const maxTop = Math.max(0, safeHeight - Math.max(0, height) - safeMargin); // Declara variável JavaScript maxTop para reutilizar valor ou resultado.
    const leftEdge = Math.min(safeMargin, maxLeft); // Declara variável JavaScript leftEdge para reutilizar valor ou resultado.
    const rightEdge = Math.max(leftEdge, maxLeft); // Declara variável JavaScript rightEdge para reutilizar valor ou resultado.
    const minTop = Math.min(safeMargin, maxTop); // Declara variável JavaScript minTop para reutilizar valor ou resultado.
    const side = centerX < safeWidth / 2 ? 'left' : 'right'; // Declara variável JavaScript side para reutilizar valor ou resultado.
    const top = clamp(desiredTop, minTop, maxTop); // Declara variável JavaScript top para reutilizar valor ou resultado.
    const range = maxTop - minTop; // Declara variável JavaScript range para reutilizar valor ou resultado.
    return { // Retorna ou produz resultado da função, conforme a expressão informada.
      side, // Continua expressão ou bloco pertencente a função snap.
      left: side === 'left' ? leftEdge : rightEdge, // Continua expressão ou bloco pertencente a função snap.
      top, // Continua expressão ou bloco pertencente a função snap.
      yRatio: range > 0 ? (top - minTop) / range : 0 // Continua expressão ou bloco pertencente a função snap.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  // Detalhe DevIN: Método restore: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis dock. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
  function restore(saved, viewportWidth, viewportHeight, width, height, margin = MARGIN) { // Declara função/método restore, com seus parâmetros e comportamento.
    const side = saved && saved.side === 'right' ? 'right' : 'left'; // Declara variável JavaScript side para reutilizar valor ou resultado.
    const ratio = saved && Number.isFinite(saved.yRatio) // Declara variável JavaScript ratio para reutilizar valor ou resultado.
      ? clamp(saved.yRatio, 0, 1) : 1; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const maxTop = Math.max(0, viewportHeight - height - margin); // Declara variável JavaScript maxTop para reutilizar valor ou resultado.
    const minTop = Math.min(margin, maxTop); // Declara variável JavaScript minTop para reutilizar valor ou resultado.
    const top = minTop + ratio * (maxTop - minTop); // Declara variável JavaScript top para reutilizar valor ou resultado.
    return snap(side === 'right' ? viewportWidth : 0, // Retorna ou produz resultado da função, conforme a expressão informada.
      top, viewportWidth, viewportHeight, width, height, margin); // Continua expressão ou bloco pertencente a função restore.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  return {snap, restore, clamp, MARGIN}; // Retorna ou produz resultado da função, conforme a expressão informada.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
