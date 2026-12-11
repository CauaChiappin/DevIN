/*
 * REVISÃO DETALHADA DEVIN — tests/jarvis-dock.test.cjs
 * Finalidade: jarvis dock.test.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
const test = require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const Dock = require('../js/jarvis-dock.js'); // Declara variável JavaScript Dock para reutilizar valor ou resultado.

test('encaixa esquerda e direita pela posição central em pixels', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const l = Dock.snap(110, 500, 390, 844, 62, 62); // Declara variável JavaScript l para reutilizar valor ou resultado.
  const r = Dock.snap(300, 500, 390, 844, 62, 62); // Declara variável JavaScript r para reutilizar valor ou resultado.
  assert.deepEqual({side:l.side,left:l.left,top:l.top},{side:'left',left:12,top:500}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual({side:r.side,left:r.left,top:r.top},{side:'right',left:316,top:500}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(Dock.snap(195, 500, 390, 844, 62, 62).side,'right'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('arraste mantém altura e limita posições para impedir sumiço do botão', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(Dock.snap(-200,-100,320,568,62,62).top,12); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(Dock.snap(999,9999,320,568,62,62).top,494); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(Dock.snap(999,500,320,568,62,62).left,246); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(Dock.snap(-99,500,320,568,62,62).left,12); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('após girar o celular mantém o lado e a altura proporcional', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const original=Dock.snap(300,220,390,844,62,62); // Declara variável JavaScript original para reutilizar valor ou resultado.
  const rotated=Dock.restore({side:original.side,yRatio:original.yRatio},844,390,62,62); // Declara variável JavaScript rotated para reutilizar valor ou resultado.
  assert.equal(rotated.side,'right'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(rotated.left,770); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.ok(rotated.top>=12 && rotated.top<=316); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const back=Dock.restore({side:rotated.side,yRatio:rotated.yRatio},390,844,62,62); // Declara variável JavaScript back para reutilizar valor ou resultado.
  assert.equal(back.top,original.top); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('dados de armazenamento inválidos não permitem fugir da tela', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(Dock.restore({side:'unknown',yRatio:-100},390,844,62,62).side,'left'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(Dock.restore({side:'right',yRatio:Infinity},390,844,62,62).top,770); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(Dock.restore(null,390,844,62,62).top,770); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('botão usa imagem JD real sem legenda visual e mantém acessibilidade', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const component = fs.readFileSync(path.join(__dirname,'../php/components/jarvis-admin-widget.php'),'utf8'); // Declara variável JavaScript component para reutilizar valor ou resultado.
  const launcher=component.match(/<button class="jarvis-admin__launcher"[^>]*>([\s\S]*?)<\/button>/); // Declara variável JavaScript launcher para reutilizar valor ou resultado.
  assert.ok(launcher,'botão do widget existe'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(launcher[0],/aria-label="Abrir JarvisDevIN;/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(launcher[1],/jarvisdevin-jd\.webp/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.doesNotMatch(launcher[1],/jarvis-admin__launcher-label|<span/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const source=fs.readFileSync(path.join(__dirname,'../js/jarvis-admin.js'),'utf8'); // Declara variável JavaScript source para reutilizar valor ou resultado.
  assert.match(source,/pointerdown/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(source,/pointermove/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(source,/pointercancel/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(source,/suppressDragClick/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const image=fs.readFileSync(path.join(__dirname,'../img/jarvisdevin-jd.webp')); // Declara variável JavaScript image para reutilizar valor ou resultado.
  assert.equal(image.toString('ascii',0,4),'RIFF'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(image.toString('ascii',8,12),'WEBP'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
