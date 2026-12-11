// Real Chromium UI regression, using only local fixtures and intercepted API calls.
'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
const assert = require('node:assert/strict'); // Declara variável JavaScript assert para reutilizar valor ou resultado.
const fs = require('node:fs'); // Declara variável JavaScript fs para reutilizar valor ou resultado.
const path = require('node:path'); // Declara variável JavaScript path para reutilizar valor ou resultado.
const {chromium} = require('playwright'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
const root = path.join(__dirname,'..'); // Declara variável JavaScript root para reutilizar valor ou resultado.
const ui = fs.readFileSync(path.join(root,'js/support-ui.js'),'utf8'); // Declara variável JavaScript ui para reutilizar valor ou resultado.
const css = fs.readFileSync(path.join(root,'css/support.css'),'utf8'); // Declara variável JavaScript css para reutilizar valor ou resultado.
const component = fs.readFileSync(path.join(root,'php/components/support-admin.php'),'utf8'); // Declara variável JavaScript component para reutilizar valor ou resultado.
const html = component.slice(component.indexOf('<section')).replace(/<\?=[\s\S]*?\?>/g,'fixture-token'); // Declara variável JavaScript html para reutilizar valor ou resultado.
const ticket = (id,name,mime) => ({ // Declara variável JavaScript ticket para reutilizar valor ou resultado.
  id,attachment_name:name,attachment_mime:mime,category:'erro',description:'Descrição fictícia do print.', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  status:'aberto',requester_name:'Conta de teste',requester_email:'fixture@example.test', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  requester_type:'pessoa',assigned_admin_id:1,assigned_to_me:true,created_at:'2026-12-10 12:00:00' // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
const records = [ticket(1,'print.png','image/png'),ticket(2,'notas.txt','text/plain'),ticket(3,'falha.png','image/png')]; // Declara variável JavaScript records para reutilizar valor ou resultado.
(async()=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  const browser = await chromium.launch({headless:true}); // Declara variável JavaScript browser para reutilizar valor ou resultado.
  try { // Inicia bloco de operação com tratamento de possíveis falhas.
    const page = await browser.newPage({viewport:{width:1100,height:760},acceptDownloads:true}); // Declara variável JavaScript page para reutilizar valor ou resultado.
    const requests = []; // Declara variável JavaScript requests para reutilizar valor ou resultado.
    // Generate a tall, valid PNG using a real canvas, without contacting any external server.
    const png = await page.evaluate(()=>{ // Declara variável JavaScript png para reutilizar valor ou resultado.
      const canvas = document.createElement('canvas');canvas.width=600;canvas.height=1400; // Interage com a página, elementos visíveis ou eventos do navegador.
      const ctx=canvas.getContext('2d');ctx.fillStyle='#184c83';ctx.fillRect(0,0,600,1400); // Declara variável JavaScript ctx para reutilizar valor ou resultado.
      ctx.fillStyle='#fff';ctx.fillRect(10,10,580,1380); // Atribui propriedade, resultado ou associação de chave e valor.
      return canvas.toDataURL('image/png').split(',')[1]; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    await page.route('**/*',async route=>{ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      const url=new URL(route.request().url()); // Declara variável JavaScript url para reutilizar valor ou resultado.
      if(url.origin!=='https://support.fixture.test') return route.abort(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if(url.pathname==='/')return route.fulfill({contentType:'text/html',body:'<!doctype html><html lang="pt-BR"><meta name="viewport" content="width=device-width, initial-scale=1"><body>'+html+'</body></html>'}); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if(!url.pathname.endsWith('/support_api.php'))return route.abort(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      assert.equal(route.request().method(),'GET','no writes'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      const action=url.searchParams.get('action'),id=Number(url.searchParams.get('id')); // Declara variável JavaScript action para reutilizar valor ou resultado.
      requests.push([action,id]); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      if(action==='list')return route.fulfill({json:{sucesso:true,tickets:records}}); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if(action==='detail')return route.fulfill({json:{sucesso:true,ticket:records.find(x=>x.id===id),replies:[]}}); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if(action==='preview' && id===1)return route.fulfill({contentType:'image/png',body:Buffer.from(png,'base64')}); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if(action==='preview')return route.fulfill({status:422,contentType:'application/json',body:'{"sucesso":false}'}); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if(action==='download')return route.fulfill({contentType:'application/octet-stream',headers:{'content-disposition':'attachment; filename="notas.txt"'},body:'Documento de teste.'}); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return route.abort(); // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    await page.goto('https://support.fixture.test/'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.addStyleTag({content:css}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.addScriptTag({content:ui}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const select = async id=>{ // Declara variável JavaScript select para reutilizar valor ou resultado.
      await page.locator('.support-ticket').filter({hasText:'#'+id+' ·'}).click(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      await page.locator('[data-support-detail] h3').filter({hasText:'#'+id+' ·'}).waitFor(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    await select(1); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const thumb=page.getByRole('button',{name:'Ampliar imagem anexada'}); // Declara variável JavaScript thumb para reutilizar valor ou resultado.
    await thumb.waitFor(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.waitForFunction(()=>document.querySelector('.support-image-thumbnail')?.naturalHeight===1400); // Interage com a página, elementos visíveis ou eventos do navegador.
    assert.ok(requests.some(([a,id])=>a==='preview'&&id===1),'automatic preview'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const draft=page.locator('[data-support-reply] textarea'); // Declara variável JavaScript draft para reutilizar valor ou resultado.
    await draft.fill('Rascunho preservado, sem envio.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const detailRequests=()=>requests.filter(([a])=>a==='detail').length; // Declara variável JavaScript detailRequests para reutilizar valor ou resultado.
    const before=detailRequests(); // Declara variável JavaScript before para reutilizar valor ou resultado.
    await thumb.click(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const dialog=page.getByRole('dialog',{name:'Imagem anexada ao chamado'}); // Declara variável JavaScript dialog para reutilizar valor ou resultado.
    await dialog.waitFor(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.waitForFunction(()=>document.querySelector('.support-image-full')?.naturalHeight===1400); // Interage com a página, elementos visíveis ou eventos do navegador.
    await dialog.getByRole('button',{name:'Fechar'}).click(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await dialog.waitFor({state:'detached'}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(await draft.inputValue(),'Rascunho preservado, sem envio.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(detailRequests(),before); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(await thumb.evaluate(el=>document.activeElement===el),true); // Interage com a página, elementos visíveis ou eventos do navegador.
    await thumb.focus();await page.keyboard.press('Enter');await dialog.waitFor(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.keyboard.press('Escape');await dialog.waitFor({state:'detached'}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(await draft.inputValue(),'Rascunho preservado, sem envio.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(await page.locator('[data-support-reply]').getAttribute('data-ticket-id'),'1'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.setViewportSize({width:320,height:568}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await thumb.click();await dialog.waitFor(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.waitForFunction(()=>document.querySelector('.support-image-full')?.naturalHeight===1400); // Interage com a página, elementos visíveis ou eventos do navegador.
    const fit=await dialog.evaluate(el=>{ // Declara variável JavaScript fit para reutilizar valor ou resultado.
      const img=el.querySelector('img'),d=el.getBoundingClientRect(),i=img.getBoundingClientRect(); // Declara variável JavaScript img para reutilizar valor ou resultado.
      return {fit:getComputedStyle(img).objectFit,within:d.left>=0&&d.right<=innerWidth+1&&d.top>=0&&d.bottom<=innerHeight+1,imageWithin:i.left>=d.left&&i.right<=d.right&&i.top>=d.top&&i.bottom<=d.bottom}; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    assert.deepEqual(fit,{fit:'contain',within:true,imageWithin:true}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await dialog.getByRole('button',{name:'Fechar'}).click(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await dialog.waitFor({state:'detached'}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.setViewportSize({width:1100,height:760}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await select(2); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(await page.locator('.support-image-thumb').count(),0); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.ok(!requests.some(([a,id])=>a==='preview'&&id===2)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const [download]=await Promise.all([page.waitForEvent('download'),page.getByRole('link',{name:'Baixar anexo: notas.txt'}).click()]); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(download.suggestedFilename(),'notas.txt'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await select(3); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    await page.getByText('Prévia indisponível. Use Baixar anexo.').waitFor(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    assert.equal(await page.getByRole('link',{name:'Baixar anexo: falha.png'}).isVisible(),true); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    console.log('Support preview Chromium: automatic, click/Enter, close/Escape, focus, draft, narrow viewport, non-image download, preview failure: OK'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  } finally { await browser.close(); } // Declara limpeza ou finalização executada ao encerrar a tentativa.
})().catch(e=>{console.error(e);process.exitCode=1;}); // Captura exceção ou erro para tratar a falha de execução.
