const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();
for(const [n,h] of [['feed',1350],['story',1920]]){const p=await b.newPage({viewport:{width:1080,height:h},deviceScaleFactor:2});p.on('pageerror',e=>console.log(e.message));
await p.goto('file://'+__dirname+'/sablon.html');await p.evaluate(()=>document.fonts.ready);await p.screenshot({path:`${__dirname}/sarbatori-2027-${n}.png`})}await b.close()})()
