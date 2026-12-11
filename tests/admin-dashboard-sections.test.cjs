/**
 * Regressão ADM: cada área exibe apenas os registros de sua responsabilidade.
 * Analisa o PHP versionado; não executa exclusões nem acessa a Hostinger.
 */
const test = require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const read = name => fs.readFileSync(path.join(__dirname, '..', name), 'utf8'); // Declara variável JavaScript read para reutilizar valor ou resultado.
const adm = read('php/adm.php'); // Declara variável JavaScript adm para reutilizar valor ou resultado.

test('Empresas mostra somente contas empresariais, sem vagas duplicadas', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const begin = adm.indexOf('<?php if (!$empresasAdmin): ?>'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const end = adm.indexOf("<?php if ($pagina === 'sobre'): ?>", begin); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    assert.ok(begin > 0 && end > begin, 'Não encontrou a seção Empresas'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const block = adm.slice(begin, end); // Declara variável JavaScript block para reutilizar valor ou resultado.
    assert.match(block, /foreach \(\$empresasAdmin as \$empresa\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(block, /foreach \(\$vagasAdmin as \$vaga\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(block, /name="action" value="admin_delete_vaga"/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(block, /Nenhuma empresa cadastrada\./); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(adm, /count\(\$empresasAdmin\) \+ count\(\$vagasAdmin\)/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /count\(\$empresasAdmin\) \. ' empresas'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('Vagas permanece como aba exclusiva e consulta sem misturar empresas', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal((adm.match(/foreach \(\$vagasAdmin as \$vaga\)/g) || []).length, 1); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /if \(\$pagina === 'posts'\) \{/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /\$pagina === 'posts' \? 'Vagas'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /href="adm\.php\?pagina=posts"/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /count\(\$vagasAdmin\) \. ' vagas'/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /Nenhuma vaga publicada\./); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('exclusão redireciona para a seção correspondente em sucesso e erro', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(adm.split("($action === 'admin_delete_empresa' ? 'empresas' : 'candidatos')").length - 1, 2); // Detalhe DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /'admin_delete_empresa'\s*=> \['empresa', 'id_empresa'\]/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(adm, /'admin_delete_vaga'\s*=> \['vagas', 'id_vaga'\]/); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('buscas e estados vazios continuam em português, inglês e espanhol', () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const locale = read('js/dashboard-i18n.js'); // Declara variável JavaScript locale para reutilizar valor ou resultado.
    for (const value of ['Pesquisar empresas por nome ou e-mail...', 'Pesquisar vagas por título ou empresa...', 'Nenhuma empresa cadastrada.']) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        assert.equal(locale.split("'"+value+"'").length - 1, 2); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        assert.ok(adm.includes(value), 'Texto não usado pelo painel: ' + value); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
