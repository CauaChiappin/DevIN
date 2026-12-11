/*
 * REVISÃO DETALHADA DEVIN — tests/jarvis-responsive.test.cjs
 * Finalidade: jarvis responsive.test.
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

const css = fs.readFileSync(path.join(__dirname,'../css/jarvis-admin.css'),'utf8'); // Declara variável JavaScript css para reutilizar valor ou resultado.
const html = fs.readFileSync(path.join(__dirname,'../php/components/jarvis-admin-widget.php'),'utf8'); // Declara variável JavaScript html para reutilizar valor ou resultado.
const js = fs.readFileSync(path.join(__dirname,'../js/jarvis-admin.js'),'utf8'); // Declara variável JavaScript js para reutilizar valor ou resultado.
const dashboardJs = fs.readFileSync(path.join(__dirname,'../js/dashboard.js'),'utf8'); // Declara variável JavaScript dashboardJs para reutilizar valor ou resultado.

// Detalhe DevIN: Método blocks: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis responsive.test. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function blocks(selector) { // Declara função/método blocks, com seus parâmetros e comportamento.
  const normalized = selector.replace(/[.*+?^${}()|[\]\\]/g,'\\$&'); // Declara variável JavaScript normalized para reutilizar valor ou resultado.
  const expression = new RegExp(normalized+'\\s*\\{([^}]+)\\}', 'g'); // Declara variável JavaScript expression para reutilizar valor ou resultado.
  let match; // Declara variável JavaScript match para reutilizar valor ou resultado.
  const result = []; // Declara variável JavaScript result para reutilizar valor ou resultado.
  while ((match = expression.exec(css))) result.push(match[1]); // Inicia repetição ou seleção de casos a partir de expressão de controle.
  return result; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
// Detalhe DevIN: Método hasRule: verifica condições antes de liberar o próximo passo no contexto de jarvis responsive.test. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function hasRule(selector, expression) { // Declara função/método hasRule, com seus parâmetros e comportamento.
  return blocks(selector).some(block => expression.test(block)); // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('envio tem somente um ícone pequeno e descrição acessível', () => { // Continua expressão ou bloco pertencente a função hasRule.
  assert.match(html, /<button[^>]*type="submit"[^>]*aria-label="Enviar mensagem"[^>]*data-jarvis-send>➤<\/button>/); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(js.includes("const send = $('[data-jarvis-send]');")); // Continua expressão ou bloco pertencente a função hasRule.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('formulários do JARVIS não recebem loading genérico do dashboard', () => { // Continua expressão ou bloco pertencente a função hasRule.
  assert.match(dashboardJs, /form\.closest\(['"]\.jarvis-admin['"]\)/); // Continua expressão ou bloco pertencente a função hasRule.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('textarea encolhe e o botão mantém largura estável', () => { // Continua expressão ou bloco pertencente a função hasRule.
  const composer='.jarvis-admin__composer'; // Declara variável JavaScript composer para reutilizar valor ou resultado.
  const textarea='.jarvis-admin__composer textarea'; // Declara variável JavaScript textarea para reutilizar valor ou resultado.
  const button='.jarvis-admin__composer button[data-jarvis-send]'; // Declara variável JavaScript button para reutilizar valor ou resultado.
  assert.ok(hasRule(composer,/min-width\s*:\s*0/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(composer,/width\s*:\s*100%/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(textarea,/min-width\s*:\s*0/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(textarea,/flex\s*:\s*1\s+1\s+0%/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(button,/min-width\s*:\s*44px/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(button,/max-width\s*:\s*44px/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(button,/flex\s*:\s*0\s+0\s+44px/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(button,/overflow\s*:\s*hidden/)); // Continua expressão ou bloco pertencente a função hasRule.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('seleção de conversa e botões de ação não forçam largura do painel', () => { // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__conversation-bar select',/min-width\s*:\s*0/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__conversation-bar button',/max-width\s*:\s*38px/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__quick-actions button',/max-width\s*:\s*100%/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__tool-actions button',/max-width\s*:\s*100%/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.match(css,/\.jarvis-admin__tabs\s*\{[^}]*overflow-x\s*:\s*auto/s); // Continua expressão ou bloco pertencente a função hasRule.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('abas usam grade responsiva sem cortar os títulos', () => { // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__tabs', /grid-template-columns\s*:\s*repeat\(5,\s*minmax\(0,\s*1fr\)\)/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__tabs', /grid-template-columns\s*:\s*repeat\(3,\s*minmax\(0,\s*1fr\)\)/)); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__tabs button', /min-width\s*:\s*0/)); // Continua expressão ou bloco pertencente a função hasRule.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('mobile permanece fullscreen e tem ajuste especial para 320px', () => { // Continua expressão ou bloco pertencente a função hasRule.
  assert.match(css,/@media\s*\(max-width:600px\)/); // Continua expressão ou bloco pertencente a função hasRule.
  assert.match(css,/\.jarvis-admin__panel,\.jarvis-admin__panel\.is-expanded\s*\{[^}]*width:100vw[^}]*height:100dvh/s); // Continua expressão ou bloco pertencente a função hasRule.
  assert.match(css,/@media\s*\(max-width:360px\)/); // Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__composer button[data-jarvis-send]',/width\s*:\s*42px/)); // Continua expressão ou bloco pertencente a função hasRule.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('controle de tamanho mantém botão nativo acionável pelo teclado e atualiza estado',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(html,/<button[^>]*type="button"[^>]*aria-label="Expandir chat"[^>]*aria-pressed="false"[^>]*aria-controls="jarvisAdminPanel"[^>]*data-jarvis-expand/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const start=js.indexOf("  $('[data-jarvis-expand]').addEventListener('click', () => {"); // Registra callback para responder a uma interação ou evento do navegador.
  const end=js.indexOf("\n  });",start)+6; // Declara variável JavaScript end para reutilizar valor ou resultado.
  assert.ok(start>=0 && end>start); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  let expanded=false, callback; // Declara variável JavaScript expanded para reutilizar valor ou resultado.
  const attrs={}; // Declara variável JavaScript attrs para reutilizar valor ou resultado.
  const button={addEventListener(type,fn){assert.equal(type,'click');callback=fn;},setAttribute(k,v){attrs[k]=v;}}; // Declara variável JavaScript button para reutilizar valor ou resultado.
  require('node:vm').runInNewContext(js.slice(start,end),{$:()=>button,panel:{classList:{toggle(){expanded=!expanded;return expanded;}}},positionPanelNearLauncher(){}}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  callback(); assert.equal(attrs['aria-label'],'Restaurar tamanho');assert.equal(attrs['aria-pressed'],'true'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  callback(); assert.equal(attrs['aria-label'],'Expandir chat');assert.equal(attrs['aria-pressed'],'false'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('novo chat preserva rascunho se cancelado e limpa se confirmado',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const vm=require('node:vm'); // Declara variável JavaScript vm para reutilizar valor ou resultado.
  const helper=js.slice(js.indexOf('  function mayLeaveDraft()'),js.indexOf('  async function loadConversation(id)')); // Declara função/método mayLeaveDraft, com seus parâmetros e comportamento.
  const start=js.indexOf("  $('[data-jarvis-new]').addEventListener('click', () => {"); // Registra callback para responder a uma interação ou evento do navegador.
  const end=js.indexOf("\n  });",start)+6; // Declara variável JavaScript end para reutilizar valor ou resultado.
  let callback, approved=false, cleared=0; // Declara variável JavaScript callback para reutilizar valor ou resultado.
  const input={value:'Rascunho de outra conversa',focus(){}}; // Declara variável JavaScript input para reutilizar valor ou resultado.
  const context={input,window:{confirm:()=>approved},resize(){},busy:false,historyRestored:false,localCaseLog:null,caseChat:null,conversationId:24,conversationSelect:{value:'24'},clearMessages(){cleared++;},status:{},$:()=>({addEventListener(_,fn){callback=fn;}})}; // Declara variável JavaScript context para reutilizar valor ou resultado.
  vm.runInNewContext(helper+js.slice(start,end),context); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  callback();assert.equal(input.value,'Rascunho de outra conversa');assert.equal(context.conversationId,24);assert.equal(cleared,0); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  approved=true;callback();assert.equal(input.value,'');assert.equal(context.conversationId,null);assert.equal(cleared,1); // Atribui propriedade, resultado ou associação de chave e valor.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('exemplo de atividade pede confirmação antes de substituir campos',()=>{ // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  const vm=require('node:vm'); // Declara variável JavaScript vm para reutilizar valor ou resultado.
  const start=js.indexOf("  root.querySelectorAll('[data-jarvis-task-example]')"); // Declara variável JavaScript start para reutilizar valor ou resultado.
  const end=js.indexOf("  $('[data-jarvis-task-form]')",start); // Declara variável JavaScript end para reutilizar valor ou resultado.
  let callback,approved=false; // Declara variável JavaScript callback para reutilizar valor ou resultado.
  const title={value:'Título próprio',focus(){}},description={value:'Descrição própria'}; // Declara variável JavaScript title para reutilizar valor ou resultado.
  const button={dataset:{jarvisTaskExample:'jobs'},addEventListener(_,fn){callback=fn;}}; // Declara variável JavaScript button para reutilizar valor ou resultado.
  vm.runInNewContext(js.slice(start,end),{root:{querySelectorAll(){return [button];}},taskExamples:{jobs:{title:'Exemplo',description:'Descrição exemplo'}},taskStatus:{},window:{confirm:()=>approved},$:key=>key.includes('title')?title:description}); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  callback();assert.equal(title.value,'Título próprio');assert.equal(description.value,'Descrição própria'); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  approved=true;callback();assert.equal(title.value,'Exemplo');assert.equal(description.value,'Descrição exemplo'); // Atribui propriedade, resultado ou associação de chave e valor.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('busca de conversas vazia tem mensagem acessível independente',()=>{ // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  assert.match(html,/role="status" aria-live="polite" data-jarvis-search-status/); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  assert.match(js,/Nenhuma conversa encontrada\./); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  assert.match(js,/version !== conversationSearchVersion/); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('troca de conversa pelo histórico ou seletor usa a mesma proteção de rascunho',async()=>{ // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  const vm=require('node:vm'); // Declara variável JavaScript vm para reutilizar valor ou resultado.
  const helper=js.slice(js.indexOf('  function mayLeaveDraft()'),js.indexOf('  async function loadConversation(id)')); // Declara função/método mayLeaveDraft, com seus parâmetros e comportamento.
  let approved=false, loaded=[]; // Declara variável JavaScript approved para reutilizar valor ou resultado.
  const context={input:{value:'texto não enviado'},resize(){},window:{confirm:()=>approved},conversationId:24,conversationSelect:{value:'25'},busy:false,send:{},loadConversation:async id=>{loaded.push(id);}}; // Declara variável JavaScript context para reutilizar valor ou resultado.
  vm.runInNewContext(helper+'\nselect=switchConversation;',context); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  assert.equal(await context.select('25'),false); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  assert.equal(context.conversationSelect.value,'24'); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  assert.deepEqual(loaded,[]); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  approved=true;assert.equal(await context.select('25'),true); // Atribui propriedade, resultado ou associação de chave e valor.
  assert.deepEqual(loaded,['25']);assert.equal(context.input.disabled,false); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  assert.match(js,/await switchConversation\(row\.id\)/); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
  assert.match(js,/await switchConversation\(conversationSelect\.value\)/); // Continua expressão ou bloco pertencente a função mayLeaveDraft.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
