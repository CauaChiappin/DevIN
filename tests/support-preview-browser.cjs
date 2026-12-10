// Real Chromium UI regression, using only local fixtures and intercepted API calls.
'use strict';
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {chromium} = require('playwright');
const root = path.join(__dirname,'..');
const ui = fs.readFileSync(path.join(root,'js/support-ui.js'),'utf8');
const css = fs.readFileSync(path.join(root,'css/support.css'),'utf8');
const component = fs.readFileSync(path.join(root,'php/components/support-admin.php'),'utf8');
const html = component.slice(component.indexOf('<section')).replace(/<\?=[\s\S]*?\?>/g,'fixture-token');
const ticket = (id,name,mime) => ({
  id,attachment_name:name,attachment_mime:mime,category:'erro',description:'Descrição fictícia do print.',
  status:'aberto',requester_name:'Conta de teste',requester_email:'fixture@example.test',
  requester_type:'pessoa',assigned_admin_id:1,assigned_to_me:true,created_at:'2026-12-10 12:00:00'
});
const records = [ticket(1,'print.png','image/png'),ticket(2,'notas.txt','text/plain'),ticket(3,'falha.png','image/png')];
(async()=>{
  const browser = await chromium.launch({headless:true});
  try {
    const page = await browser.newPage({viewport:{width:1100,height:760},acceptDownloads:true});
    const requests = [];
    // Generate a tall, valid PNG using a real canvas, without contacting any external server.
    const png = await page.evaluate(()=>{
      const canvas = document.createElement('canvas');canvas.width=600;canvas.height=1400;
      const ctx=canvas.getContext('2d');ctx.fillStyle='#184c83';ctx.fillRect(0,0,600,1400);
      ctx.fillStyle='#fff';ctx.fillRect(10,10,580,1380);
      return canvas.toDataURL('image/png').split(',')[1];
    });
    await page.route('**/*',async route=>{
      const url=new URL(route.request().url());
      if(url.origin!=='https://support.fixture.test') return route.abort();
      if(url.pathname==='/')return route.fulfill({contentType:'text/html',body:'<!doctype html><html lang="pt-BR"><meta name="viewport" content="width=device-width, initial-scale=1"><body>'+html+'</body></html>'});
      if(!url.pathname.endsWith('/support_api.php'))return route.abort();
      assert.equal(route.request().method(),'GET','no writes');
      const action=url.searchParams.get('action'),id=Number(url.searchParams.get('id'));
      requests.push([action,id]);
      if(action==='list')return route.fulfill({json:{sucesso:true,tickets:records}});
      if(action==='detail')return route.fulfill({json:{sucesso:true,ticket:records.find(x=>x.id===id),replies:[]}});
      if(action==='preview' && id===1)return route.fulfill({contentType:'image/png',body:Buffer.from(png,'base64')});
      if(action==='preview')return route.fulfill({status:422,contentType:'application/json',body:'{"sucesso":false}'});
      if(action==='download')return route.fulfill({contentType:'application/octet-stream',headers:{'content-disposition':'attachment; filename="notas.txt"'},body:'Documento de teste.'});
      return route.abort();
    });
    await page.goto('https://support.fixture.test/');
    await page.addStyleTag({content:css});
    await page.addScriptTag({content:ui});
    const select = async id=>{
      await page.locator('.support-ticket').filter({hasText:'#'+id+' ·'}).click();
      await page.locator('[data-support-detail] h3').filter({hasText:'#'+id+' ·'}).waitFor();
    };
    await select(1);
    const thumb=page.getByRole('button',{name:'Ampliar imagem anexada'});
    await thumb.waitFor();
    await page.waitForFunction(()=>document.querySelector('.support-image-thumbnail')?.naturalHeight===1400);
    assert.ok(requests.some(([a,id])=>a==='preview'&&id===1),'automatic preview');
    const draft=page.locator('[data-support-reply] textarea');
    await draft.fill('Rascunho preservado, sem envio.');
    const detailRequests=()=>requests.filter(([a])=>a==='detail').length;
    const before=detailRequests();
    await thumb.click();
    const dialog=page.getByRole('dialog',{name:'Imagem anexada ao chamado'});
    await dialog.waitFor();
    await page.waitForFunction(()=>document.querySelector('.support-image-full')?.naturalHeight===1400);
    await dialog.getByRole('button',{name:'Fechar'}).click();
    await dialog.waitFor({state:'detached'});
    assert.equal(await draft.inputValue(),'Rascunho preservado, sem envio.');
    assert.equal(detailRequests(),before);
    assert.equal(await thumb.evaluate(el=>document.activeElement===el),true);
    await thumb.focus();await page.keyboard.press('Enter');await dialog.waitFor();
    await page.keyboard.press('Escape');await dialog.waitFor({state:'detached'});
    assert.equal(await draft.inputValue(),'Rascunho preservado, sem envio.');
    assert.equal(await page.locator('[data-support-reply]').getAttribute('data-ticket-id'),'1');
    await page.setViewportSize({width:320,height:568});
    await thumb.click();await dialog.waitFor();
    await page.waitForFunction(()=>document.querySelector('.support-image-full')?.naturalHeight===1400);
    const fit=await dialog.evaluate(el=>{
      const img=el.querySelector('img'),d=el.getBoundingClientRect(),i=img.getBoundingClientRect();
      return {fit:getComputedStyle(img).objectFit,within:d.left>=0&&d.right<=innerWidth+1&&d.top>=0&&d.bottom<=innerHeight+1,imageWithin:i.left>=d.left&&i.right<=d.right&&i.top>=d.top&&i.bottom<=d.bottom};
    });
    assert.deepEqual(fit,{fit:'contain',within:true,imageWithin:true});
    await dialog.getByRole('button',{name:'Fechar'}).click();
    await dialog.waitFor({state:'detached'});
    await page.setViewportSize({width:1100,height:760});
    await select(2);
    assert.equal(await page.locator('.support-image-thumb').count(),0);
    assert.ok(!requests.some(([a,id])=>a==='preview'&&id===2));
    const [download]=await Promise.all([page.waitForEvent('download'),page.getByRole('link',{name:'Baixar anexo: notas.txt'}).click()]);
    assert.equal(download.suggestedFilename(),'notas.txt');
    await select(3);
    await page.getByText('Prévia indisponível. Use Baixar anexo.').waitFor();
    assert.equal(await page.getByRole('link',{name:'Baixar anexo: falha.png'}).isVisible(),true);
    console.log('Support preview Chromium: automatic, click/Enter, close/Escape, focus, draft, narrow viewport, non-image download, preview failure: OK');
  } finally { await browser.close(); }
})().catch(e=>{console.error(e);process.exitCode=1;});
