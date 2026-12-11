/**
 * Regressões do código Konami: erros reiniciam silenciosamente, sem bloquear
 * setas ou teclado de formulários. Executa o script real com DOM simulado;
 * apenas fetch usa resposta falsa para não depender do servidor remoto.
 */
const test = require('node:test'); // Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const vm = require('node:vm'); // Declara variável JavaScript vm para reutilizar valor ou resultado.

const sequence = ['ArrowUp','ArrowUp','ArrowDown','ArrowDown','ArrowLeft','ArrowRight','ArrowLeft','ArrowRight','KeyB','KeyA','Enter']; // Declara variável JavaScript sequence para reutilizar valor ou resultado.
function browser() { // Declara função/método browser, com seus parâmetros e comportamento.
    const listeners = {}; // Declara variável JavaScript listeners para reutilizar valor ou resultado.
    const notifications = []; // Declara variável JavaScript notifications para reutilizar valor ou resultado.
    const requests = []; // Declara variável JavaScript requests para reutilizar valor ou resultado.
    const redirects = []; // Declara variável JavaScript redirects para reutilizar valor ou resultado.
    class HTMLElement { constructor(tagName='DIV', editable=false) { this.tagName=tagName; this.isContentEditable=editable; } } // Declara o tipo HTMLElement e inicia sua estrutura.
    const context = { // Declara variável JavaScript context para reutilizar valor ou resultado.
        HTMLElement, // Continua expressão ou bloco pertencente a tipo HTMLElement.
        document: { // Continua expressão ou bloco pertencente a tipo HTMLElement.
            addEventListener(name, callback) { listeners[name] = callback; }, // Continua expressão ou bloco pertencente a tipo HTMLElement.
            querySelector() { return null; }, // Continua expressão ou bloco pertencente a tipo HTMLElement.
            createElement() { return {dataset:{},setAttribute(){},className:'',textContent:'',hidden:true}; }, // Continua expressão ou bloco pertencente a tipo HTMLElement.
            body: {appendChild(item) { notifications.push(item); }}, // Continua expressão ou bloco pertencente a tipo HTMLElement.
            hidden: false, // Continua expressão ou bloco pertencente a tipo HTMLElement.
        }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        window: { location: { assign(url) { redirects.push(url); } }, addEventListener(name,fn) { listeners[name]=fn; } }, // Continua expressão ou bloco pertencente a tipo HTMLElement.
        fetch: async url => { // Continua expressão ou bloco pertencente a tipo HTMLElement.
            requests.push(url); // Continua expressão ou bloco pertencente a tipo HTMLElement.
            return {ok:true, json:async()=>url.includes('csrf.php') ? {sucesso:true,token:'local-test'} : {sucesso:true,url:'/php/arcade.php'}}; // Retorna ou produz resultado da função, conforme a expressão informada.
        }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        URLSearchParams, // Continua expressão ou bloco pertencente a tipo HTMLElement.
        JSON, // Continua expressão ou bloco pertencente a tipo HTMLElement.
        Error, // Continua expressão ou bloco pertencente a tipo HTMLElement.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    vm.runInNewContext(fs.readFileSync(path.resolve(__dirname,'../js/konami-arcade.js'),'utf8'), context); // Continua expressão ou bloco pertencente a tipo HTMLElement.
    function press(code,target=new HTMLElement()) { // Declara função/método press, com seus parâmetros e comportamento.
        let prevented=false; // Declara variável JavaScript prevented para reutilizar valor ou resultado.
        listeners.keydown({code,target,repeat:false,preventDefault(){prevented=true;}}); // Continua expressão ou bloco pertencente a função press.
        return prevented; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return {press,HTMLElement,requests,redirects,notifications}; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('errar uma tecla reinicia sem banner, rede ou bloqueio de setas', () => { // Continua expressão ou bloco pertencente a função press.
    const env=browser(); // Declara variável JavaScript env para reutilizar valor ou resultado.
    assert.equal(env.press('ArrowUp'),false); // Continua expressão ou bloco pertencente a função press.
    assert.equal(env.press('ArrowUp'),false); // Continua expressão ou bloco pertencente a função press.
    assert.equal(env.press('ArrowLeft'),false); // Continua expressão ou bloco pertencente a função press.
    for (const code of sequence.slice(2)) env.press(code); // Inicia repetição ou seleção de casos a partir de expressão de controle.
    assert.equal(env.requests.length,0); // Continua expressão ou bloco pertencente a função press.
    assert.equal(env.notifications.length,0); // Continua expressão ou bloco pertencente a função press.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('após erro, uma nova sequência correta funciona sem recarregar a página', async () => { // Continua expressão ou bloco pertencente a função press.
    const env=browser(); // Declara variável JavaScript env para reutilizar valor ou resultado.
    env.press('ArrowUp'); env.press('KeyX'); // Continua expressão ou bloco pertencente a função press.
    for (const code of sequence.slice(0,-1)) assert.equal(env.press(code),false); // Inicia repetição ou seleção de casos a partir de expressão de controle.
    assert.equal(env.press('Enter'),true); // Continua expressão ou bloco pertencente a função press.
    await new Promise(resolve=>setImmediate(resolve)); // Continua expressão ou bloco pertencente a função press.
    assert.equal(env.requests.length,2); // Continua expressão ou bloco pertencente a função press.
    assert.equal(env.redirects.length,1); // Continua expressão ou bloco pertencente a função press.
    assert.equal(env.notifications.length,0); // Continua expressão ou bloco pertencente a função press.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('digitar num campo durante a sequência cancela o progresso anterior', () => { // Continua expressão ou bloco pertencente a função press.
    const env=browser(); // Declara variável JavaScript env para reutilizar valor ou resultado.
    env.press('ArrowUp'); env.press('ArrowUp'); // Continua expressão ou bloco pertencente a função press.
    env.press('KeyX',new env.HTMLElement('INPUT')); // Continua expressão ou bloco pertencente a função press.
    for (const code of sequence.slice(2)) env.press(code); // Inicia repetição ou seleção de casos a partir de expressão de controle.
    assert.equal(env.requests.length,0); // Continua expressão ou bloco pertencente a função press.
    assert.equal(env.notifications.length,0); // Continua expressão ou bloco pertencente a função press.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
