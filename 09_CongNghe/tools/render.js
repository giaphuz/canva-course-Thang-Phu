// Sinh thumbnail (PNG 1280x720), intro (MP4 5s) và outro (MP4 6s) cho mọi bài trong lessons.json.
// Không cần cài gói npm: dùng Chrome qua DevTools Protocol (WebSocket có sẵn trong Node >= 22) + ffmpeg.
// Chạy:   node render.js            (tất cả bài)
//         node render.js 1.2 2.1    (chỉ vài bài)
//         node render.js --thumbs   (chỉ thumbnail)
const { spawn, execFileSync } = require("child_process");
const fs = require("fs"), path = require("path"), os = require("os");

const HERE = __dirname, PROJECT = path.resolve(HERE, "..", ".."), ROOT = path.join(PROJECT, "06_TaiNguyenChung");
const CHROME = process.env.CHROME || "C:/Program Files/Google/Chrome/Application/chrome.exe";
const FPS = 30;
const OUT = { thumb: path.join(ROOT, "Thumbnail"), intro: path.join(ROOT, "Intro"), outro: path.join(ROOT, "Outro") };
Object.values(OUT).forEach(d => fs.mkdirSync(d, { recursive: true }));

const MODULES = { "0.0": ["Module 0", "Nền tảng", "card", "frog-book.png"], "1.0": ["Module 1", "Poster và bài đăng", "poster", "frog-megaphone.png"],
  "2.0": ["Module 2", "Slide thuyết trình", "slide", "frog-wave.png"], "3.0": ["Module 3", "CV và infographic", "doc", "frog-magnifier.png"],
  "V": ["Video ngoài bài", "", "video", "frog-hero.png"] };
const ORDER = ["V1", "TKĐV", "0.1", "0.2", "1.1", "1.2", "1.3", "1.4", "2.1", "2.2", "3.1", "3.2", "V4"];
const SLUG = s => s.normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/đ/g, "d").replace(/Đ/g, "D")
  .replace(/[^A-Za-z0-9 ]/g, "").split(" ").filter(Boolean).slice(0, 4).map(w => w[0].toUpperCase() + w.slice(1)).join("");

const lessons = JSON.parse(fs.readFileSync(path.join(HERE, "lessons.json"), "utf8")).map(l => {
  let [main, ...rest] = l.name.split(":");
  if (l.code.startsWith("V")) main = main.replace(/^Video\s+/i, "").replace(/^./, c => c.toUpperCase());
  const mod = MODULES[l.module] || MODULES["V"];
  const isV = l.code.startsWith("V"), isTest = l.code === "TKĐV";
  const idx = ORDER.indexOf(l.code);
  const nextCode = idx >= 0 && idx < ORDER.length - 1 ? ORDER[idx + 1] : null;
  const p = {
    code: l.code, file: (isTest ? "TKDV" : isV ? l.code : "B" + l.code) + "_" + SLUG(main),
    codeLabel: isV ? "VIDEO " + l.code : isTest ? "TỰ KIỂM TRA" : "BÀI " + l.code,
    moduleLabel: isV ? mod[0] : mod[0] + " · " + mod[1],
    main: main.trim(), sub: rest.join(":").trim(), minutes: l.minutes, mock: mod[2],
    frog: isTest ? "frog-magnifier.png" : mod[3],
  };
  p._nextCode = l.code === "V4" ? "THU_THACH" : nextCode;
  return p;
});
for (const p of lessons) {
  if (p._nextCode === "THU_THACH") p.next = "Thử thách cuối khoá: một infographic của riêng bạn";
  else if (p._nextCode) { const n = lessons.find(x => x.code === p._nextCode); if (n) p.next = n.codeLabel.replace("BÀI ", "") + " · " + n.main + (n.sub ? ": " + n.sub : ""); }
}

const args = process.argv.slice(2);
const onlyThumbs = args.includes("--thumbs");
const pick = args.filter(a => !a.startsWith("--"));
const todo = pick.length ? lessons.filter(l => pick.includes(l.code)) : lessons;

// ---------------- CDP mini client ----------------
async function cdp() {
  const port = 9300 + Math.floor(Math.random() * 500);
  const prof = fs.mkdtempSync(path.join(os.tmpdir(), "edtech-chrome-"));
  const proc = spawn(CHROME, ["--headless=new", "--disable-gpu", "--hide-scrollbars", "--no-first-run", "--allow-file-access-from-files",
    `--remote-debugging-port=${port}`, `--user-data-dir=${prof}`, "about:blank"], { stdio: "ignore" });
  let ver;
  for (let i = 0; i < 60 && !ver; i++) { try { ver = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json(); } catch { await new Promise(r => setTimeout(r, 250)); } }
  const page = ver.find(t => t.type === "page");
  const ws = new WebSocket(page.webSocketDebuggerUrl);
  await new Promise(r => ws.addEventListener("open", r, { once: true }));
  let id = 0; const pending = new Map();
  ws.addEventListener("message", ev => { const m = JSON.parse(ev.data); if (m.id && pending.has(m.id)) { pending.get(m.id)(m); pending.delete(m.id); } });
  const send = (method, params = {}) => new Promise((res, rej) => { const i = ++id; pending.set(i, m => m.error ? rej(new Error(method + ": " + m.error.message)) : res(m.result)); ws.send(JSON.stringify({ id: i, method, params })); });
  const evaluate = async expr => (await send("Runtime.evaluate", { expression: expr, awaitPromise: true, returnByValue: true })).result.value;
  const close = () => { try { ws.close(); } catch {} proc.kill(); setTimeout(() => fs.rmSync(prof, { recursive: true, force: true }), 1500); };
  return { send, evaluate, close };
}

async function load(c, params, w, h) {
  await c.send("Emulation.setDeviceMetricsOverride", { width: w, height: h, deviceScaleFactor: 1, mobile: false });
  const url = "file:///" + path.join(HERE, "video_frame.html").replace(/\\/g, "/") + "#" + encodeURIComponent(JSON.stringify(params));
  await c.send("Page.navigate", { url: "about:blank" });
  await c.send("Page.navigate", { url });
  for (let i = 0; i < 80; i++) { if (await c.evaluate("!!window.__ready")) break; await new Promise(r => setTimeout(r, 100)); }
  await c.evaluate("window.__ready");
  await new Promise(r => setTimeout(r, 200));
}
async function shot(c, file, type = "png") {
  const { data } = await c.send("Page.captureScreenshot", { format: type, quality: type === "jpeg" ? 92 : undefined });
  fs.writeFileSync(file, Buffer.from(data, "base64"));
}
async function video(c, p, kind, seconds) {
  await load(c, { ...p, kind }, 1920, 1080);
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), "edtech-frames-"));
  const n = Math.round(seconds * FPS);
  for (let f = 0; f < n; f++) { await c.evaluate(`window.__seek(${(f / FPS).toFixed(4)})`); await shot(c, path.join(dir, `f${String(f).padStart(4, "0")}.jpg`), "jpeg"); }
  const out = path.join(OUT[kind], `${p.file}_${kind === "intro" ? "Intro" : "Outro"}_v1.mp4`);
  execFileSync("ffmpeg", ["-y", "-loglevel", "error", "-framerate", String(FPS), "-i", path.join(dir, "f%04d.jpg"),
    "-c:v", "libx264", "-pix_fmt", "yuv420p", "-crf", "18", "-preset", "medium", "-movflags", "+faststart", out]);
  fs.rmSync(dir, { recursive: true, force: true });
  return out;
}

(async () => {
  const c = await cdp();
  try {
    for (const p of todo) {
      await load(c, { ...p, kind: "thumb" }, 1280, 720);
      const tf = path.join(OUT.thumb, `${p.file}_Thumbnail_v1.png`);
      await shot(c, tf);
      console.log("thumb", path.basename(tf));
      if (onlyThumbs) continue;
      console.log("intro", path.basename(await video(c, p, "intro", 5)));
      console.log("outro", path.basename(await video(c, p, "outro", 6)));
    }
  } finally { c.close(); }
})().catch(e => { console.error(e); process.exit(1); });
