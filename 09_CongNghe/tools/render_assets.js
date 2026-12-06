// Xuất ảnh huy hiệu (512x512, nền trong suốt) và nền chứng nhận Module 0 (A4 ngang, 3508x2480 = 300dpi).
// Chạy: node render_assets.js            -> 06_TaiNguyenChung/HuyHieu/*.png + 06_TaiNguyenChung/ChungNhan/Chung_ChungNhan_Module0_Nen_v1.png
//       node render_assets.js --guides   -> thêm bản có khung vị trí phần động (để căn toạ độ trong customcert)
const { spawn } = require("child_process");
const fs = require("fs"), path = require("path"), os = require("os");
const HERE = __dirname, PROJECT = path.resolve(HERE, "..", "..");
const CHROME = process.env.CHROME || "C:/Program Files/Google/Chrome/Application/chrome.exe";
const url = (file, hash) => "file:///" + path.join(HERE, file).replace(/\\/g, "/") + "?n=" + Date.now() + (hash ? "#" + hash : "");

const BADGES = [
  ["vang-M0", { kind: "gold", code: "MODULE 0", frog: "frog-book.png" }],
  ["vang-M1", { kind: "gold", code: "MODULE 1", frog: "frog-megaphone.png" }],
  ["vang-M2", { kind: "gold", code: "MODULE 2", frog: "frog-wave.png" }],
  ["vang-M3", { kind: "gold", code: "MODULE 3", frog: "frog-magnifier.png" }],
  ["bac-TKDV", { kind: "silver", code: "TK", label: "TỰ KIỂM TRA" }],
  ["bac-0.1", { kind: "silver", code: "0.1", label: "BÀI HỌC" }],
  ["bac-0.2", { kind: "silver", code: "0.2", label: "BÀI HỌC" }],
  ...["1.1", "1.2", "1.3", "1.4", "2.1", "2.2", "3.1", "3.2"].map(c => ["bac-" + c, { kind: "silver", code: c, label: "BÀI HỌC" }]),
  ["thuc-hanh", { kind: "practice", code: "THỰC HÀNH", frog: "frog-letter.png" }],
];

async function cdp() {
  const port = 9750 + Math.floor(Math.random() * 150);
  const prof = fs.mkdtempSync(path.join(os.tmpdir(), "edtech-assets-"));
  const proc = spawn(CHROME, ["--headless=new", "--disable-gpu", "--hide-scrollbars", "--allow-file-access-from-files", `--remote-debugging-port=${port}`, `--user-data-dir=${prof}`, "about:blank"], { stdio: "ignore" });
  let list; for (let i = 0; i < 60 && !list; i++) { try { list = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json(); } catch { await new Promise(r => setTimeout(r, 250)); } }
  const ws = new WebSocket(list.find(t => t.type === "page").webSocketDebuggerUrl);
  await new Promise(r => ws.addEventListener("open", r, { once: true }));
  let id = 0; const pend = new Map();
  ws.addEventListener("message", e => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); } });
  const send = (method, params = {}) => new Promise((res, rej) => { const i = ++id; pend.set(i, m => m.error ? rej(new Error(method + ": " + m.error.message)) : res(m.result)); ws.send(JSON.stringify({ id: i, method, params })); });
  const ev = async x => (await send("Runtime.evaluate", { expression: x, awaitPromise: true, returnByValue: true })).result.value;
  return { send, ev, close: () => { ws.close(); proc.kill(); setTimeout(() => fs.rmSync(prof, { recursive: true, force: true }), 1500); } };
}

async function shoot(c, target, out, { w, h, scale = 1, transparent = false }) {
  await c.send("Emulation.setDeviceMetricsOverride", { width: w, height: h, deviceScaleFactor: scale, mobile: false });
  await c.send("Emulation.setDefaultBackgroundColorOverride", transparent ? { color: { r: 0, g: 0, b: 0, a: 0 } } : {});
  await c.send("Page.navigate", { url: "about:blank" });
  await new Promise(r => setTimeout(r, 100));
  await c.send("Page.navigate", { url: target });
  for (let k = 0; k < 80; k++) { if (await c.ev("document.readyState === 'complete'")) break; await new Promise(r => setTimeout(r, 100)); }
  await c.ev("document.fonts.ready.then(() => Promise.all([...document.images].map(i => i.complete ? 1 : new Promise(r => i.onload = i.onerror = r))))");
  await new Promise(r => setTimeout(r, 300));
  const shot = await c.send("Page.captureScreenshot", { format: "png", captureBeyondViewport: false });
  fs.mkdirSync(path.dirname(out), { recursive: true });
  fs.writeFileSync(out, Buffer.from(shot.data, "base64"));
  console.log(path.relative(PROJECT, out));
}

// Bộ huy hiệu v2 (12/2026): node render_assets.js --badges2  -> 06_TaiNguyenChung/HuyHieu/v2/*.png
const BADGES2 = [
  ["bac-0.1", { kind: "silver", label: "BÀI 0.1", icon: "but" }],
  ["bac-0.2", { kind: "silver", label: "BÀI 0.2", icon: "kinh-lup" }],
  ["bac-1.1", { kind: "silver", label: "BÀI 1.1", icon: "loa" }],
  ["bac-1.2", { kind: "silver", label: "BÀI 1.2", icon: "buc-anh" }],
  ["bac-1.3", { kind: "silver", label: "BÀI 1.3", icon: "chu" }],
  ["bac-1.4", { kind: "silver", label: "BÀI 1.4", icon: "tep-moi" }],
  ["bac-2.1", { kind: "silver", label: "BÀI 2.1", icon: "may-tinh" }],
  ["bac-2.2", { kind: "silver", label: "BÀI 2.2", icon: "bieu-do" }],
  ["bac-3.1", { kind: "silver", label: "BÀI 3.1", icon: "tep-chu" }],
  ["bac-3.2", { kind: "silver", label: "BÀI 3.2", icon: "bang-mau" }],
  ["vang-M0", { kind: "gold", label: "MODULE 0", frog: "frog-book.png" }],
  ["vang-M1", { kind: "gold", label: "MODULE 1", frog: "frog-megaphone.png" }],
  ["vang-M2", { kind: "gold", label: "MODULE 2", frog: "frog-wave.png" }],
  ["vang-M3", { kind: "gold", label: "MODULE 3", frog: "frog-magnifier.png" }],
  ["hoan-thanh", { kind: "done", label: "HOÀN THÀNH", icon: "cup" }],
  ["xuat-sac", { kind: "best", label: "XUẤT SẮC", icon: "vuong-mien" }],
  // Huy hiệu thành tích (thói quen học), không kèm XP: local_edtech\localchievements tự trao.
  ["chuoi-7", { kind: "silver", label: "7 NGÀY", icon: "lua" }],
  ["chuoi-30", { kind: "silver", label: "30 NGÀY", icon: "lua" }],
  ["cham-on", { kind: "silver", label: "CHĂM ÔN", icon: "bong-den" }],
];

(async () => {
  const c = await cdp();
  try {
    await c.send("Page.enable");
    if (process.argv.includes("--badges2")) {
      for (const [name, p] of BADGES2)
        await shoot(c, url("badge_v2.html", encodeURIComponent(JSON.stringify(p))), path.join(PROJECT, "06_TaiNguyenChung", "HuyHieu", "v2", name + ".png"), { w: 512, h: 512, transparent: true });
      return;
    }
    for (const [name, p] of BADGES)
      await shoot(c, url("badge.html", encodeURIComponent(JSON.stringify(p))), path.join(PROJECT, "06_TaiNguyenChung", "HuyHieu", name + ".png"), { w: 512, h: 512, transparent: true });
    // 297x210mm ở 96dpi = 1122.52 x 793.7px; x3.125 = 3508 x 2480 (300dpi)
    await shoot(c, url("cert_bg_m0.html"), path.join(PROJECT, "06_TaiNguyenChung", "ChungNhan", "Chung_ChungNhan_Module0_Nen_v1.png"), { w: 1123, h: 794, scale: 3.125 });
    if (process.argv.includes("--guides"))
      await shoot(c, url("cert_bg_m0.html", "guides"), path.join(PROJECT, "06_TaiNguyenChung", "ChungNhan", "Chung_ChungNhan_Module0_KhungViTri.png"), { w: 1123, h: 794 });
  } finally { c.close(); }
})().catch(e => { console.error(e); process.exit(1); });
