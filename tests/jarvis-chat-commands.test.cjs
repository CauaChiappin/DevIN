/*
 * REVISÃO DETALHADA DEVIN — tests/jarvis-chat-commands.test.cjs
 * Finalidade: jarvis chat commands.test.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

const test=require('node:test'); // Explicação DevIN: Declara variável JavaScript test para reutilizar valor ou resultado.
const assert=require('node:assert/strict'); // Explicação DevIN: Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs=require('node:fs'); // Explicação DevIN: Declara variável JavaScript fs para reutilizar valor ou resultado.
const vm=require('node:vm'); // Explicação DevIN: Declara variável JavaScript vm para reutilizar valor ou resultado.
// Carrega o JavaScript real do widget; isola apenas o interpretador
// de comandos para validar nomes, IDs, descrições e casos ambíguos.
// Os testes não acessam a produção nem enviam/excluem dados.
const source=fs.readFileSync(require('node:path').join(__dirname,'../js/jarvis-admin.js'),'utf8'); // Explicação DevIN: Declara variável JavaScript source para reutilizar valor ou resultado.
const begin=source.indexOf('  function parseAdminCommand(message) {'); // Explicação DevIN: Declara função/método parseAdminCommand, com seus parâmetros e comportamento.
const finish=source.indexOf('  function chatActionCard(',begin); // Explicação DevIN: Declara função/método chatActionCard, com seus parâmetros e comportamento.
assert.ok(begin>0&&finish>begin,'parser de comandos presente'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
const sandbox={}; // Explicação DevIN: Declara variável JavaScript sandbox para reutilizar valor ou resultado.
vm.runInNewContext(source.slice(begin,finish)+'\nglobalResult=parseAdminCommand;',sandbox); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
const parse=sandbox.globalResult; // Explicação DevIN: Declara variável JavaScript parse para reutilizar valor ou resultado.
test('identifica exclusao explicita de vaga',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Jarvis, exclua a vaga ID 15'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete'); assert.equal(x.kind,'vaga');assert.equal(x.id,15); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('identifica exclusao de pessoa por ID',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Exclua o candidato 23'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.kind,'pessoa');assert.equal(x.id,23); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('identifica rascunho de mensagem sem enviar',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Envie uma mensagem para a empresa ID 8 dizendo: Olá, precisamos conversar.'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'message');assert.equal(x.kind,'empresa');assert.equal(x.id,8); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.body,'Olá, precisamos conversar.'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('solicita ID para pedidos ambíguos',()=>assert.equal(parse('Exclua a empresa').type,'incomplete')); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
test('não intercepta conversas normais',()=>assert.equal(parse('Como analisar candidatos?'),null)); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
test('não aceita envio de mensagem para vaga',()=>assert.equal(parse('Envie mensagem para vaga ID 12 dizendo: teste').type,'unsupported')); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.

test('pesquisa vaga por titulo sem ID',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Jarvis, procure vagas Desenvolvedor PHP'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'search');assert.equal(x.kind,'vaga');assert.equal(x.name,'Desenvolvedor PHP'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('exclusao por titulo exige selecao',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Exclua a vaga Desenvolvedor PHP'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.kind,'vaga');assert.equal(x.id,null); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.name,'Desenvolvedor PHP'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('exclusao de empresa por nome',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Exclua a empresa Exemplo Tecnologia'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.kind,'empresa');assert.equal(x.name,'Exemplo Tecnologia'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('enviar mensagem por nome com texto original preservado',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Mande mensagem para candidata Maria Silva dizendo: Olá, tudo bem?'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'message');assert.equal(x.kind,'pessoa');assert.equal(x.name,'Maria Silva'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.body,'Olá, tudo bem?'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('identificar vaga por ID permanece compativel',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Jarvis, exclua a vaga ID 15'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.id,15); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('busca vaga nome com empresa como resultado depende da selecao, nao da IA',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Pesquise vagas Engenharia de Software'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'search');assert.equal(x.name,'Engenharia de Software'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('mensagem por nome sem informar categoria permite escolher destinatario',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Envie mensagem para Maria Souza dizendo: Olá Maria'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'message');assert.equal(x.kind,null); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.name,'Maria Souza');assert.equal(x.body,'Olá Maria'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('exclusao por nome sem categoria exige escolha de registro',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Exclua Maria Souza'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'delete');assert.equal(x.kind,null);assert.equal(x.id,null); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(x.name,'Maria Souza'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('pesquisa geral por nome sem categoria',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Pesquise Maria Souza'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'search');assert.equal(x.kind,null);assert.equal(x.name,'Maria Souza'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('JARVIS reconhece pedidos de chamados como consulta somente leitura',()=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  const x=parse('Jarvis, mostre os chamados de suporte'); // Explicação DevIN: Declara variável JavaScript x para reutilizar valor ou resultado.
  assert.equal(x.type,'support'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(parse('Listar tickets de suporte').type,'support'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
  assert.equal(parse('Mostre vagas disponíveis').type,'search'); // Explicação DevIN: Continua expressão ou bloco pertencente a função chatActionCard.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.


test('ranking de vagas reconhecido antes do classificador genérico',()=>{
  const start=source.indexOf('  function isJobRankingRequest(value) {');
  const stop=source.indexOf("  $('[data-jarvis-form]').addEventListener", start);
  assert.ok(start>0 && stop>start);
  const scope={};
  vm.runInNewContext(source.slice(start,stop)+'\nrank=isJobRankingRequest;',scope);
  for(const text of ['Melhor vaga disponível','Qual é a melhor vaga?','Jarvis, liste as melhores vagas disponíveis','Vagas com maior salário','Qual vaga da Google tem o maior salário?','Qual vaga da Google tem o maior salario?','Qual é a vaga da Google possui o maior salário?','Qual é a vaga com maior salário da Google?','Qual e a vaga com maior salario da Google?','Melhor vaga da Empresa Inexistente?','Melhor vaga disponível.','Qual vaga possui o maior salário?','Melhor vaga disponível. Use a consulta do DevIN e não inclua dados pessoais.']) assert.equal(scope.rank(text),true);
  for(const text of ['Como escolher a melhor vaga?','Exclua a melhor vaga disponível','Melhor vaga para mim','Melhor vaga disponível. Exclua a vaga.','Melhor vaga disponível. Mostre os dados pessoais.','Qual vaga possui o maior salário para mim?','Qual vaga da Google tem o maior salário para mim?','Exclua a vaga da Google com maior salário']) assert.equal(scope.rank(text),false);
});
test('Markdown seguro usa elementos DOM fixos e nunca interpreta HTML',()=>{
  const start=source.indexOf('  function renderJarvisMarkdown(');
  const stop=source.indexOf('  function addMessage(',start);
  const scope={};
  vm.runInNewContext(source.slice(start,stop)+'\nrender=renderJarvisMarkdown;',scope);
  const doc={
    createElement(tag){return {tag,children:[],textContent:'',append(...nodes){this.children.push(...nodes);}};},
    createTextNode(value){return {tag:'#text',textContent:value,children:[]};}
  };
  const root=doc.createElement('div');root.ownerDocument=doc;
  scope.render(root,'## Título\n**Negrito**\n\n| A | B |\n| --- | --- |\n| 1 | 2 |\n\n- item\n\n<img src=x onerror=alert(1)>');
  const nodes=[];function visit(n){nodes.push(n);n.children.forEach(visit);}visit(root);
  for(const tag of ['h4','strong','table','th','td','ul','li'])assert.ok(nodes.some(n=>n.tag===tag),tag);
  assert.ok(nodes.some(n=>n.tag==='#text'&&n.textContent.includes('<img')));
  assert.ok(!nodes.some(n=>n.tag==='img'));
  assert.doesNotMatch(source.slice(start,stop),/innerHTML|insertAdjacentHTML/);
});

 test('ranking vem antes dos roteadores de casos e busca genérica',()=>{
  const handler=source.slice(source.indexOf("  $('[data-jarvis-form]').addEventListener"));
  const rank=handler.indexOf('if (isJobRankingRequest(value))');
  const cases=handler.indexOf('caseChat?.matches(value)');
  const generic=handler.indexOf('parseAdminCommand(value)');
  const ai=handler.indexOf('semanticFallback(value)');
  assert.ok(rank>=0 && rank<cases && cases<generic && generic<ai);
});
