const test = require('node:test'); // Explicação DevIN: Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Explicação DevIN: Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Explicação DevIN: Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Explicação DevIN: Declara variável JavaScript path para reutilizar valor ou resultado.
const root = path.resolve(__dirname, '..'); // Explicação DevIN: Declara variável JavaScript root para reutilizar valor ou resultado.
const read = file => fs.readFileSync(path.join(root, file), 'utf8'); // Explicação DevIN: Declara variável JavaScript read para reutilizar valor ou resultado.

test('JARVIS centraliza casos no chat, sem IA embutida na tela Suporte', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const support = read('php/components/support-admin.php'); // Explicação DevIN: Declara variável JavaScript support para reutilizar valor ou resultado.
  const ui = read('js/jarvis-admin.js'); // Explicação DevIN: Declara variável JavaScript ui para reutilizar valor ou resultado.
  const widget = read('php/components/jarvis-admin-widget.php'); // Explicação DevIN: Declara variável JavaScript widget para reutilizar valor ou resultado.
  const dashboard = read('php/adm.php'); // Explicação DevIN: Declara variável JavaScript dashboard para reutilizar valor ou resultado.
  assert.doesNotMatch(support, /data-support-ai/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(ui, /DevInJarvisCases/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(ui, /caseChat\?\.matches\(value\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(widget, /data-cases="api\/jarvis\/cases.php"/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(dashboard, /jarvis-cases\.js/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('ferramentas de caso garantem sessão ADM, CSRF, permissão e confirmação separada', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const endpoint = read('php/api/jarvis/cases.php'); // Explicação DevIN: Declara variável JavaScript endpoint para reutilizar valor ou resultado.
  const logic = read('php/controllers/Jarvis/JarvisCaseDesk.php'); // Explicação DevIN: Declara variável JavaScript logic para reutilizar valor ou resultado.
  const chat = read('js/jarvis-cases.js'); // Explicação DevIN: Declara variável JavaScript chat para reutilizar valor ou resultado.
  assert.match(endpoint, /jarvisAdmin\(\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /jarvisCsrf\(\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /hash_equals/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /devin_jarvis_case_pending/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /random_bytes\(24\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /\$action === 'confirm'/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /\$approval/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /SupportDesk::reply\(/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /decideJobReport\(/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(endpoint, /decideProfileReport\(/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(logic, /AdminRolePolicy::requireAction/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(logic, /scope/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(logic, /caseContext/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(chat, /window\.prompt\(/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(chat, /action:'prepare'/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(chat, /action:'confirm'/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.doesNotMatch(chat, /fetch\([^\n]*\bDELETE\b/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('JARVIS aceita prints somente mediante autorização e sem metadados EXIF', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const api = read('php/api/jarvis/cases.php'); // Explicação DevIN: Declara variável JavaScript api para reutilizar valor ou resultado.
  const chat = read('js/jarvis-cases.js'); // Explicação DevIN: Declara variável JavaScript chat para reutilizar valor ou resultado.
  assert.match(api, /\$action === 'vision'/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(api, /imagecreatefromstring/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(api, /imagejpeg\(/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(api, /SupportDesk::attachment\(/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(api, /image\/jpeg/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(api, /4 \* 1024 \* 1024/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(chat, /consent\.checked/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(chat, /X-CSRF-Token/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(chat, /type = 'file'/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(chat, /FormData/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('decisão com sentença humana é preservada nos reports e não muda o fluxo existente', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const jobs = read('php/controllers/JobReports.php'); // Explicação DevIN: Declara variável JavaScript jobs para reutilizar valor ou resultado.
  const people = read('php/controllers/ProfileReports.php'); // Explicação DevIN: Declara variável JavaScript people para reutilizar valor ou resultado.
  for (const source of [jobs, people]) { // Explicação DevIN: Inicia repetição ou seleção de casos a partir de expressão de controle.
    assert.match(source, /\?string \$customParecer = null/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(source, /\$parecer = \$customParecer/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('editor do currículo mantém os dados originais quando ainda não há geração pela IA', () => { // Detalhe DevIN: Protege os candidatos que cadastraram o currículo antes de usar IA.
  const person = read('php/pessoa.php'); // Detalhe DevIN: Confere os dados apresentados no painel do candidato.
  assert.equal((person.match(/\$resumeContent = json_decode\(/g) || []).length, 1, 'A segunda leitura descartava os dados do currículo original'); // Detalhe DevIN: Impede a antiga sobrescrita do editor.
  assert.equal((person.match(/ResumeDocument::find\(\$conn, \$idPessoaAtual\)/g) || []).length, 1, 'A consulta duplicada pode ocultar regressões'); // Detalhe DevIN: Elimina leituras redundantes.
  assert.match(person, /if \(\$resumeContent === \[\] && !empty\(\$curriculoAtual\['id_curriculo'\]\)\)/); // Detalhe DevIN: Exige fallback do currículo manual.
  for (const legacyField of ['grau_de_escolaridade', 'experiencia', 'cursos', 'idiomas']) { // Detalhe DevIN: Abrange todos os campos profissionais do cadastro.
    assert.ok(person.includes("$curriculoAtual['" + legacyField + "']"), legacyField); // Detalhe DevIN: Confirma que os dados originais continuam visíveis.
  } // Detalhe DevIN: Finaliza validação do mapeamento legado.
  assert.match(person, /<textarea name="resume\[<\?= h\(\$field\) \?>\]" maxlength="6000"><\?= h\(\(string\) \(\$resumeContent\[\$field\] \?\? ''\)\) \?><\/textarea>/); // Detalhe DevIN: As textareas devem receber o conteúdo escapado do servidor.
  const preview = person.indexOf('$hasResumePreview ='); // Detalhe DevIN: Identifica o ponto em que a prévia já está montada.
  assert.ok(preview >= 0 && !person.slice(preview).includes('$resumeContent = json_decode(')); // Detalhe DevIN: Impede reintroduzir a limpeza depois do fallback.
}); // Detalhe DevIN: Encerra o teste de regressão do editor.

test('modelo Gemini funcional aparece nas configurações e na geração/revisão de currículo', () => { // Detalhe DevIN: Evita voltar ao modelo que retornava HTTP 404 no servidor.
  const paths = ['php/gerar_curriculo_api.php', 'php/analisar_curriculo_abnt_api.php', 'php/resume_ai_readiness.php', '.env.example', 'docs/ENV_HOSTINGER_MODELO_PREENCHER.txt', 'README.md']; // Detalhe DevIN: Enumera arquivos que devem concordar sobre o modelo.
  for (const file of paths) { // Detalhe DevIN: Revisa cada referência de configuração.
    const content = read(file); // Detalhe DevIN: Recupera o conteúdo local versionado.
    assert.match(content, /gemini-3\.5-flash-lite/, file + ' deve usar o novo modelo'); // Detalhe DevIN: Exige o modelo validado em homologação pela Hostinger.
    assert.doesNotMatch(content, /gemini-2\.5-flash-lite/, file + ' ainda menciona o modelo antigo'); // Detalhe DevIN: Impede regressão para modelo indisponível.
  } // Detalhe DevIN: Finaliza a revisão da lista.
}); // Detalhe DevIN: Termina teste de sincronização Gemini.

test('diagnóstico da IA de currículo não consulta chave nem expõe documento', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const status = read('php/resume_ai_readiness.php'); // Explicação DevIN: Declara variável JavaScript status para reutilizar valor ou resultado.
  const generate = read('php/gerar_curriculo_api.php'); // Explicação DevIN: Declara variável JavaScript generate para reutilizar valor ou resultado.
  const review = read('php/analisar_curriculo_abnt_api.php'); // Explicação DevIN: Declara variável JavaScript review para reutilizar valor ou resultado.
  assert.match(status, /requireWebAuth\('pessoa'\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(status, /DEVIN_GEMINI_API_KEY/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.doesNotMatch(status, /'key'\s*=>\s*\$key|api_key'\s*=>\s*\$key/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(generate, /responseMimeType/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(generate, /ResumeDocument::saveGenerated/); // Detalhe DevIN: Confirma que o currículo gerado é persistido.
  for (const code of ['GEMINI_MODEL', 'GEMINI_ACCESS', 'GEMINI_QUOTA', 'GEMINI_NETWORK', 'GEMINI_REQUEST']) { // Detalhe DevIN: Exige classificação explícita de falhas do Google.
    assert.ok(generate.includes(code), 'Diagnóstico ausente: ' + code); // Detalhe DevIN: Impede o retorno ao erro genérico.
  } // Detalhe DevIN: Fecha validação de erros do Gemini.
  assert.doesNotMatch(generate, /error_log\([^\n]*\$responseBody/); // Detalhe DevIN: Evita vazar conteúdo retornado ou dados pessoais nos logs.
  assert.match(review, /resume_abnt_consent/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(review, /ResumeReviewResult::normalize/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('minha jurisdição é suporte atribuído ao representante, não todos os reports', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const svc = read('php/controllers/Jarvis/JarvisCaseDesk.php'); // Explicação DevIN: Declara variável JavaScript svc para reutilizar valor ou resultado.
  const api = read('php/api/jarvis/cases.php'); // Explicação DevIN: Declara variável JavaScript api para reutilizar valor ou resultado.
  const js = read('js/jarvis-cases.js'); // Explicação DevIN: Declara variável JavaScript js para reutilizar valor ou resultado.
  const migration = read('database/migrations/2026_11_20_008_support_representatives.sql'); // Explicação DevIN: Declara variável JavaScript migration para reutilizar valor ou resultado.
  assert.match(svc, /SupportRepresentative::myTickets/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(svc, /\$scope === 'mine'/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(svc, /\$scope === 'mine' \? \[\]/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(api, /\$_GET\['scope'\]/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(api, /SupportRepresentative::assign/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(read('js/jarvis-intents.js'), /jurisdicao/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(js, /scope=/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(js, /representante/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(js, /'takeover'/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(js, /'release'/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(migration, /support_assignment_events/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  assert.match(migration, /assigned_admin_id/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('detalhes do JARVIS retornam representante igual à fila do suporte', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const source = read('php/controllers/Jarvis/JarvisCaseDesk.php'); // Explicação DevIN: Declara variável JavaScript source para reutilizar valor ou resultado.
  const method = source.slice(source.indexOf('public static function detail(')); // Explicação DevIN: Declara função/método detail, com seus parâmetros e comportamento.
  const body = method.slice(0, method.indexOf("        $table =")); // Explicação DevIN: Declara variável JavaScript body para reutilizar valor ou resultado.
  assert.match(body, /'assigned_admin_id'\s*=>\s*isset\(\$ticket\['assigned_admin_id'\]\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função detail.
  assert.match(body, /'assigned_to_me'\s*=>\s*\(bool\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função detail.
  const listBlock = source.slice(source.indexOf('public static function listing('), source.indexOf('public static function detail(')); // Explicação DevIN: Declara função/método listing, com seus parâmetros e comportamento.
  assert.equal((listBlock.match(/'assigned_admin_id'\s*=>/g) || []).length, 1); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('revisão mobile do JARVIS destaca representante e libera espaço na conversa', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  const css = read('css/jarvis-admin.css'); // Explicação DevIN: Declara variável JavaScript css para reutilizar valor ou resultado.
  const ui = read('js/jarvis-cases.js'); // Explicação DevIN: Declara variável JavaScript ui para reutilizar valor ou resultado.
  assert.match(css, /jarvis-admin__case-assignment/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(css, /\.jarvis-admin\.is-case-focused \.jarvis-admin__tabs/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(css, /\.jarvis-admin\.is-case-focused \.jarvis-admin__search-wrap/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(css, /overflow-x:auto/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(ui, /root\.classList\.add\('is-case-focused'\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(ui, /root\.classList\.remove\('is-case-focused'\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('suportes e representante são interpretados sem rede pelo novo módulo local', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  const intent = require('../js/jarvis-intents.js'); // Explicação DevIN: Declara variável JavaScript intent para reutilizar valor ou resultado.
  const chat = read('js/jarvis-cases.js'); // Explicação DevIN: Declara variável JavaScript chat para reutilizar valor ou resultado.
  assert.deepEqual(intent.classify('Quais são os suportes que eu estou de representante?'), // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
    {type:'list',filter:'mine'}); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.deepEqual(intent.classify('Quais chamados estão na minha jurisdição?'), // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
    {type:'list',filter:'mine'}); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(chat, /DevInJarvisIntents\?\.classify/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(chat, /const filter = requestedFilter \|\| scopeFilter/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('histórico do chat de casos utiliza API protegida e preserva conta ADM', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  const widget = read('js/jarvis-admin.js'); // Explicação DevIN: Declara variável JavaScript widget para reutilizar valor ou resultado.
  const api = read('php/api/jarvis/conversations.php'); // Explicação DevIN: Declara variável JavaScript api para reutilizar valor ou resultado.
  const store = read('php/controllers/Jarvis/ConversationRepository.php'); // Explicação DevIN: Declara variável JavaScript store para reutilizar valor ou resultado.
  assert.match(widget, /function saveVisibleMessage\(/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(widget, /action: 'append'/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(widget, /saveVisibleMessage\('user', message\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(widget, /addMessage: addCaseMessage/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(widget, /if \(restore && !input\.value\.trim\(\) && !busy\) await switchConversation/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(api, /if \(\$action === 'append'\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(api, /ConversationRepository::belongsTo\(\$db, \$adminId, \$conversationId\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(api, /jarvisCsrf\(\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(api, /jarvisLimit\(/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(api, /\$db->begin_transaction\(\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(store, /LIMIT 100/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('modelo gratuito indisponível é recuperado apenas pelo roteador gratuito', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  const provider = read('php/controllers/Jarvis/ModelProvider.php'); // Explicação DevIN: Declara variável JavaScript provider para reutilizar valor ou resultado.
  const env = read('.env.example'); // Explicação DevIN: Declara variável JavaScript env para reutilizar valor ou resultado.
  assert.match(provider, /\$recovery\['model'\] = 'openrouter\/free'/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(provider, /unset\(\$recovery\['models'\]\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(provider, /\$routeIndex > 0 && \$lastReason !== 'model'/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(env, /DEVIN_JARVIS_MODEL=openrouter\/free/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('diagnóstico do modelo expõe somente metadados não secretos ao ADM autenticado', () => { // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  const status = read('php/api/jarvis/readiness.php'); // Explicação DevIN: Declara variável JavaScript status para reutilizar valor ou resultado.
  assert.match(status, /jarvisAdmin\(\)/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(status, /model_diagnostic/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.match(status, /live_provider_checked/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
  assert.doesNotMatch(status, /'api_key'\s*=>|\['DEVIN_JARVIS_API_KEY'\]/); // Explicação DevIN: Continua expressão ou bloco pertencente a função listing.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
