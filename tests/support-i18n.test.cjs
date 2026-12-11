/**
 * Testa as traduções reais carregadas pelo painel DevIN para a Central de Suporte.
 * O suporte deve usar pt-BR, en e es, sem traduzir dados enviados pelo usuário.
 */
const test = require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const vm = require('node:vm'); // Declara variável JavaScript vm para reutilizar valor ou resultado.
const root = path.resolve(__dirname, '..'); // Declara variável JavaScript root para reutilizar valor ou resultado.
const read = name => fs.readFileSync(path.join(root,name),'utf8'); // Declara variável JavaScript read para reutilizar valor ou resultado.

function translator(lang) { // Declara função/método translator, com seus parâmetros e comportamento.
    const window = {}; // Declara variável JavaScript window para reutilizar valor ou resultado.
    const body = {hasAttribute: () => false, querySelectorAll: () => []}; // Declara variável JavaScript body para reutilizar valor ou resultado.
    const document = { // Declara variável JavaScript document para reutilizar valor ou resultado.
        documentElement: {lang}, // Continua expressão ou bloco pertencente a função translator.
        title: 'DevIN', // Continua expressão ou bloco pertencente a função translator.
        querySelectorAll: () => [], // Continua expressão ou bloco pertencente a função translator.
        body, // Continua expressão ou bloco pertencente a função translator.
        createTreeWalker: () => ({nextNode: () => null}) // Continua expressão ou bloco pertencente a função translator.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    class MutationObserver { observe() {} } // Declara o tipo MutationObserver e inicia sua estrutura.
    vm.runInNewContext(read('js/dashboard-i18n.js'), {window, document, MutationObserver, NodeFilter: {SHOW_TEXT: 4}}); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    return window.DevINTranslate; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('traduz campos e ações do suporte para inglês e espanhol', () => { // Continua expressão ou bloco pertencente a tipo MutationObserver.
    const en = translator('en'); // Declara variável JavaScript en para reutilizar valor ou resultado.
    const es = translator('es'); // Declara variável JavaScript es para reutilizar valor ou resultado.
    assert.equal(en('Como podemos ajudar?'), 'How can we help?'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.equal(es('Como podemos ajudar?'), '¿Cómo podemos ayudarte?'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.equal(en('Meus chamados'), 'My requests'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.equal(es('Enviar solicitação'), 'Enviar solicitud'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.equal(en('Selecione uma categoria'), 'Select a category'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.equal(es('Caixa de entrada'), 'Bandeja de entrada'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('traduz avisos, confirmações e mensagens da API sem alterar texto livre', () => { // Continua expressão ou bloco pertencente a tipo MutationObserver.
    const en = translator('en'); // Declara variável JavaScript en para reutilizar valor ou resultado.
    const es = translator('es'); // Declara variável JavaScript es para reutilizar valor ou resultado.
    assert.equal(en('Encerrar este chamado? As mensagens continuam registradas.'), 'Close this request? The messages will remain saved.'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.equal(es('O suporte ainda não foi configurado no banco. Aplique a migração de suporte.'), 'El soporte aún no está configurado en la base de datos. Aplica la migración de soporte.'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.equal(en('Descrição enviada'), 'Submitted description'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.equal(es('Histórico do atendimento'), 'Historial de atención'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    const userMessage = 'Meu problema com o pedido #123 não está na lista.'; // Declara variável JavaScript userMessage para reutilizar valor ou resultado.
    assert.equal(en(userMessage), userMessage); // Continua expressão ou bloco pertencente a tipo MutationObserver.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('mantém o português original e traduz textos dinâmicos pelo mesmo helper', () => { // Continua expressão ou bloco pertencente a tipo MutationObserver.
    const pt = translator('pt-BR'); // Declara variável JavaScript pt para reutilizar valor ou resultado.
    assert.equal(pt('Meus chamados'), 'Meus chamados'); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    const ui = read('js/support-ui.js'); // Declara variável JavaScript ui para reutilizar valor ou resultado.
    assert.match(ui, /window\.DevINTranslate/); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.match(ui, /t\('caracteres'\)/); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.match(ui, /t\('Encerrar este chamado/); // Continua expressão ou bloco pertencente a tipo MutationObserver.
    assert.doesNotMatch(ui, /innerHTML\s*=/); // Continua expressão ou bloco pertencente a tipo MutationObserver.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
