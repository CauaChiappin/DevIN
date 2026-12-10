/*
 * REVISÃO DETALHADA DEVIN — tests/jarvis-responsive.test.cjs
 * Finalidade: jarvis responsive.test.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

'use strict'; // Explicação DevIN: Declara ou continua um valor literal usado pela instrução em andamento.

const test = require('node:test'); // Explicação DevIN: Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Explicação DevIN: Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Explicação DevIN: Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Explicação DevIN: Declara variável JavaScript path para reutilizar valor ou resultado.

const css = fs.readFileSync(path.join(__dirname,'../css/jarvis-admin.css'),'utf8'); // Explicação DevIN: Declara variável JavaScript css para reutilizar valor ou resultado.
const html = fs.readFileSync(path.join(__dirname,'../php/components/jarvis-admin-widget.php'),'utf8'); // Explicação DevIN: Declara variável JavaScript html para reutilizar valor ou resultado.
const js = fs.readFileSync(path.join(__dirname,'../js/jarvis-admin.js'),'utf8'); // Explicação DevIN: Declara variável JavaScript js para reutilizar valor ou resultado.
const dashboardJs = fs.readFileSync(path.join(__dirname,'../js/dashboard.js'),'utf8'); // Explicação DevIN: Declara variável JavaScript dashboardJs para reutilizar valor ou resultado.

// Detalhe DevIN: Método blocks: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis responsive.test. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function blocks(selector) { // Explicação DevIN: Declara função/método blocks, com seus parâmetros e comportamento.
  const normalized = selector.replace(/[.*+?^${}()|[\]\\]/g,'\\$&'); // Explicação DevIN: Declara variável JavaScript normalized para reutilizar valor ou resultado.
  const expression = new RegExp(normalized+'\\s*\\{([^}]+)\\}', 'g'); // Explicação DevIN: Declara variável JavaScript expression para reutilizar valor ou resultado.
  let match; // Explicação DevIN: Declara variável JavaScript match para reutilizar valor ou resultado.
  const result = []; // Explicação DevIN: Declara variável JavaScript result para reutilizar valor ou resultado.
  while ((match = expression.exec(css))) result.push(match[1]); // Explicação DevIN: Inicia repetição ou seleção de casos a partir de expressão de controle.
  return result; // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
// Detalhe DevIN: Método hasRule: verifica condições antes de liberar o próximo passo no contexto de jarvis responsive.test. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function hasRule(selector, expression) { // Explicação DevIN: Declara função/método hasRule, com seus parâmetros e comportamento.
  return blocks(selector).some(block => expression.test(block)); // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('envio tem somente um ícone pequeno e descrição acessível', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.match(html, /<button[^>]*type="submit"[^>]*aria-label="Enviar mensagem"[^>]*data-jarvis-send>➤<\/button>/); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(js.includes("const send = $('[data-jarvis-send]');")); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('formulários do JARVIS não recebem loading genérico do dashboard', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.match(dashboardJs, /form\.closest\(['"]\.jarvis-admin['"]\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('textarea encolhe e o botão mantém largura estável', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  const composer='.jarvis-admin__composer'; // Explicação DevIN: Declara variável JavaScript composer para reutilizar valor ou resultado.
  const textarea='.jarvis-admin__composer textarea'; // Explicação DevIN: Declara variável JavaScript textarea para reutilizar valor ou resultado.
  const button='.jarvis-admin__composer button[data-jarvis-send]'; // Explicação DevIN: Declara variável JavaScript button para reutilizar valor ou resultado.
  assert.ok(hasRule(composer,/min-width\s*:\s*0/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(composer,/width\s*:\s*100%/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(textarea,/min-width\s*:\s*0/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(textarea,/flex\s*:\s*1\s+1\s+0%/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(button,/min-width\s*:\s*44px/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(button,/max-width\s*:\s*44px/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(button,/flex\s*:\s*0\s+0\s+44px/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule(button,/overflow\s*:\s*hidden/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('seleção de conversa e botões de ação não forçam largura do painel', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__conversation-bar select',/min-width\s*:\s*0/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__conversation-bar button',/max-width\s*:\s*38px/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__quick-actions button',/max-width\s*:\s*100%/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__tool-actions button',/max-width\s*:\s*100%/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.match(css,/\.jarvis-admin__tabs\s*\{[^}]*overflow-x\s*:\s*auto/s); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('abas usam grade responsiva sem cortar os títulos', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__tabs', /grid-template-columns\s*:\s*repeat\(5,\s*minmax\(0,\s*1fr\)\)/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__tabs', /grid-template-columns\s*:\s*repeat\(3,\s*minmax\(0,\s*1fr\)\)/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__tabs button', /min-width\s*:\s*0/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('mobile permanece fullscreen e tem ajuste especial para 320px', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.match(css,/@media\s*\(max-width:600px\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.match(css,/\.jarvis-admin__panel,\.jarvis-admin__panel\.is-expanded\s*\{[^}]*width:100vw[^}]*height:100dvh/s); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.match(css,/@media\s*\(max-width:360px\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
  assert.ok(hasRule('.jarvis-admin__composer button[data-jarvis-send]',/width\s*:\s*42px/)); // Explicação DevIN: Continua expressão ou bloco pertencente a função hasRule.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('controle de tamanho mantém botão nativo acionável pelo teclado e atualiza estado',()=>{
  assert.match(html,/<button[^>]*type="button"[^>]*aria-label="Expandir chat"[^>]*aria-pressed="false"[^>]*aria-controls="jarvisAdminPanel"[^>]*data-jarvis-expand/);
  const start=js.indexOf("  $('[data-jarvis-expand]').addEventListener('click', () => {");
  const end=js.indexOf("\n  });",start)+6;
  assert.ok(start>=0 && end>start);
  let expanded=false, callback;
  const attrs={};
  const button={addEventListener(type,fn){assert.equal(type,'click');callback=fn;},setAttribute(k,v){attrs[k]=v;}};
  require('node:vm').runInNewContext(js.slice(start,end),{$:()=>button,panel:{classList:{toggle(){expanded=!expanded;return expanded;}}},positionPanelNearLauncher(){}});
  callback(); assert.equal(attrs['aria-label'],'Restaurar tamanho');assert.equal(attrs['aria-pressed'],'true');
  callback(); assert.equal(attrs['aria-label'],'Expandir chat');assert.equal(attrs['aria-pressed'],'false');
});

test('novo chat preserva rascunho se cancelado e limpa se confirmado',()=>{
  const vm=require('node:vm');
  const helper=js.slice(js.indexOf('  function mayLeaveDraft()'),js.indexOf('  async function loadConversation(id)'));
  const start=js.indexOf("  $('[data-jarvis-new]').addEventListener('click', () => {");
  const end=js.indexOf("\n  });",start)+6;
  let callback, approved=false, cleared=0;
  const input={value:'Rascunho de outra conversa',focus(){}};
  const context={input,window:{confirm:()=>approved},resize(){},busy:false,historyRestored:false,localCaseLog:null,caseChat:null,conversationId:24,conversationSelect:{value:'24'},clearMessages(){cleared++;},status:{},$:()=>({addEventListener(_,fn){callback=fn;}})};
  vm.runInNewContext(helper+js.slice(start,end),context);
  callback();assert.equal(input.value,'Rascunho de outra conversa');assert.equal(context.conversationId,24);assert.equal(cleared,0);
  approved=true;callback();assert.equal(input.value,'');assert.equal(context.conversationId,null);assert.equal(cleared,1);
});
test('exemplo de atividade pede confirmação antes de substituir campos',()=>{
  const vm=require('node:vm');
  const start=js.indexOf("  root.querySelectorAll('[data-jarvis-task-example]')");
  const end=js.indexOf("  $('[data-jarvis-task-form]')",start);
  let callback,approved=false;
  const title={value:'Título próprio',focus(){}},description={value:'Descrição própria'};
  const button={dataset:{jarvisTaskExample:'jobs'},addEventListener(_,fn){callback=fn;}};
  vm.runInNewContext(js.slice(start,end),{root:{querySelectorAll(){return [button];}},taskExamples:{jobs:{title:'Exemplo',description:'Descrição exemplo'}},taskStatus:{},window:{confirm:()=>approved},$:key=>key.includes('title')?title:description});
  callback();assert.equal(title.value,'Título próprio');assert.equal(description.value,'Descrição própria');
  approved=true;callback();assert.equal(title.value,'Exemplo');assert.equal(description.value,'Descrição exemplo');
});
test('busca de conversas vazia tem mensagem acessível independente',()=>{
  assert.match(html,/role="status" aria-live="polite" data-jarvis-search-status/);
  assert.match(js,/Nenhuma conversa encontrada\./);
  assert.match(js,/version !== conversationSearchVersion/);
});

test('troca de conversa pelo histórico ou seletor usa a mesma proteção de rascunho',async()=>{
  const vm=require('node:vm');
  const helper=js.slice(js.indexOf('  function mayLeaveDraft()'),js.indexOf('  async function loadConversation(id)'));
  let approved=false, loaded=[];
  const context={input:{value:'texto não enviado'},resize(){},window:{confirm:()=>approved},conversationId:24,conversationSelect:{value:'25'},busy:false,send:{},loadConversation:async id=>{loaded.push(id);}};
  vm.runInNewContext(helper+'\nselect=switchConversation;',context);
  assert.equal(await context.select('25'),false);
  assert.equal(context.conversationSelect.value,'24');
  assert.deepEqual(loaded,[]);
  approved=true;assert.equal(await context.select('25'),true);
  assert.deepEqual(loaded,['25']);assert.equal(context.input.disabled,false);
  assert.match(js,/await switchConversation\(row\.id\)/);
  assert.match(js,/await switchConversation\(conversationSelect\.value\)/);
});
