/**
 * Verificações do contrato visual e de autorização da Central de Suporte.
 * Teste estático complementar: a integração real é validada por MySQL/PHP.
 */
const test = require('node:test'); // Executor nativo dos testes JavaScript.
const assert = require('node:assert/strict'); // Comparações estritas.
const fs = require('node:fs'); // Lê o código-fonte versionado.
const path = require('node:path'); // Evita caminhos dependentes do sistema.
const root = path.resolve(__dirname,'..'); // Localiza o repositório.
const read = name => fs.readFileSync(path.join(root,name),'utf8'); // Carrega arquivo.

test('interface exige assunto e descrição e anexo opcional de 20 MB', () => { // Declara o tipo exige e inicia sua estrutura.
    const page = read('php/components/support-user.php'); // Declara variável JavaScript page para reutilizar valor ou resultado.
    const js = read('js/support-ui.js'); // Declara variável JavaScript js para reutilizar valor ou resultado.
    assert.match(page, /name="category"\s+required/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(page, /name="description"[\s\S]*?required/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(page, /name="attachment"\s+type="file"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /20\s*\*\s*1024\s*\*\s*1024/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(read('php/controllers/SupportDesk.php'), /20\s*\*\s*1024\s*\*\s*1024/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(read('php/support_api.php'), /requireValidCsrf\(\)/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('ADM e usuários acessam suporte por menu e botão de Ajuda', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const admin = read('php/adm.php'); // Declara variável JavaScript admin para reutilizar valor ou resultado.
    assert.match(admin,/adm\.php\?pagina=suporte/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(admin, /support-admin\.php/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(admin,/dashboardIcon\('flag'\)[\s\S]*?Reports/); // Continua expressão ou bloco pertencente a tipo exige.
    for(const page of ['pessoa','empresa']) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        const html = read('php/'+page+'.php'); // Declara variável JavaScript html para reutilizar valor ou resultado.
        assert.match(html, new RegExp('href="'+page+'\\.php\\?pagina=suporte"')); // Continua expressão ou bloco pertencente a tipo exige.
        assert.match(html,/class="support-floating-help"/); // Continua expressão ou bloco pertencente a tipo exige.
        assert.match(html,/dashboardIcon\('lifebuoy'\)/); // Continua expressão ou bloco pertencente a tipo exige.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('Central de Ajuda preserva a sidebar e redireciona acessos antigos', () => { // Verifica regressões na integração ao dashboard.
    const redirect = read('php/suporte.php'); // Compatibilidade com links de suporte já enviados.
    assert.match(redirect, /pagina=suporte/); // Links antigos abrem a área integrada.
    for (const account of ['pessoa', 'empresa']) { // Os dois tipos de usuário devem conservar o menu.
        const dashboard = read('php/' + account + '.php'); // Inspeciona o layout real.
        assert.match(dashboard, /components\/support-user\.php/); // Renderiza o formulário dentro do painel.
        assert.match(dashboard, /class="sidebar"/); // O menu continua presente.
        assert.match(dashboard, /support-ui\.js/); // O histórico de chamados continua funcionando.
    } // Finaliza a verificação dos dashboards.
}); // Finaliza o teste de integração visual.

test('anexos privados e exibição de texto sem HTML dinâmico', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const src=read('js/support-ui.js'); // Declara variável JavaScript src para reutilizar valor ou resultado.
    const api=read('php/support_api.php'); // Declara variável JavaScript api para reutilizar valor ou resultado.
    const desk=read('php/controllers/SupportDesk.php'); // Declara variável JavaScript desk para reutilizar valor ou resultado.
    assert.doesNotMatch(src,/\.innerHTML\s*=/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(src,/textContent\s*=/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(api,/SupportDesk::attachment/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(api,/Content-Disposition:\s*attachment/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(desk,/is_uploaded_file/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(desk,/move_uploaded_file/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(desk,/FILEINFO_MIME_TYPE/); // Continua expressão ou bloco pertencente a tipo exige.
    // O bloqueio versionado vale para todo o diretório storage, mesmo sem arquivo interno.
    assert.match(read('.htaccess'), /RewriteRule \^\(\?:storage/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('ADM responde e usuário recebe canais de notificação independentes', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const api=read('php/support_api.php'); // Declara variável JavaScript api para reutilizar valor ou resultado.
    const desk=read('php/controllers/SupportDesk.php'); // Declara variável JavaScript desk para reutilizar valor ou resultado.
    assert.match(api,/SupportDesk::reply/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(desk,/appendPlatformChatNotification/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(desk,/MailerHelper::enviar/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(desk,/chat_sent_at/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(desk,/email_sent_at/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(read('php/mensagens_api.php'),/Suporte DevIN/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('JARVIS só consulta a central, sem escrever ou baixar anexos', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const tools=read('php/api/jarvis/admin_tools.php'); // Declara variável JavaScript tools para reutilizar valor ou resultado.
    const chat=read('js/jarvis-admin.js'); // Declara variável JavaScript chat para reutilizar valor ou resultado.
    assert.match(tools,/action==='support'/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(tools,/SupportDesk::listAdmin/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(chat,/action=support/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.doesNotMatch(tools,/action==='support_delete'/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/**
 * Contrato mobile: as duas versões do suporte não podem exigir rolagem
 * horizontal e devem permitir navegação por botões acessíveis ao toque.
 */
test('central do usuário usa abas de chamado e histórico em celulares', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const page = read('php/components/support-user.php'); // Declara variável JavaScript page para reutilizar valor ou resultado.
    const script = read('js/support-ui.js'); // Declara variável JavaScript script para reutilizar valor ou resultado.
    assert.match(page, /data-support-mobile-tabs/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(page, /data-support-mobile-target="create"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(page, /data-support-mobile-target="history"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(page, /data-mobile-view="create"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(page, /data-support-file-preview/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(page, /data-support-description-counter/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(script, /function setMobileView\(view, scroll = false\)/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(script, /loadDetail\(Number\(ticket\.id\), true\)/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(script, /loadDetail\(response\.id, true\)/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('atendimento ADM alterna fila e detalhe e oferece retorno pelo touch', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const admin = read('php/components/support-admin.php'); // Declara variável JavaScript admin para reutilizar valor ou resultado.
    assert.match(admin, /data-support-mobile-target="inbox"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(admin, /data-support-mobile-target="detail"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(admin, /data-support-back/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(admin, /data-mobile-view="inbox"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(read('js/support-ui.js'), /setMobileView\('inbox', true\)/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('layout responsivo possui teclado legível e proteção da barra inferior', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const css = read('css/support.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    assert.match(css, /max-width:\s*767px/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /support-mobile-tabs/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /support-mobile-panels\[data-mobile-view="history"\]/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /support-mobile-panels\[data-mobile-view="detail"\]/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /font-size:\s*16px/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /safe-area-inset-bottom/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /overflow-wrap:\s*anywhere/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/**
 * Regressões mobile: a pessoa deve abrir o atendimento sem rolar toda a lista
 * e o administrador deve poder filtrar a fila e responder com contador claro.
 */
test('a leitura de um chamado recolhe a lista longa somente no celular', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const user = read('php/components/support-user.php'); // Declara variável JavaScript user para reutilizar valor ou resultado.
    const code = read('js/support-ui.js'); // Declara variável JavaScript code para reutilizar valor ou resultado.
    const css = read('css/support.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    assert.match(user, /data-support-history-overview/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(user, /data-support-history-back/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(code, /function setHistoryView\(view\)/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(code, /setHistoryView\('detail'\)/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(code, /setHistoryView\('list'\)/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /data-support-history-view="detail"/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('ADM filtra chamados por situação sem sair da página', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const view = read('php/components/support-admin.php'); // Declara variável JavaScript view para reutilizar valor ou resultado.
    const code = read('js/support-ui.js'); // Declara variável JavaScript code para reutilizar valor ou resultado.
    assert.match(view, /data-support-status-filter/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(view, /value="aberto"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(view, /value="respondido"/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(code, /desiredStatus/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(code, /statusFilter\?\.addEventListener\('change', renderList\)/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('resposta administrativa tem contagem e área de ações móvel', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const view = read('php/components/support-admin.php'); // Declara variável JavaScript view para reutilizar valor ou resultado.
    const code = read('js/support-ui.js'); // Declara variável JavaScript code para reutilizar valor ou resultado.
    const css = read('css/support.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    assert.match(view, /data-support-reply-counter/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(code, /function updateReplyCounter\(\)/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(code, /updateReplyCounter\(\);/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /support-admin-view \.support-actions\s*\{\s*position:\s*sticky/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('tradução do suporte é única e mantém nome, relatos e arquivo privados', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const root = read('php/components/support-user.php'); // Declara variável JavaScript root para reutilizar valor ou resultado.
    const admin = read('php/components/support-admin.php'); // Declara variável JavaScript admin para reutilizar valor ou resultado.
    const locale = read('js/support-locale.js'); // Declara variável JavaScript locale para reutilizar valor ou resultado.
    const global = read('js/dashboard-i18n.js'); // Declara variável JavaScript global para reutilizar valor ou resultado.
    assert.match(root, /translate="no" data-support-root/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(admin, /translate="no" data-support-root/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(locale, /DevINTranslate/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(locale, /data-support-list/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(locale, /tagName === 'STRONG'/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(global, /script, style, textarea, input, \[data-support-root\]/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(root, /data-support-file-name/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(root, /support-file-picker-action/); // Continua expressão ou bloco pertencente a tipo exige.
    for (const role of ['empresa', 'pessoa', 'adm']) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        assert.match(read('php/' + role + '.php'), /support-locale\.js/); // Continua expressão ou bloco pertencente a tipo exige.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('erro do banco identifica migração pendente sem duplicar alerta de formulário', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const api = read('php/support_api.php'); // Declara variável JavaScript api para reutilizar valor ou resultado.
    const service = read('php/controllers/SupportDesk.php'); // Declara variável JavaScript service para reutilizar valor ou resultado.
    const ui = read('js/support-ui.js'); // Declara variável JavaScript ui para reutilizar valor ou resultado.
    assert.match(api, /SUPPORT_SCHEMA_MISSING/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(api, /SUPPORT_UNAVAILABLE/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(service, /SupportSchemaMissingException/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(service, /getCode\(\) === 1146/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(ui, /Não foi possível carregar os chamados/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(ui, /list\.append\(button\(t\('Tentar novamente'/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(ui, /mobilePanels\?\.dataset\.mobileView !== 'create'/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(read('database/migrations/2026_11_17_005_support_center.sql'), /CREATE TABLE IF NOT EXISTS support_tickets/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('suporte ADM diferencia migração pendente de erro comum sem criar tabelas pela interface', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const js = read('js/support-ui.js'); // Declara variável JavaScript js para reutilizar valor ou resultado.
    const css = read('css/support.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    const api = read('php/support_api.php'); // Declara variável JavaScript api para reutilizar valor ou resultado.
    assert.match(api, /SUPPORT_SCHEMA_MISSING/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /failure\.code = String\(data\?\.codigo/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /error\.code === 'SUPPORT_SCHEMA_MISSING'/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /support-setup-notice/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /support-setup-actions/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /2026_11_17_005_support_center\.sql/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /Chamados indisponíveis/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.doesNotMatch(js, /CREATE TABLE|ALTER TABLE|DROP TABLE/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /\.dashboard-shell\.page-suporte \.support-setup-notice/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /\.dashboard-shell\.page-suporte \.support-admin-head/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.


test('ajuda do JARVIS fica exclusivamente no chat', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const page = read('php/components/support-admin.php'); // Declara variável JavaScript page para reutilizar valor ou resultado.
    const ui = read('js/support-ui.js'); // Declara variável JavaScript ui para reutilizar valor ou resultado.
    const chat = read('js/jarvis-cases.js'); // Declara variável JavaScript chat para reutilizar valor ou resultado.
    assert.doesNotMatch(page, /data-support-ai/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.doesNotMatch(ui, /resetAi\(/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(page, /data-support-reply/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(chat, /Pedir parecer ao JARVIS/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(chat, /action:'confirm'/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(chat, /consent/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('suporte ADM no celular ocupa a largura, chat tem seus próprios controles', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const css = read('css/support.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    const jarvis = read('css/jarvis-admin.css'); // Declara variável JavaScript jarvis para reutilizar valor ou resultado.
    assert.match(css, /\.dashboard-shell\.page-suporte > \.lista-area/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /\.dashboard-shell\.page-suporte > \.sidebar/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /@media \(max-width: 767px\)/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(jarvis, /jarvis-admin__case-editor/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(jarvis, /jarvis-admin__case-consent/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(css, /safe-area-inset-bottom/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('caixa de suporte permite representação explícita e filtro minha responsabilidade', () => { // Continua expressão ou bloco pertencente a tipo exige.
    const html = read('php/components/support-admin.php'); // Declara variável JavaScript html para reutilizar valor ou resultado.
    const js = read('js/support-ui.js'); // Declara variável JavaScript js para reutilizar valor ou resultado.
    const php = read('php/support_api.php'); // Declara variável JavaScript php para reutilizar valor ou resultado.
    const service = read('php/controllers/SupportRepresentative.php'); // Declara variável JavaScript service para reutilizar valor ou resultado.
    assert.match(html, /data-support-representative-filter/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(html, /Sob minha responsabilidade/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /assigned_to_me/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /Assumir atendimento/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(js, /window\.confirm/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(php, /SupportRepresentative::assign/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(php, /SupportRepresentative::close/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(service, /FOR UPDATE/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(service, /auditAssignment|function log/); // Continua expressão ou bloco pertencente a tipo exige.
    assert.match(service, /event_type/); // Continua expressão ou bloco pertencente a tipo exige.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
