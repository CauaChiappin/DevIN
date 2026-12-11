const test=require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert=require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs=require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path=require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const classifier=require('../js/jarvis-admin-natural.js').classify; // Declara variável JavaScript classifier para reutilizar valor ou resultado.
const read=filename=>fs.readFileSync(path.join(__dirname,'..',filename),'utf8'); // Declara variável JavaScript read para reutilizar valor ou resultado.
const examples=[ // Declara variável JavaScript examples para reutilizar valor ou resultado.
  ['Ache a empresa Acme Tecnologia',{type:'search',kind:'empresa',id:null,name:'Acme Tecnologia'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Mostre a empresa ID 8',{type:'search',kind:'empresa',id:8,name:''}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Localize o candidato João Silva',{type:'search',kind:'pessoa',id:null,name:'João Silva'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Me mostre a pessoa Maria Souza',{type:'search',kind:'pessoa',id:null,name:'Maria Souza'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Procure a vaga Desenvolvedor PHP',{type:'search',kind:'vaga',id:null,name:'Desenvolvedor PHP'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Quero ver as vagas disponíveis',{type:'browse',kind:'vaga'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Liste as empresas cadastradas',{type:'browse',kind:'empresa'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Mostre todos os candidatos',{type:'browse',kind:'pessoa'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Quais vagas existem?',{type:'browse',kind:'vaga'}], // Detalhe DevIN: Exige listagem de vagas.
  ['Jarvis, consulte as vagas cadastradas no DevIN e mostre os resultados.',{type:'browse',kind:'vaga'}], // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  ['Mostre as vagas do DevIN',{type:'browse',kind:'vaga'}], // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  ['Consulte todas as vagas cadastradas',{type:'browse',kind:'vaga'}], // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  ['Quais empresas estão cadastradas?',{type:'browse',kind:'empresa'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Mostre o anúncio #15',{type:'search',kind:'vaga',id:15,name:''}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Encontre João Silva',{type:'search',kind:null,id:null,name:'João Silva'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Exclua a vaga 12',{type:'delete',kind:'vaga',id:12,name:''}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Elimine a empresa ID 19',{type:'delete',kind:'empresa',id:19,name:''}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Remova o candidato João Silva',{type:'delete',kind:'pessoa',id:null,name:'João Silva'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Envie mensagem para empresa ID 4 dizendo: Olá, podemos conversar?', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    {type:'message',kind:'empresa',id:4,name:'',body:'Olá, podemos conversar?'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Avise a candidata Maria Silva com o texto: Precisamos atualizar o cadastro', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    {type:'message',kind:'pessoa',id:null,name:'Maria Silva',body:'Precisamos atualizar o cadastro'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Prepare um recado para João Silva: Olá João', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    {type:'message',kind:null,id:null,name:'João Silva',body:'Olá João'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Me mostre minhas tarefas',{type:'task_list'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Quais atividades pendentes?',{type:'task_list'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Crie uma tarefa para revisar as vagas',{type:'task_create',title:'revisar as vagas'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Adicione uma atividade chamada Conferir denúncias',{type:'task_create',title:'Conferir denúncias'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Conclua a tarefa #7',{type:'task_update',action:'complete',id:7}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Inicie a atividade 12',{type:'task_update',action:'start',id:12}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Cancele a tarefa ID 3',{type:'task_update',action:'cancel',id:3}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Quero consultar meus rascunhos',{type:'drafts'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Minhas mensagens preparadas',{type:'drafts'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Mostre o histórico das ações administrativas',{type:'activity'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Auditoria de atividades',{type:'activity'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Meu histórico de conversas',{type:'conversation_history'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  ['Mostre os chats anteriores',{type:'conversation_history'}], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
]; // Finaliza expressão, lista, função ou bloco sintático.
for(const [input,expected] of examples){ // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('roteamento natural seguro: '+input,()=>assert.deepEqual(classifier(input),expected)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
const unaffected=[ // Declara variável JavaScript unaffected para reutilizar valor ou resultado.
  'Olá JARVIS, tudo bem?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Como funciona o currículo?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Preciso de dicas para contratar pessoas.', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Exclua tudo agora!', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Meu relatório de suporte está estranho.', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Escreva um poema sobre empregos.', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Como melhorar as minhas vagas?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Tem como melhorar nossa política de privacidade?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Quais são os atendimentos na minha jurisdição?', // Declara ou continua um valor literal usado pela instrução em andamento.
  'Mostre os chamados de suporte', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
for(const input of unaffected){ // Inicia repetição ou seleção de casos a partir de expressão de controle.
  test('não intercepta mensagem genérica ou encaminhada ao caso: '+input, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ()=>assert.equal(classifier(input),null)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('mensagens nunca são enviadas e exclusões nunca são executadas pelo parser',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const source=read('js/jarvis-admin.js'); // Declara variável JavaScript source para reutilizar valor ou resultado.
  const module=read('js/jarvis-admin-natural.js'); // Declara variável JavaScript module para reutilizar valor ou resultado.
  assert.match(source,/DevInJarvisAdminNatural\?\.classify/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(source,/action:'manual_draft'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(source,/approval:'EXCLUIR'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(source,/approval:'ENVIAR'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(source,/window\.confirm/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.doesNotMatch(module,/fetch\(|XMLHttpRequest|DELETE FROM|localStorage|new Function/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('página carrega o interpretador antes do JARVIS principal',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const php=read('php/adm.php'); // Declara variável JavaScript php para reutilizar valor ou resultado.
  const natural=php.indexOf('js/jarvis-admin-natural.js'); // Declara variável JavaScript natural para reutilizar valor ou resultado.
  const main=php.indexOf('js/jarvis-admin.js'); // Declara variável JavaScript main para reutilizar valor ou resultado.
  assert.ok(natural>=0 && main>natural); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.


test('formulários JARVIS possuem recuperação de estado, timeout e painel ADM', () => { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  const app=read('js/jarvis-admin.js'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  const ui=read('php/components/jarvis-admin-widget.php'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  const api=read('php/api/jarvis/admin_tools.php'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  assert.match(app,/AbortController/); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  assert.match(app,/submit\.disabled = false/); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  assert.match(app,/submit\.disabled=false/); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  assert.match(app,/loadAdminOverview/); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  assert.match(ui,/data-jarvis-tab="overview"/); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  assert.match(ui,/data-jarvis-pane="overview"/); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  assert.match(api,/session_write_close\(\)/); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
}); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.

test('.env.example contém somente comentários e atribuições dotenv', () => { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  const env=read('.env.example'); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  for (const line of env.split(/\r?\n/)) { // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
    assert.ok(!line.trim() || line.trim().startsWith('#') || /^[A-Za-z_][A-Za-z0-9_]*=/.test(line), line); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
  } // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.
}); // Detalhe DevIN: Processa a etapa correspondente do fluxo administrativo.

test('homologação: extrai título original sem categoria ou preposição',()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  for(const question of ['Busque vagas com o título Engenharia de Software.','Pesquise por Engenharia de Software nas vagas.','Busque vagas com o titulo Engenharia de Software','Busque vagas com o título Análise de Sistemas.','Pesquise por Análise de Sistemas nas vagas.']){ // Inicia repetição ou seleção de casos a partir de expressão de controle.
    const name=question.includes('Análise')?'Análise de Sistemas':'Engenharia de Software'; // Declara variável JavaScript name para reutilizar valor ou resultado.
    assert.deepEqual(classifier(question),{type:'search',kind:'vaga',id:null,name,titleOnly:true}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  assert.deepEqual(classifier('Pesquise por ID 24 nas vagas.'),{type:'search',kind:'vaga',id:24,name:'',titleOnly:true}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.deepEqual(classifier('Busque vagas com o título Vaga Inexistente.'),{type:'search',kind:'vaga',id:null,name:'Vaga Inexistente',titleOnly:true}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(read('js/jarvis-admin.js'),/literalTitle\?'search':'suggest'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
