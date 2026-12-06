// Quay màn hình khoá học (Chrome không giao diện qua DevTools Protocol) cho video "② Hướng dẫn sử dụng khoá học".
// Đăng nhập bằng học viên minh hoạ (video_muc2_data.php tao) rồi chụp từng màn hình 1920x1080 vào thư mục ra.
//   node video_quay.js <thư mục ra> <tệp mật khẩu> [tên cảnh ...]
const { spawn } = require("child_process");
const fs = require("fs"), path = require("path"), os = require("os");
const CHROME = process.env.CHROME || "C:/Program Files/Google/Chrome/Application/chrome.exe";
const BASE = process.env.BASE || "http://127.0.0.1:8081";
const OUT = process.argv[2], PW = fs.readFileSync(process.argv[3], "utf8").trim();
const only = process.argv.slice(4);
fs.mkdirSync(OUT, { recursive: true });
const sleep = ms => new Promise(r => setTimeout(r, ms));

async function cdp() {
  const port = 9300 + Math.floor(Math.random() * 300);
  const prof = fs.mkdtempSync(path.join(os.tmpdir(), "edtech-quay-"));
  const proc = spawn(CHROME, ["--headless=new", "--disable-gpu", "--hide-scrollbars", "--autoplay-policy=no-user-gesture-required",
    `--remote-debugging-port=${port}`, `--user-data-dir=${prof}`, "about:blank"], { stdio: "ignore" });
  let list; for (let i = 0; i < 60 && !list; i++) { try { list = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json(); } catch { await sleep(250); } }
  const ws = new WebSocket(list.find(t => t.type === "page").webSocketDebuggerUrl);
  await new Promise(r => ws.addEventListener("open", r, { once: true }));
  let id = 0; const pend = new Map();
  ws.addEventListener("message", e => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); } });
  const send = (method, params = {}) => new Promise((res, rej) => { const i = ++id; pend.set(i, m => m.error ? rej(new Error(method + ": " + m.error.message)) : res(m.result)); ws.send(JSON.stringify({ id: i, method, params })); });
  const ev = async x => (await send("Runtime.evaluate", { expression: x, awaitPromise: true, returnByValue: true })).result.value;
  await send("Emulation.setDeviceMetricsOverride", { width: 1920, height: 1080, deviceScaleFactor: 1, mobile: false });
  await send("Page.enable");
  return { send, ev, close: () => { ws.close(); proc.kill(); setTimeout(() => fs.rmSync(prof, { recursive: true, force: true }), 1500); } };
}

(async () => {
  const c = await cdp();
  const go = async (url, wait = 3500) => { await c.send("Page.navigate", { url: url.startsWith("http") ? url : BASE + url }); await sleep(wait); };
  const shot = async name => {
    const r = await c.send("Page.captureScreenshot", { format: "png" });
    fs.writeFileSync(path.join(OUT, name + ".png"), Buffer.from(r.data, "base64"));
    console.log("đã chụp", name);
  };
  const click = sel => c.ev(`(()=>{const e=document.querySelector(${JSON.stringify(sel)}); if(e){e.click(); return true;} return false;})()`);
  // Mở hai ngăn kéo (mục lục, góc học tập) nếu đang đóng.
  const drawers = async () => {
    await c.ev(`(()=>{for (const side of ['left','right']) { const d=document.querySelector('.drawer-'+side); const b=document.querySelector('.drawer-'+side+'-toggle button'); if (d && b && !d.classList.contains('show')) b.click(); } })()`);
    await sleep(1000);
  };
  // Ghi toạ độ các phần tử chính của màn hình vừa chụp (để vẽ vòng đánh dấu đúng chỗ khi dựng video).
  const dump = async (name, map) => {
    const r = await c.ev(`(()=>{const map=${JSON.stringify(map)}; const out={};
      const byText=t=>{let best=null; for(const e of document.querySelectorAll('a,button,h1,h2,h3,span,div,p,li,b,strong')){ if(e.textContent && e.textContent.includes(t) && e.getBoundingClientRect().width>0){ if(!best || e.textContent.length<best.textContent.length) best=e; } } return best; };
      for(const k in map){ const v=map[k]; const e = typeof v==='string' ? document.querySelector(v) : byText(v.text); if(e){ const b=e.getBoundingClientRect(); out[k]=[Math.round(b.left),Math.round(b.top),Math.round(b.width),Math.round(b.height)]; } }
      return JSON.stringify(out);})()`);
    fs.writeFileSync(path.join(OUT, name + ".json"), r);
  };
  const should = n => !only.length || only.includes(n);
  try {
    // Đăng nhập.
    await go("/login/index.php", 2500);
    await c.ev(`(()=>{const f=[...document.forms].find(f=>f.querySelector('[name=password]')); f.querySelector('[name=username]').value='vd_minhanh'; f.querySelector('[name=password]').value=${JSON.stringify(PW)}; f.submit();})()`);
    await sleep(4000);

    if (should("khoa")) { await go("/course/view.php?id=5", 4500); await go("/course/view.php?id=5", 5000); await drawers(); await shot("khoa"); await dump("khoa", {left:'.drawer-left',lefttoggle:'.drawer-left-toggle button',hero:'.edt-banner',cta:'.edt-banner__cta a',right:'.drawer-right',righttoggle:'.drawer-right-toggle button',gear:'[aria-controls="edtech-settings"]',fab:'.edtech-fab',review:'.edtech-review',streak:'.edtech-streak',badgebox:'.edtech-badgebox',board:'.edtech-board'}); }
    if (should("khoa_phai")) { await go("/course/view.php?id=5", 4500); await drawers(); await c.ev("document.querySelector('.drawer-right')?.scrollTo(0,0)"); await shot("khoa_phai"); await dump("khoa_phai", {review:'.edtech-review',streak:'.edtech-streak',wallet:'.edtech-wallet',freeze:'.edtech-wallet__freeze',badgebox:'.edtech-badgebox',board:'.edtech-board',level:'.edtech-level'}); }
    if (should("khoa_capdo")) { await go("/course/view.php?id=5", 4500); await drawers(); await c.ev("(()=>{const els=[...document.querySelectorAll('.drawer-right, .drawer-right *')].filter(e=>e.scrollHeight>e.clientHeight+20 && getComputedStyle(e).overflowY!=='visible'); els.forEach(e=>e.scrollTop=e.scrollHeight);})()"); await sleep(700); await shot("khoa_capdo"); await dump("khoa_capdo", {streak:'.edtech-streak',wallet:'.edtech-wallet',freeze:'.edtech-wallet__freeze',badgebox:'.edtech-badgebox',board:'.edtech-board',level:'.edtech-level'}); }
    if (should("on_tap")) {
      await go("/course/view.php?id=5", 4500); await drawers();
      await click('[data-action="edtech-review-open"]');
      await sleep(2500); await shot("on_tap"); await dump("on_tap", {modal:'.edtech-review__modal'});
    }
    if (should("video")) {
      await go("/mod/interactivevideo/view.php?id=193", 7000);
      await c.ev("(()=>{const v=document.querySelector('video'); v.muted=true; v.currentTime=60; v.play();})()");
      await sleep(1500);
      await c.ev(`(()=>{const b=document.querySelector('.edtech-cc-btn'); if(b && b.getAttribute('aria-pressed')!=='true') b.click();})()`); await sleep(700);
      await c.ev("(()=>{const v=document.querySelector('video'); v.currentTime=64; v.play();})()"); await sleep(2200);
      await shot("video"); await dump("video", {cc:'.edtech-cc-btn',tx:'.edtech-tx',ccline:'.edtech-cc__line',wrapper:'#wrapper',speed:'#changerate',fs:'#fullscreen',ccfloat:'.edtech-cc-ctl'});
    }
    if (should("video_cauhoi")) {
      const open = async () => {
        await go("/mod/interactivevideo/view.php?id=193", 7000);
        await c.ev("(()=>{const v=document.querySelector('video'); v.muted=true; v.currentTime=97; v.play();})()");
        await c.ev(`new Promise(async r=>{ for(let i=0;i<20;i++){ if(document.querySelector('#message[data-id] iframe')) break; await new Promise(x=>setTimeout(x,1000)); } r(1); })`);
        await sleep(5000);
      };
      await open();
      await c.ev(`(()=>{const f=document.querySelector('#message[data-id] iframe'); const d=f.contentDocument.querySelector('iframe.h5p-iframe').contentDocument; const o=[...d.querySelectorAll('.h5p-answer')].find(x=>/Khoảng 2/.test(x.textContent)); if(o){o.click(); setTimeout(()=>d.querySelector('.h5p-theme-check').click(),300);} })()`);
      await sleep(3000);
      await c.ev(`new Promise(async r=>{ for(let i=0;i<20;i++){ if(document.querySelector('#message[data-id] .edt-continue')) break; await new Promise(x=>setTimeout(x,1000)); } r(1); })`);
      await sleep(900); await shot("video_cauhoi"); await dump("video_cauhoi", {modal:'#message[data-id] .modal-content',rate:'.edt-rate',cont:'.edt-continue'});
    }
    if (should("bai_doc")) { await go("/mod/page/view.php?id=130", 4500); await drawers(); await shot("bai_doc"); await dump("bai_doc", {pdfbar:'.edt-pdfbar',title:'h1'}); }
    if (should("lab")) {
      await go("/mod/scorm/view.php?id=131", 6000);
      await c.ev("(()=>{const b=document.querySelector('.edt-nextbtn'); if(b) b.classList.add('is-ready');})()");
      await sleep(900); await shot("lab"); await dump("lab", {next:'.edt-nextbtn',exit:'a.btn[href*="/mod/scorm/view.php"]'});
    }
    if (should("xep_hang")) { await go("/local/edtech/leaderboard.php", 4500); await shot("xep_hang"); await dump("xep_hang", {title:{text:"Bảng xếp hạng"}, howto:{text:"Cách tính XP"}, tab:{text:"Bảng vàng"}, mine:".edt-lbp__mine, .is-me"}); }
    if (should("ca_nhan")) { await go("/local/edtech/profile.php", 5000); await c.ev("(()=>{for (const e of document.querySelectorAll('*')) { if (e.children.length===0 && /example\.com/.test(e.textContent)) e.textContent=e.textContent.replace(/vd_minhanh@example\.com/,'minhanh@gmail.com'); }})()"); await shot("ca_nhan"); await dump("ca_nhan", {path:{text:"Đổi lộ trình"}, level:{text:"Thợ Canva"}}); await c.ev("window.scrollTo(0, 800)"); await sleep(600); await shot("ca_nhan2"); }
    if (should("huy_hieu")) { await go("/local/edtech/badges.php", 4500); await shot("huy_hieu"); }
    if (should("cai_dat")) {
      await go("/course/view.php?id=5", 4500); await drawers();
      await click('[data-action="edtech-settings-toggle"], .edtech-gear, [aria-controls="edtech-settings"]');
      await sleep(1200); await shot("cai_dat"); await dump("cai_dat", {panel:'#edtech-settings',gear:'[aria-controls="edtech-settings"]'});
    }
    if (should("gop_y")) {
      await go("/course/view.php?id=5", 4500); await drawers();
      await click('[data-action="edtech-feedback-toggle"]');
      await sleep(1200); await shot("gop_y"); await dump("gop_y", {panel:'#edtech-feedback',fab:'.edtech-fab'});
    }
    if (should("tong_quan")) { await go("/local/edtech/tongquan.php", 5000); await shot("tong_quan"); }
  } catch (e) { console.error("LỖI:", e.message); process.exitCode = 1; }
  c.close();
})();
