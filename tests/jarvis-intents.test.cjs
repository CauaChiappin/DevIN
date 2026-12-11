const test = require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const intents = require('../js/jarvis-intents.js'); // Declara variável JavaScript intents para reutilizar valor ou resultado.
const read = p => fs.readFileSync(path.join(__dirname, '..', p), 'utf8'); // Declara variável JavaScript read para reutilizar valor ou resultado.

const sameOwner = [ // Declara variável JavaScript sameOwner para reutilizar valor ou resultado.
  'Quais são os suportes que eu estou de representante?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me mostre os chamados que estão na minha jurisdição', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais são os atendimentos sob minha responsabilidade?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Os tickets que estão comigo', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Você pode puxar minhas solicitações?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais chamados eu assumi?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quem eu estou representando?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Tem algum chamado pra mim?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Mostre os meus atendimentos', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Estou atendendo quais chamados?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais casos estão na minha carteira?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me ajuda com os reports da minha jurisdição', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me traga minha fila de suporte', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me diz os suportes atribuídos a mim', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me mostra os atendimetos que estou atendendo', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Traz os chamdos que assumi', // Declara ou continua um valor literal usado pela instrução em andamento.
  'O que eu to cuidando no suporte?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Lista minhas ocorrências abertas', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais tickets eu tenho para resolver?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais chamados eu estou acompanhando?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Puxa os reportes da minha responsabilidade', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
for (const question of sameOwner) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('intenção local da carteira ADM: ' + question, () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const result = intents.classify(question); // Declara variável JavaScript result para reutilizar valor ou resultado.
    assert.equal(result?.type, 'list'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(result.filter, 'mine'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

const sharedSupport = [ // Declara variável JavaScript sharedSupport para reutilizar valor ou resultado.
  'Liste os chamados de suporte', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais tickets estão abertos?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Mostre todos os atendimentos', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Suporte', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Chamados de suporte', // Declara ou continua um valor literal usado pela instrução em andamento.
  'me ajuda com os suportes', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Consulte as solicitações de atendimento', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quantos chamados existem?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Mostra os suprte', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
for (const question of sharedSupport) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('fila local de suporte: ' + question, () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const result = intents.classify(question); // Declara variável JavaScript result para reutilizar valor ou resultado.
    assert.equal(result?.type, 'list'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(result.filter, 'support'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
const reports = [ // Declara variável JavaScript reports para reutilizar valor ou resultado.
  'Liste as denúncias de vagas', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Mostre os reports pendentes', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais denúncias de perfis estão abertas?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Consulte os reportes dos candidatos', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
for (const question of reports) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('denúncias sob controle de permissão ADM: ' + question, () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const result = intents.classify(question); // Declara variável JavaScript result para reutilizar valor ou resultado.
    assert.equal(result?.type, 'list'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(result.filter, 'report'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

const details = [ // Declara variável JavaScript details para reutilizar valor ou resultado.
  ['Abra o chamado #12', 'support', 12], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Mostre o suporte 7', 'support', 7], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Quero ver atendimento numero 9', 'support', 9], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Consulte denúncia de vaga #16', 'job_report', 16], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Mostre report de perfil #25', 'profile_report', 25], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
]; // Finaliza expressão, lista, função ou bloco sintático.
for (const [question, caseType, id] of details) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('detalhes somente leitura: ' + question, () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.deepEqual(intents.classify(question), {type:'detail', caseType, id}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

const overview = [ // Declara variável JavaScript overview para reutilizar valor ou resultado.
  'Quantas empresas temos cadastradas?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Qual o resumo do DevIN?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me mostre as estatísticas do site', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quantas pessoas temos no portal?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Total de vagas', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
for (const question of overview) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('indicadores locais não passam pela OpenRouter: ' + question, () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(intents.classify(question)?.type, 'overview'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

const negative = [ // Declara variável JavaScript negative para reutilizar valor ou resultado.
  'Bom dia JARVIS!', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Como funciona o suporte?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Me explique o conceito de suporte.', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Como melhorar o atendimento ao cliente?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Como analisar candidatos?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quero procurar vaga de desenvolvedor PHP', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Exclua a vaga ID 15', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Faça uma redação sobre trabalho', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Como instalar o aplicativo?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Envie mensagem para Maria dizendo: olá', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
for (const question of negative) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('não intercepta conversa geral nem ação de outro domínio: ' + question, () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(intents.classify(question), null); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('perguntas ambíguas não consultam banco nem acionam uma decisão', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(intents.classify('Quais pendências eu tenho?')?.type, 'clarify'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(intents.classify('Denúncia #1')?.type, 'clarify'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(intents.classify('Quais denúncias estão na minha jurisdição?')?.type, 'clarify'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(intents.classify('Encerre o chamado')?.type, 'clarify'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('análises sobre caso selecionado continuam exigindo autorização via interface', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const selected = {type:'support',id:1}; // Declara variável JavaScript selected para reutilizar valor ou resultado.
  assert.deepEqual(intents.classify('Analise este caso', {activeCase:selected}), {type:'analyze',draft:false}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Escreva uma resposta para este atendimento', {activeCase:selected}), {type:'analyze',draft:true}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(intents.classify('Bom dia!', {activeCase:selected}), null); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Me ajuda com reports na minha jurisdição', {activeCase:selected}), {type:'list',filter:'mine'}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Mostre meus outros chamados', {activeCase:selected}), {type:'list',filter:'mine'}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Analise o chamado #4', {activeCase:selected}), {type:'detail',caseType:'support',id:4}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('integração: roteador de intenção é carregado antes do módulo de casos e do chat', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const php = read('php/adm.php'); // Declara variável JavaScript php para reutilizar valor ou resultado.
  const first=php.indexOf('js/jarvis-intents.js'); // Declara variável JavaScript first para reutilizar valor ou resultado.
  const second=php.indexOf('js/jarvis-cases.js'); // Declara variável JavaScript second para reutilizar valor ou resultado.
  const third=php.indexOf('js/jarvis-admin.js'); // Declara variável JavaScript third para reutilizar valor ou resultado.
  assert.ok(first>0 && first<second && second<third); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const caseJs=read('js/jarvis-cases.js'); // Declara variável JavaScript caseJs para reutilizar valor ou resultado.
  assert.match(caseJs, /DevInJarvisIntents\?\.classify/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(caseJs, /requestedFilter/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(caseJs, /intent\.type === 'clarify'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(caseJs, /intent\.type === 'overview'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(caseJs, /intent\.type === 'detail'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('pedido de formatação de homologação não abre suporte, mesmo com caso ativo',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const input="Teste de formatação, sem acessar dados: escreva um título Markdown chamado Formatação, a palavra teste em negrito, uma lista com Alfa e Beta e uma tabela Markdown de duas colunas A e B com uma linha contendo 1 e 2."; // Declara variável JavaScript input para reutilizar valor ou resultado.
  assert.equal(intents.classify(input),null); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.equal(intents.classify(input,{activeCase:{type:'support',id:1}}),null); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  for(const text of ['Mostre uma lista com um título chamado Formatação','Escreva uma lista de exemplo sobre chamados de suporte','Mostre a palavra chamado','Crie um texto chamado Suporte','Não consulte o banco, liste chamados de exemplo']) assert.equal(intents.classify(text),null,text); // Inicia repetição ou seleção de casos a partir de expressão de controle.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('consultas reais de suporte permanecem no roteador local',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Mostre os chamados de suporte'),{type:'list',filter:'support'}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Me mostre os chamados da minha jurisdição'),{type:'list',filter:'mine'}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('homologação: contagem de abertos e responsável mais aberto são filtros separados',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Quantos chamados de suporte estão abertos agora?'),{type:'list',filter:'support',status:'aberto',countOnly:true}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Mostre apenas os chamados abertos da minha jurisdição.'),{type:'list',filter:'mine',status:'aberto',countOnly:false}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(intents.classify('Quantos chamados abertos da minha jurisdicao?'),{type:'list',filter:'mine',status:'aberto',countOnly:true}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('suporte: status fechado, respondido, escopo e contagem',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  for(const [query,filter,status,countOnly] of [ // Inicia repetição ou seleção de casos a partir de expressão de controle.
    ['Mostre apenas os chamados de suporte fechados.','support','fechado',false], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['Quantos chamados de suporte estão fechados?','support','fechado',true], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['Mostre os chamados respondidos da minha jurisdição.','mine','respondido',false], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['Quantos chamados respondidos da minha jurisdicao?','mine','respondido',true], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['Liste os chamados encerrados','support','fechado',false], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ]) assert.deepEqual(intents.classify(query),{type:'list',filter,status,countOnly},query); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  for(const query of ['Meus chamados pendentes','Mostre chamados de suporte com status arquivado','Mostre chamados de suporte em andamento','Mostre chamados abertos e fechados','Mostre chamados não fechados','Mostre chamados de suporte com status desconhecido']) assert.equal(intents.classify(query)?.type,'clarify',query); // Inicia repetição ou seleção de casos a partir de expressão de controle.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
