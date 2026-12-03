const test = require('node:test'); // Explicação DevIN: Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Explicação DevIN: Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Explicação DevIN: Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Explicação DevIN: Declara variável JavaScript path para reutilizar valor ou resultado.
const read = name => fs.readFileSync(path.join(__dirname, '..', name), 'utf8'); // Explicação DevIN: Declara variável JavaScript read para reutilizar valor ou resultado.

test('publicar vaga valida a cota dentro da transação e bloqueia a empresa', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const source = read('php/empresa.php'); // Explicação DevIN: Declara variável JavaScript source para reutilizar valor ou resultado.
    const action = source.slice(source.indexOf("if ($action === 'create_job')"), source.indexOf("if ($action === 'update_job')")); // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const positions = ['begin_transaction()', 'CommercialEntitlements::lockAccount', 'CommercialEntitlements::assertMayPostJob', 'INSERT INTO vagas', '->commit()'].map(s => action.indexOf(s)); // Explicação DevIN: Declara variável JavaScript positions para reutilizar valor ou resultado.
    assert.ok(positions.every((v,i) => v >= 0 && (i === 0 || v > positions[i-1])), 'cota e INSERT precisam ser serializados na mesma transação'); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(action, /->rollback\(\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('editar vaga encerrada não permite reabrir acima do limite', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const source = read('php/empresa.php'); // Explicação DevIN: Declara variável JavaScript source para reutilizar valor ou resultado.
    const action = source.slice(source.indexOf("if ($action === 'update_job')"), source.indexOf("if ($action === 'delete_job')")); // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    assert.match(action, /CommercialEntitlements::lockAccount/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(action, /\$vagaEncontrada\['encerrada_em'\][\s\S]*?CommercialEntitlements::assertMayPostJob/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.ok(action.indexOf('CommercialEntitlements::assertMayPostJob') < action.indexOf('UPDATE vagas')); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('candidatura reserva uso após verificar duplicidade e antes de inserir', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const source = read('php/pessoa.php'); // Explicação DevIN: Declara variável JavaScript source para reutilizar valor ou resultado.
    const action = source.slice(source.indexOf("if ($action === 'apply_job')"), source.indexOf("if ($action === 'delete_resume')")); // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const positions = ['begin_transaction()', 'CommercialEntitlements::lockAccount', 'if ($alreadyApplied)', 'CommercialEntitlements::reserveApplication', 'INSERT INTO candidatura', '->commit()'].map(s => action.indexOf(s)); // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    assert.ok(positions.every((v,i) => v >= 0 && (i === 0 || v > positions[i-1]))); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(action, /->rollback\(\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('plano do próprio usuário é leitura autenticada e não cria pagamento', () => { // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const links = read('php/components/profile-tools.php'); // Explicação DevIN: Declara variável JavaScript links para reutilizar valor ou resultado.
    assert.match(links, /commercial_plans\.php/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const page = read('php/commercial_plans.php'); // Explicação DevIN: Declara variável JavaScript page para reutilizar valor ou resultado.
    assert.match(page, /requireWebAuth\(\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.match(page, /CommercialPlanCatalog::forAudience\(\$db, \$tipo\)/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.doesNotMatch(page, /method=["']post|<form|name=["']owner_id|<\?=\s*\$_GET/); // Explicação DevIN: Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
