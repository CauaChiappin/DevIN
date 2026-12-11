/**
 * Contratos de layout DevIN para páginas públicas, pessoa, empresa, ADM e Arcade.
 * Estes testes verificam a integração de CSS, cabeçalho, busca e filtros.
 * Não substituem teste visual com navegadores reais e diferentes tamanhos de tela.
 */
const test = require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const root = path.resolve(__dirname, '..'); // Declara variável JavaScript root para reutilizar valor ou resultado.
const read = file => fs.readFileSync(path.join(root, file), 'utf8'); // Declara variável JavaScript read para reutilizar valor ou resultado.
const dashboards = ['php/pessoa.php', 'php/empresa.php', 'php/adm.php']; // Declara variável JavaScript dashboards para reutilizar valor ou resultado.
const publicPages = ['php/login.php', 'php/cadastro_pessoa.php', 'php/cadastro_empresa.php', 'php/arcade.php', 'php/curriculo_abnt.php', 'php/recuperacao.php', 'php/redefinir.php', 'php/curriculo_onboarding.php']; // Declara variável JavaScript publicPages para reutilizar valor ou resultado.
const htmlPages = ['html/index.html', 'html/login.html', 'html/cadastro_pessoa.html', 'html/cadastro_empresa.html', 'html/politica_privacidade.html']; // Declara variável JavaScript htmlPages para reutilizar valor ou resultado.

test('páginas principais compartilham camada visual e viewport móvel', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    for (const file of [...dashboards, ...publicPages, ...htmlPages]) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        const markup = read(file); // Declara variável JavaScript markup para reutilizar valor ou resultado.
        assert.match(markup, /ui-consistency\.css/, file + ' sem CSS comum'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        assert.match(markup, /name=["']viewport["']/, file + ' sem viewport'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        assert.match(markup, /<\/head>/, file + ' sem cabeçalho HTML'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('busca e filtros do dashboard oferecem painel acessível, limpeza e resultados', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const helper = read('php/helpers.php'); // Declara variável JavaScript helper para reutilizar valor ou resultado.
    const js = read('js/dashboard.js'); // Declara variável JavaScript js para reutilizar valor ou resultado.
    assert.match(helper, /role="search"/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(helper, /data-toggle-filters aria-controls=/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(helper, /data-reset-filters disabled/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(helper, /data-visible-results role="status" aria-live="polite"/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(js, /setFilterMenuOpen/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(js, /event\.key !== 'Escape'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(js, /addEventListener\('pointerdown'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(js, /resetFiltersButton\?\.addEventListener\('click'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(js, /localCandidateFilterActive/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(js, /resultLive\.textContent/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    for (const file of dashboards) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        assert.match(read(file), /dashboardListHeader\(/, file + ' sem cabeçalho comum'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('camada responsiva preserva campos sem scroll lateral e estados ocultos', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const css = read('css/ui-consistency.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    assert.match(css, /--devin-ui-accent/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /max-width: 100%/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\[hidden\]\s*\{ display: none !important; \}/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /max-width: 720px/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /max-width: 400px/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /font-size: 16px/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /prefers-reduced-motion/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /chat-app/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /support-main/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /support-admin-view/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /arcade-portal/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /candidate-filters/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('layout desktop usa grade original e preserva painel de estatísticas', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const css = read('css/ui-consistency.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    const dashboardCss = read('css/dashboard.css'); // Declara variável JavaScript dashboardCss para reutilizar valor ou resultado.
    assert.match(dashboardCss, /--sidebar-width:\s*240px/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(dashboardCss, /--sidebar-width:\s*82px/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(dashboardCss, /@media \(min-width: 981px\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\.dashboard-shell\.page-inicio\[data-tipo="adm"\] \{ grid-template-columns: var\(--sidebar-width\) minmax\(0, 1fr\); \}/); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(css, /DEVIN LARGE DISPLAYS 2026/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(css, /@media screen and \(min-width: 1600px\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(css, /@media screen and \(min-width: 2400px\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('sidebar mantém o estado após redimensionar e restaura expansão inicial', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const script = read('js/dashboard.js'); // Declara variável JavaScript script para reutilizar valor ou resultado.
    assert.match(script, /devin-menu-layout-restaurado-20261119/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(script, /let fechado = localStorage\.getItem\('devin-menu-fechado'\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(script, /fechado = novoEstado/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(script, /dashboardShell\.classList\.toggle\('menu-fechado', fechado\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(script, /localStorage\.setItem\('devin-menu-fechado', String\(novoEstado\)\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('ajustes móveis não modificam grades globais nem dependem de lousas', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const css = read('css/ui-consistency.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    assert.match(css, /@media \(max-width: 720px\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /@media \(max-width: 400px\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\[hidden\] \{ display: none !important; \}/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(css, /@media screen and \(min-width: 1024px\) and \(pointer: coarse\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('rodapé da tela Sobre nós fica compacto no celular sem afetar outros painéis', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const css = read('css/dashboard.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    const footer = read('php/components/dashboard-footer.php'); // Declara variável JavaScript footer para reutilizar valor ou resultado.
    assert.match(css, /@media \(max-width: 560px\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\.dashboard-shell\.page-sobre \.dashboard-footer__inner/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\.dashboard-shell\.page-sobre \.dashboard-footer__brand/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\.dashboard-shell\.page-sobre \.dashboard-footer__column:last-of-type/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /grid-template-columns: repeat\(2, minmax\(0, 1fr\)\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(footer, /dashboard-footer__social/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(footer, /dashboard-footer__copyright/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('contratação e retirada usam o mesmo estado efetivo nas duas contas', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const workflow = read('php/controllers/EmploymentWorkflow.php'); // Declara variável JavaScript workflow para reutilizar valor ou resultado.
    const company = read('php/empresa.php'); // Declara variável JavaScript company para reutilizar valor ou resultado.
    const person = read('php/pessoa.php'); // Declara variável JavaScript person para reutilizar valor ou resultado.
    assert.match(workflow, /public static function state\(/); // Define membro, visibilidade ou método de uma classe.
    assert.match(company, /LEFT JOIN devin_employment_confirmations/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(company, /LEFT JOIN devin_application_withdrawals/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(company, /EmploymentWorkflow::assertPending\(/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(company, /\$employmentReady && \$candidato\['estado'\] === 'aprovado'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(person, /EmploymentWorkflow::state\(/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(person, /\$estado === 'aguardando_confirmacao'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(person, /data-detail-tags="Candidatura\|<\?= h\(\$estadoLabel\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('busca limpa o painel selecionado quando o card fica oculto', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const dashboard = read('js/dashboard.js'); // Declara variável JavaScript dashboard para reutilizar valor ou resultado.
    assert.match(dashboard, /card\.hidden && card\.classList\.contains\('selecionado'\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(dashboard, /card\.hidden && card\.classList\.contains\('selecionado'\)\)\)\s*\{(?:\s*\/\/[^\n]*)?\s*clearDetail\(\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('formulários assíncronos não são bloqueados pela navegação global', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const navigation = read('js/site-navigation.js'); // Declara variável JavaScript navigation para reutilizar valor ou resultado.
    const dashboard = read('js/dashboard.js'); // Declara variável JavaScript dashboard para reutilizar valor ou resultado.
    assert.match(navigation, /form\.closest\('#jarvisAdmin, \[data-support-root\]'\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(navigation, /if \(event\.defaultPrevented\) return;/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(dashboard, /form\.closest\('\.jarvis-admin'\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(dashboard, /form\.closest\('\[data-support-root\]'\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
