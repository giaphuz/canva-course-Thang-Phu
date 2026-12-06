// Chụp màn hình trang web ở đúng kích thước thiết bị (kể cả điện thoại 375px) bằng Chrome qua DevTools Protocol.
// Không cần cài gói npm. Dùng:
//   node shot.js <url> <out.png> [width=1440] [height=900] [--full] [--mobile] [--dark] [--transparent] [--js "code chạy trước khi chụp"]
const { spawn } = require("child_process");
const fs = require("fs"), path = require("path"), os = require("os");
const CHROME = process.env.CHROME || "C:/Program Files/Google/Chrome/Application/chrome.exe";

const a = process.argv.slice(2);
const flag = f => a.includes(f);
const opt = f => { const i = a.indexOf(f); return i >= 0 ? a[i + 1] : null; };
const [url, out] = a;
const pos = a.filter((x, i) => !x.startsWith("--") && a[i - 1] !== "--js");
const width = +(pos[2] || 1440), height = +(pos[3] || 900);

(async () => {
  const port = 9800 + Math.floor(Math.random() * 150);
  const prof = fs.mkdtempSync(path.join(os.tmpdir(), "edtech-shot-"));
  const proc = spawn(CHROME, ["--headless=new", "--disable-gpu", "--hide-scrollbars", "--allow-file-access-from-files",
    `--remote-debugging-port=${port}`, `--user-data-dir=${prof}`, "about:blank"], { stdio: "ignore" });
  let list; for (let i = 0; i < 60 && !list; i++) { try { list = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json(); } catch { await new Promise(r => setTimeout(r, 250)); } }
  const ws = new WebSocket(list.find(t => t.type === "page").webSocketDebuggerUrl);
  await new Promise(r => ws.addEventListener("open", r, { once: true }));
  let id = 0; const pend = new Map();
  ws.addEventListener("message", e => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); } });
  const send = (method, params = {}) => new Promise((res, rej) => { const i = ++id; pend.set(i, m => m.error ? rej(new Error(method + ": " + m.error.message)) : res(m.result)); ws.send(JSON.stringify({ id: i, method, params })); });
  const ev = async x => (await send("Runtime.evaluate", { expression: x, awaitPromise: true, returnByValue: true })).result.value;
  try {
    const mobile = flag("--mobile");
    await send("Emulation.setDeviceMetricsOverride", { width, height, deviceScaleFactor: mobile ? 2 : 1, mobile });
    if (mobile) await send("Emulation.setTouchEmulationEnabled", { enabled: true });
    await send("Emulation.setEmulatedMedia", { features: [{ name: "prefers-reduced-motion", value: "reduce" }, { name: "prefers-color-scheme", value: flag("--dark") ? "dark" : "light" }] });
    if (flag("--transparent")) await send("Emulation.setDefaultBackgroundColorOverride", { color: { r: 0, g: 0, b: 0, a: 0 } });
    await send("Page.enable");
    await send("Page.navigate", { url });
    await new Promise(r => setTimeout(r, 2500));
    await ev("document.fonts.ready.then(()=>true)");
    const js = opt("--js"); if (js) { const r = await ev(js); if (r !== undefined) console.log("js:", JSON.stringify(r)); }
    await new Promise(r => setTimeout(r, 400));
    const info = await ev("({w: innerWidth, sw: document.documentElement.scrollWidth, h: document.documentElement.scrollHeight, broken: [...document.images].filter(i=>i.complete&&i.naturalWidth===0).map(i=>i.src.split('/').pop())})");
    console.log("page:", JSON.stringify(info));
    let clip;
    if (flag("--full")) clip = { x: 0, y: 0, width, height: Math.min(info.h, 16000), scale: 1 };
    const { data } = await send("Page.captureScreenshot", clip ? { format: "png", clip, captureBeyondViewport: true } : { format: "png" });
    fs.writeFileSync(out, Buffer.from(data, "base64"));
    console.log("saved", out);
  } finally { ws.close(); proc.kill(); setTimeout(() => fs.rmSync(prof, { recursive: true, force: true }), 1500); }
})().catch(e => { console.error(e); process.exit(1); });
