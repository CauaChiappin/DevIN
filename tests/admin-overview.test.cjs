/**
 * Contratos da tela de indicadores administrativos.
 * Verifica isolamento do ADM e consultas somente de leitura.
 */
const test = require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const read = name => fs.readFileSync(path.join(__dirname, '..', name), 'utf8'); // Declara variável JavaScript read para reutilizar valor ou resultado.
test('Início ADM mostra estatísticas sem acesso público', () => { // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const adm = read('php/adm.php'); // Declara variável JavaScript adm para reutilizar valor ou resultado.
    assert.match(adm, /requireWebAuth\('adm'\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /'estatisticas'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /href="adm\.php\?pagina=inicio"/); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /components\/admin-overview\.php/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /\$pagina === 'inicio'\)/); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('Métricas são agregadas e permanecem somente de leitura', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const sql = read('php/controllers/AdminOverview.php'); // Declara variável JavaScript sql para reutilizar valor ou resultado.
    assert.match(sql, /function devinAdminOverview\(mysqli \$db\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    for (const table of ['empresa', 'pessoa', 'vagas', 'candidatura', 'devin_employment_confirmations', 'reports_vagas', 'reports_perfis', 'support_tickets']) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        assert.ok(sql.includes('FROM ' + table), 'Fonte ausente: ' + table); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    assert.doesNotMatch(sql, /\b(DELETE FROM|INSERT INTO|UPDATE\s+\w+\s+SET|DROP TABLE|TRUNCATE)\b/i); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(sql, /\$result\[\$key\] = null/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const view = read('php/components/admin-overview.php'); // Declara variável JavaScript view para reutilizar valor ou resultado.
    assert.match(view, /\['pt-BR'\]|'pt-BR'\s*=>/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(view, /'en'\s*=>/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(view, /'es'\s*=>/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
test('Layout de métricas se adapta aos dispositivos', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const css = read('css/ui-consistency.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    assert.match(css, /\.dashboard-shell\.page-inicio\[data-tipo="adm"\]\s*\{/); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\.admin-overview-grid/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\.dashboard-shell\.page-inicio\[data-tipo="adm"\] \{ grid-template-columns: var\(--sidebar-width\) minmax\(0, 1fr\); \}/); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('estatísticas não estreitam o dashboard mobile nem quebram estado indisponível', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const css = read('css/ui-consistency.css'); // Declara variável JavaScript css para reutilizar valor ou resultado.
    const markup = read('php/components/admin-overview.php'); // Declara variável JavaScript markup para reutilizar valor ou resultado.
    assert.match(css, /\.dashboard-shell\.page-inicio\[data-tipo="adm"\] > \.sidebar/); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\.dashboard-shell\.page-inicio\[data-tipo="adm"\] > \.lista-area/); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /@media \(max-width: 470px\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /grid-template-columns: minmax\(0, 1fr\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(css, /\.page-inicio\[data-tipo="adm"\] \.admin-metric__unavailable/); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(markup, /admin-metric__unavailable/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(markup, /admin-metric__value/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(markup, /admin-metric__unavailable/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(markup, /isset\(\$adminOverview\[\$key\]\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('comentários de documentação não aparecem como texto nos cards ADM', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const markup = read('php/components/admin-overview.php'); // Declara variável JavaScript markup para reutilizar valor ou resultado.
    assert.doesNotMatch(markup, />\s*\/\/\s+\S/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(markup, /<\!\s*\n\s*-->/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(markup, /<article class="admin-metric">/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(markup, /<article class="admin-metric">/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
