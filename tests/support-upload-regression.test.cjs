const test = require('node:test'); // Explicação DevIN: Declara variável JavaScript test para reutilizar valor ou resultado.
const assert = require('node:assert/strict'); // Explicação DevIN: Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Explicação DevIN: Declara variável JavaScript fs para reutilizar valor ou resultado.
const vm = require('node:vm'); // Explicação DevIN: Declara variável JavaScript vm para reutilizar valor ou resultado.
const path = require('node:path'); // Explicação DevIN: Declara variável JavaScript path para reutilizar valor ou resultado.
const rootPath = path.resolve(__dirname, '..'); // Explicação DevIN: Declara variável JavaScript rootPath para reutilizar valor ou resultado.

function setup(file, postResponse) { // Explicação DevIN: Declara função/método setup, com seus parâmetros e comportamento.
    let submit, resets = 0; // Explicação DevIN: Declara variável JavaScript submit para reutilizar valor ou resultado.
    const calls = []; // Explicação DevIN: Declara variável JavaScript calls para reutilizar valor ou resultado.
    const feedback = {textContent:'', classList:{toggle(){}}}; // Explicação DevIN: Declara variável JavaScript feedback para reutilizar valor ou resultado.
    const send = {disabled:false}; // Explicação DevIN: Declara variável JavaScript send para reutilizar valor ou resultado.
    const input = {files:file ? [file] : [], addEventListener(){}}; // Explicação DevIN: Declara variável JavaScript input para reutilizar valor ou resultado.
    const form = { // Explicação DevIN: Declara variável JavaScript form para reutilizar valor ou resultado.
        reportValidity:()=>true, // Explicação DevIN: Continua expressão ou bloco pertencente a função setup.
        addEventListener(name, handler){ if (name === 'submit') submit = handler; }, // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        querySelector(selector){ return selector === '[name="attachment"]' ? input : selector === '[data-support-submit]' ? send : null; }, // Explicação DevIN: Continua expressão ou bloco pertencente a função setup.
        reset(){ resets++; } // Explicação DevIN: Continua expressão ou bloco pertencente a função setup.
    }; // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const fakeNode = () => ({hidden:false, classList:{toggle(){}}, append(){}, replaceChildren(){}, addEventListener(){}, setAttribute(){}}); // Explicação DevIN: Declara variável JavaScript fakeNode para reutilizar valor ou resultado.
    const detail = fakeNode(); // Explicação DevIN: Declara variável JavaScript detail para reutilizar valor ou resultado.
    const root = { // Explicação DevIN: Declara variável JavaScript root para reutilizar valor ou resultado.
        dataset:{role:'user',endpoint:'support_api.php',csrf:'test-csrf'}, // Explicação DevIN: Continua expressão ou bloco pertencente a função setup.
        querySelectorAll:()=>[], // Explicação DevIN: Continua expressão ou bloco pertencente a função setup.
        querySelector(selector){ // Explicação DevIN: Continua expressão ou bloco pertencente a função setup.
            return {'[data-support-create]':form,'[data-support-feedback]':feedback,'[data-support-detail]':detail}[selector] || null; // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
        } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    class BrowserFormData extends FormData { // Explicação DevIN: Declara o tipo BrowserFormData e inicia sua estrutura.
        constructor(source){ // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
            super(); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
            if (source === form) { // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                this.set('category','erro'); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
                this.set('description','Teste de envio'); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
                this.set('attachment',new File(['original'],'original.jpg',{type:'image/jpeg'})); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
            } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    vm.runInNewContext(fs.readFileSync(path.join(rootPath,'js/support-ui.js'),'utf8'), { // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
        document:{documentElement:{lang:'pt-BR'},querySelector:()=>root,createElement:fakeNode}, // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
        window:{},location:{href:'https://example.test/php/pessoa.php?pagina=suporte'}, // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
        URL,FormData:BrowserFormData,Blob,File, // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
        fetch:async (url, options)=>{ // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
            if (options.method === 'POST') { calls.push(options); return postResponse(); } // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return {ok:true,json:async()=>({sucesso:true,tickets:[],ticket:{id:1,category:'erro',description:'Teste',status:'aberto'},replies:[]})}; // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
        } // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return {calls,feedback,send,get resets(){return resets;},submit:()=>submit({preventDefault(){}})}; // Explicação DevIN: Retorna ou produz resultado da função, conforme a expressão informada.
} // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('anexo é lido e copiado antes do POST, mantendo os bytes, nome e MIME', async () => { // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    let reads = 0; // Explicação DevIN: Declara variável JavaScript reads para reutilizar valor ou resultado.
    const file = {name:'print.jpg',type:'image/jpeg',size:3,arrayBuffer:async()=>{reads++;return Uint8Array.from([1,2,3]).buffer;}}; // Explicação DevIN: Declara variável JavaScript file para reutilizar valor ou resultado.
    const app = setup(file,()=>({ok:false,status:422,json:async()=>({sucesso:false,mensagem:'teste'})})); // Explicação DevIN: Declara variável JavaScript app para reutilizar valor ou resultado.
    await app.submit(); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(reads,1); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.calls.length,1); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    const payload = app.calls[0].body; // Explicação DevIN: Declara variável JavaScript payload para reutilizar valor ou resultado.
    const attachment = payload.get('attachment'); // Explicação DevIN: Declara variável JavaScript attachment para reutilizar valor ou resultado.
    assert.equal(attachment.name,'print.jpg'); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(attachment.type,'image/jpeg'); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.deepEqual([...new Uint8Array(await attachment.arrayBuffer())],[1,2,3]); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(payload.get('csrf_token'),'test-csrf'); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(payload.get('action'),'create'); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('arquivo inacessível não envia chamado incompleto e mantém o formulário', async () => { // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    const file = {name:'print.jpg',type:'image/jpeg',size:3,arrayBuffer:async()=>{throw new Error('unreadable');}}; // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
    const app = setup(file,()=>{throw new Error('não deveria enviar');}); // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
    await app.submit(); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.calls.length,0); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.match(app.feedback.textContent,/Não foi possível ler o anexo/); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.resets,0); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.send.disabled,false); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('sem anexo não envia um arquivo vazio; falha de conexão não limpa nem repete o POST', async () => { // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    const app = setup(null,()=>{throw new TypeError('Failed to fetch');}); // Explicação DevIN: Interrompe o fluxo atual levantando exceção ou erro.
    await app.submit(); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.calls.length,1); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.calls[0].body.has('attachment'),false); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.match(app.feedback.textContent,/Não foi possível confirmar o envio/); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.resets,0); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.send.disabled,false); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

test('resposta confirmada pelo servidor limpa o formulário uma única vez', async () => { // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    const file = new File(['imagem-teste'],'print.jpg',{type:'image/jpeg'}); // Explicação DevIN: Declara variável JavaScript file para reutilizar valor ou resultado.
    const app = setup(file,()=>({ok:true,status:201,json:async()=>({sucesso:true,id:1})})); // Explicação DevIN: Declara variável JavaScript app para reutilizar valor ou resultado.
    await app.submit(); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.calls.length,1); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.resets,1); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.equal(app.send.disabled,false); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
    assert.match(app.feedback.textContent,/Chamado #1 enviado com sucesso/); // Explicação DevIN: Continua expressão ou bloco pertencente a tipo BrowserFormData.
}); // Explicação DevIN: Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
