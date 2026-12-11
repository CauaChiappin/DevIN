/*
 * REVISÃO DETALHADA DEVIN — tests/jarvis-chat-commands.test.cjs
 * Finalidade: jarvis chat commands.test.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

const test=require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert=require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs=require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const vm=require('node:vm'); // Declara variável JavaScript vm para reutilizar valor ou resultado.
// Carrega o JavaScript real do widget; isola apenas o interpretador
// de comandos para validar nomes, IDs, descrições e casos ambíguos.
// Os testes não acessam a produção nem enviam/excluem dados.
const source=fs.readFileSync(require('node:path').join(__dirname,'../js/jarvis-admin.js'),'utf8'); // Declara variável JavaScript source para reutilizar valor ou resultado.
const begin=source.indexOf('  function parseAdminCommand(message) {'); // Declara função/método parseAdminCommand, com seus parâmetros e comportamento.
const finish=source.indexOf('  function chatActionCard(',begin); // Declara função/método chatActionCard, com seus parâmetros e comportamento.
assert.ok(begin>0&&finish>begin,'parser de comandos presente'); // Continua expressão ou bloco pertencente a função chatActionCard.
const sandbox={}; // Declara variável JavaScript sandbox para reutilizar valor ou resultado.
vm.runInNewContext(source.slice(begin,finish)+'\nglobalResult=parseAdminCommand;',sandbox); // Continua expressão ou bloco pertencente a função chatActionCard.
const parse=sandbox.globalResult; // Declara variável JavaScript parse para reutilizar valor ou resultado.
test('identifica exclusao explicita de vaga',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Jarvis, exclua a vaga ID 15'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete'); assert.equal(x.kind,'vaga');assert.equal(x.id,15); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('identifica exclusao de pessoa por ID',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Exclua o candidato 23'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.kind,'pessoa');assert.equal(x.id,23); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('identifica rascunho de mensagem sem enviar',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Envie uma mensagem para a empresa ID 8 dizendo: Olá, precisamos conversar.'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'message');assert.equal(x.kind,'empresa');assert.equal(x.id,8); // Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.body,'Olá, precisamos conversar.'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('solicita ID para pedidos ambíguos',()=>assert.equal(parse('Exclua a empresa').type,'incomplete')); // Continua expressão ou bloco pertencente a função chatActionCard.
test('não intercepta conversas normais',()=>assert.equal(parse('Como analisar candidatos?'),null)); // Continua expressão ou bloco pertencente a função chatActionCard.
test('não aceita envio de mensagem para vaga',()=>assert.equal(parse('Envie mensagem para vaga ID 12 dizendo: teste').type,'unsupported')); // Continua expressão ou bloco pertencente a função chatActionCard.

test('pesquisa vaga por titulo sem ID',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Jarvis, procure vagas Desenvolvedor PHP'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'search');assert.equal(x.kind,'vaga');assert.equal(x.name,'Desenvolvedor PHP'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('exclusao por titulo exige selecao',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Exclua a vaga Desenvolvedor PHP'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.kind,'vaga');assert.equal(x.id,null); // Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.name,'Desenvolvedor PHP'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('exclusao de empresa por nome',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Exclua a empresa Exemplo Tecnologia'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.kind,'empresa');assert.equal(x.name,'Exemplo Tecnologia'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('enviar mensagem por nome com texto original preservado',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Mande mensagem para candidata Maria Silva dizendo: Olá, tudo bem?'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'message');assert.equal(x.kind,'pessoa');assert.equal(x.name,'Maria Silva'); // Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.body,'Olá, tudo bem?'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('identificar vaga por ID permanece compativel',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Jarvis, exclua a vaga ID 15'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.id,15); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('busca vaga nome com empresa como resultado depende da selecao, nao da IA',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Pesquise vagas Engenharia de Software'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'search');assert.equal(x.name,'Engenharia de Software'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('mensagem por nome sem informar categoria permite escolher destinatario',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Envie mensagem para Maria Souza dizendo: Olá Maria'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'message');assert.equal(x.kind,null); // Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.name,'Maria Souza');assert.equal(x.body,'Olá Maria'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('exclusao por nome sem categoria exige escolha de registro',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Exclua Maria Souza'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.kind,null);assert.equal(x.id,null); // Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.name,'Maria Souza'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('pesquisa geral por nome sem categoria',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Pesquise Maria Souza'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'search');assert.equal(x.kind,null);assert.equal(x.name,'Maria Souza'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('JARVIS reconhece pedidos de chamados como consulta somente leitura',()=>{ // Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Jarvis, mostre os chamados de suporte'); // Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'support'); // Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(parse('Listar tickets de suporte').type,'support'); // Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(parse('Mostre vagas disponíveis').type,'search'); // Continua expressão ou bloco pertencente a função chatActionCard.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.


test('ranking de vagas reconhecido antes do classificador genérico',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const start=source.indexOf('  function isJobRankingRequest(value) {'); // Declara função/método isJobRankingRequest, com seus parâmetros e comportamento.
  const stop=source.indexOf("  $('[data-jarvis-form]').addEventListener", start); // Declara variável JavaScript stop para reutilizar valor ou resultado.
  assert.ok(start>0 && stop>start); // Continua expressão ou bloco pertencente a função isJobRankingRequest.
  const scope={}; // Declara variável JavaScript scope para reutilizar valor ou resultado.
  vm.runInNewContext(source.slice(start,stop)+'\nrank=isJobRankingRequest;',scope); // Continua expressão ou bloco pertencente a função isJobRankingRequest.
  for(const text of ['Melhor vaga disponível','Qual é a melhor vaga?','Jarvis, liste as melhores vagas disponíveis','Vagas com maior salário','Qual vaga da Google tem o maior salário?','Qual vaga da Google tem o maior salario?','Qual é a vaga da Google possui o maior salário?','Qual é a vaga com maior salário da Google?','Qual e a vaga com maior salario da Google?','Melhor vaga da Empresa Inexistente?','Melhor vaga disponível.','Qual vaga possui o maior salário?','Melhor vaga disponível. Use a consulta do DevIN e não inclua dados pessoais.']) assert.equal(scope.rank(text),true); // Inicia repetição ou seleção de casos a partir de expressão de controle.
  for(const text of ['Como escolher a melhor vaga?','Exclua a melhor vaga disponível','Melhor vaga para mim','Melhor vaga disponível. Exclua a vaga.','Melhor vaga disponível. Mostre os dados pessoais.','Qual vaga possui o maior salário para mim?','Qual vaga da Google tem o maior salário para mim?','Exclua a vaga da Google com maior salário']) assert.equal(scope.rank(text),false); // Inicia repetição ou seleção de casos a partir de expressão de controle.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('Markdown seguro usa elementos DOM fixos e nunca interpreta HTML',()=>{ // Continua expressão ou bloco pertencente a função isJobRankingRequest.
  const start=source.indexOf('  function renderJarvisMarkdown('); // Declara função/método renderJarvisMarkdown, com seus parâmetros e comportamento.
  const stop=source.indexOf('  function addMessage(',start); // Declara função/método addMessage, com seus parâmetros e comportamento.
  const scope={}; // Declara variável JavaScript scope para reutilizar valor ou resultado.
  vm.runInNewContext(source.slice(start,stop)+'\nrender=renderJarvisMarkdown;',scope); // Continua expressão ou bloco pertencente a função addMessage.
  const doc={ // Declara variável JavaScript doc para reutilizar valor ou resultado.
    createElement(tag){return {tag,children:[],textContent:'',append(...nodes){this.children.push(...nodes);}};}, // Continua expressão ou bloco pertencente a função addMessage.
    createTextNode(value){return {tag:'#text',textContent:value,children:[]};} // Continua expressão ou bloco pertencente a função addMessage.
  }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  const root=doc.createElement('div');root.ownerDocument=doc; // Declara variável JavaScript root para reutilizar valor ou resultado.
  scope.render(root,'## Título\n**Negrito**\n\n| A | B |\n| --- | --- |\n| 1 | 2 |\n\n- item\n\n<img src=x onerror=alert(1)>'); // Continua expressão ou bloco pertencente a função addMessage.
  const nodes=[];function visit(n){nodes.push(n);n.children.forEach(visit);}visit(root); // Declara função/método visit, com seus parâmetros e comportamento.
  for(const tag of ['h4','strong','table','th','td','ul','li'])assert.ok(nodes.some(n=>n.tag===tag),tag); // Inicia repetição ou seleção de casos a partir de expressão de controle.
  assert.ok(nodes.some(n=>n.tag==='#text'&&n.textContent.includes('<img'))); // Continua expressão ou bloco pertencente a função visit.
  assert.ok(!nodes.some(n=>n.tag==='img')); // Continua expressão ou bloco pertencente a função visit.
  assert.doesNotMatch(source.slice(start,stop),/innerHTML|insertAdjacentHTML/); // Continua expressão ou bloco pertencente a função visit.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

 test('ranking vem antes dos roteadores de casos e busca genérica',()=>{ // Continua expressão ou bloco pertencente a função visit.
  const handler=source.slice(source.indexOf("  $('[data-jarvis-form]').addEventListener")); // Declara variável JavaScript handler para reutilizar valor ou resultado.
  const rank=handler.indexOf('if (isJobRankingRequest(value))'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
  const cases=handler.indexOf('caseChat?.matches(value)'); // Declara variável JavaScript cases para reutilizar valor ou resultado.
  const generic=handler.indexOf('parseAdminCommand(value)'); // Declara variável JavaScript generic para reutilizar valor ou resultado.
  const ai=handler.indexOf('semanticFallback(value)'); // Declara variável JavaScript ai para reutilizar valor ou resultado.
  assert.ok(rank>=0 && rank<cases && cases<generic && generic<ai); // Continua expressão ou bloco pertencente a função visit.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
