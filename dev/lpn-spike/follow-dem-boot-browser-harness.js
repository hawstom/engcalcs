'use strict';
// **FOLLOW DEM ON A PROJECTED PROJECT THAT COMES BACK AS THE LAST SESSION** (Task 867; Perry, 2026-12-19). Net3 Novato in EPSG:2227 with three
// junctions ticked Follow DEM is restored at boot: with terrain consent the DEM is read once the coordinate-system table has loaded and the
// elevations that differ are written, with the count; with no consent nothing is asked or sent; an unchanged reopen writes nothing and
// leaves the project unmarked. The DEM is stubbed (EngCalcs.lpnTerrainFetchPixels).

const path=require('path'),fs=require('fs');
const REPO=path.join(__dirname,'..','..');
const U=require(REPO+'/dev/lpn-spike/scenario-ui-helper.js');
U.takeBrowserLock('follow-dem-boot-browser-harness','EC_FOLLOW_DEM_BOOT_LOCKED');
let checks=0,failures=0;
function ok(l,c,d){checks++;if(!c)failures++;console.log((c?'  ok   ':'  FAIL ')+l+(d!==undefined?'   '+d:''));}
(async()=>{
const env=require(REPO+'/dev/browser-pass/lib/env.js');
const {Session}=require(REPO+'/dev/browser-pass/lib/session.js');
const {chromium}=require(REPO+'/dev/browser-pass/node_modules/playwright-core');
await env.startServer();
const browser=await chromium.launch({executablePath:env.findChromium()});
try{
const doc=JSON.parse(fs.readFileSync(REPO+'/dev/water-network-examples/Net3-Novato-CA-World.lwn','utf8'));
let k=0;doc.nodes.forEach(n=>{if(n.type==='junction'&&k<3){n.demFollow=true;k++;}});
doc.settings.defaults.nodeElevSource='value';
async function open(consent,stub,docText){
 const a=await Session.open(browser,'follow-dem-boot',{serviceWorkers:'block',viewport:{width:1600,height:1000}});
 const P=a.page; a.errs=[]; P.on('pageerror',e=>a.errs.push(String(e.message)));
 await P.route(/tile\.openstreetmap\.org|api\.mapbox\.com/,r=>r.abort());
 await a.goto('Looped-Network.php?ec_nolog=1');
 await P.evaluate(t=>{localStorage.clear();localStorage.setItem('lpn_project_hover',t);},docText);
 // stub before reload via init script
 await P.addInitScript(([c,m])=>{window.__demCalls=0;window.EngCalcs=window.EngCalcs||{};
 const v=Math.round((m+10000)/0.1),r=Math.floor(v/65536),g=Math.floor((v%65536)/256),b=v%256;
 const f=(t)=>{window.__demCalls++;return Promise.resolve(t.points.map(p=>({id:p.id,r,g,b})));};
 Object.defineProperty(EngCalcs,'lpnTerrainFetchPixels',{get:()=>f,set:()=>{},configurable:true});
 if(c){Object.defineProperty(EngCalcs,'lpnTerrainConsented',{get:()=>()=>true,set:()=>{},configurable:true});}
 },[consent,stub]);
 await a.reload();
 await a.answerTrainingPanel().catch(()=>{});
 await P.evaluate(()=>{const c=document.getElementById('ec-consent');if(c)c.remove();});
 await a.settle(4000);
 return a;}
const snap=async a=>a.page.evaluate(()=>{window.__dbg={crs:EngCalcs.lpnCrsHas&&EngCalcs.lpnCrsHas('EPSG:2227'),cons:EngCalcs.lpnTerrainConsented&&EngCalcs.lpnTerrainConsented(),pol:!!EngCalcs.lpnTerrainPolicy,plan:!!EngCalcs.lpnTerrainPlan,tok:(EngCalcs.pageConfig||{}).lpn_mapbox_token&&1,busy:EngCalcs.lpnTerrainBusy&&EngCalcs.lpnTerrainBusy()};const ix=JSON.parse(localStorage.getItem('lpn_index')||'{}');const id=ix.openId||'hover';const d=JSON.parse(localStorage.getItem('lpn_project_'+id)||localStorage.getItem('lpn_project_hover'));
 return {dbg:window.__dbg,name:d.project.name,calls:window.__demCalls,idx:JSON.stringify((ix.projects||ix.entries||[]).map?(ix.projects||ix.entries||[]).map(e=>[e.dirty]):ix).slice(0,200),elev:d.nodes.filter(n=>n.demFollow).map(n=>n.elev),dlg:!!document.querySelector('.modal.show,[role=dialog]:not([hidden])'),notice:(document.getElementById('lpn_status')||{}).innerText};});
let a=await open(false,150,JSON.stringify(doc));
let s=await snap(a);
ok('no consent: nothing sent',s.calls===0,String(s.calls));
ok('...elevations as the file had them',JSON.stringify(s.elev)==='[147,32,129]',JSON.stringify(s.elev));
ok('...no page errors',a.errs.length===0,a.errs.join(' | '));await a.close();
const ft=+(150/0.3048).toFixed(2);
const pcCount=async a=>a.page.evaluate(()=>(EngCalcs.pageConfig||{}).lpn_follow_opened);
a=await open(true,150,JSON.stringify(doc));
s=await snap(a);const want=(await pcCount(a)).replace('{n}','3'),note=await a.notice();
ok('consent: the three followers were read',s.calls===3,String(s.calls));
ok('...and written to the ground',s.elev.length===3&&s.elev.every(v=>Math.abs(v-ft)<0.01),JSON.stringify(s.elev));
ok('...with the count',String(note).indexOf(want)>=0,JSON.stringify(note));
ok('...no page errors',a.errs.length===0,a.errs.join(' | '));await a.close();
doc.nodes.forEach(n=>{if(n.demFollow)n.elev=ft;});
a=await open(true,150,JSON.stringify(doc));
s=await snap(a);const note2=await a.notice();
ok('unchanged: elevations kept',s.elev.every(v=>v===ft),JSON.stringify(s.elev));
ok('...no count notice',String(note2).indexOf(want.split(':')[0])<0,JSON.stringify(note2));
ok('...the project is not marked edited',s.idx.indexOf('true')<0,s.idx);
await a.close();
}finally{await browser.close();env.stopServer();}
console.log('\nfollow-dem-boot-browser-harness: '+(checks-failures)+'/'+checks+' checks passed');process.exit(failures?1:0);})().catch(e=>{console.error(e);process.exit(1);});
