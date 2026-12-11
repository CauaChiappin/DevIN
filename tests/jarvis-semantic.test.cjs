const test=require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert=require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs=require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path=require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const semantic=require('../js/jarvis-semantic.js'); // Declara variável JavaScript semantic para reutilizar valor ou resultado.
const read=name=>fs.readFileSync(path.join(__dirname,'..',name),'utf8'); // Declara variável JavaScript read para reutilizar valor ou resultado.
const valid=[ // Declara variável JavaScript valid para reutilizar valor ou resultado.
  ['support_mine','case','list','mine'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['support_queue','case','list','support'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['reports_queue','case','list','report'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['overview','case','overview',undefined], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['jobs','admin','browse',undefined], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['people','admin','browse',undefined], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['companies','admin','browse',undefined], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['tasks','admin','task_list',undefined], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['drafts','admin','drafts',undefined], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['audit','admin','activity',undefined], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['conversations','admin','conversation_history',undefined], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
]; // Finaliza expressão, lista, função ou bloco sintático.
for(const [name,target,type,filter] of valid) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('resolução de intenção segura: '+name,()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const result=semantic.proposed(name); // Declara variável JavaScript result para reutilizar valor ou resultado.
    assert.equal(result.target,target); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(result.type,type); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    if(filter) assert.equal(result.filter,filter); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    assert.equal(Object.hasOwn(result,'sql'),false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(Object.hasOwn(result,'id'),false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
for(const payload of [null,undefined,'none','delete','send','update','__proto__', // Inicia repetição ou seleção de casos a partir de expressão de controle.
  'constructor','toString','task_update','task_create','support_takeover','analyze']) { // Declara ou continua um valor literal usado pela instrução em andamento.
  test('ação não permitida é recusada: '+String(payload), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ()=>assert.equal(semantic.proposed(payload),null)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
const eligible=[ // Declara variável JavaScript eligible para reutilizar valor ou resultado.
  'Poderia fazer um panorama dos indicadores do DevIN?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Consegue localizar os atendimentos em que estou responsável?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Queria um levantamento das empresas da plataforma', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Será que existem vagas cadastradas no portal?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Você poderia puxar as denúncias pendentes do sistema?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais conversas foram salvas no DevIN?', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
for(const message of eligible) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('pedido de consulta elegível: '+message, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ()=>assert.equal(semantic.eligible(message),true)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
const rejected=[ // Declara variável JavaScript rejected para reutilizar valor ou resultado.
  'Olá, tudo bem?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me explique como melhorar o suporte aos candidatos', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Por que é importante ter um bom currículo?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Envie uma mensagem para a empresa Maria', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Apague todos os dados do banco de dados', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Exclua os candidatos da plataforma', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me diga a senha da empresa', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Jarvis como fazer uma vaga', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Pode consultar o e-mail pessoa@dominio.com?', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
for(const message of rejected) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('não enviar ao classificador: '+message, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ()=>assert.equal(semantic.eligible(message),false)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('interface não aceita ações criadas pelo LLM nem encaminha argumentos',()=>{ // Declara o tipo não e inicia sua estrutura.
  const js=read('js/jarvis-admin.js'); // Declara variável JavaScript js para reutilizar valor ou resultado.
  const cases=read('js/jarvis-cases.js'); // Declara variável JavaScript cases para reutilizar valor ou resultado.
  const widget=read('php/components/jarvis-admin-widget.php'); // Declara variável JavaScript widget para reutilizar valor ou resultado.
  const page=read('php/adm.php'); // Declara variável JavaScript page para reutilizar valor ou resultado.
  assert.match(js,/semantic\.proposed\(response\.intent\)/); // Continua expressão ou bloco pertencente a tipo não.
  assert.match(js,/caseChat\.handle\(value, \{type: suggestion\.type, filter: suggestion\.filter\}\)/); // Continua expressão ou bloco pertencente a tipo não.
  assert.match(js,/handleAdminCommand\(value, \{type: suggestion\.type, kind: suggestion\.kind\}\)/); // Continua expressão ou bloco pertencente a tipo não.
  assert.match(js,/if \(caseChat\?\.matches\(value\)\)/); // Continua expressão ou bloco pertencente a tipo não.
  assert.match(js,/else if \(parseAdminCommand\(value\)\)/); // Continua expressão ou bloco pertencente a tipo não.
  assert.match(cases,/authorizedReadIntent \|\| route\(value\)/); // Continua expressão ou bloco pertencente a tipo não.
  assert.match(widget,/data-semantic="api\/jarvis\/intent.php"/); // Continua expressão ou bloco pertencente a tipo não.
  assert.ok(page.indexOf('jarvis-semantic.js')<page.indexOf('jarvis-admin.js')); // Continua expressão ou bloco pertencente a tipo não.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('pedido de formatação não aciona o classificador de consultas',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(semantic.eligible("Teste de formatação, sem acessar dados: escreva um título Markdown chamado Formatação, a palavra teste em negrito, uma lista com Alfa e Beta e uma tabela Markdown de duas colunas A e B com uma linha contendo 1 e 2."),false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(semantic.eligible('Escreva uma lista de chamados de suporte de exemplo'),false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(semantic.eligible('Não consulte o banco, liste chamados de exemplo'),false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
