// Sinh video DEMO (intro + thẻ từng đoạn + outro) và file lời thoại VTT cho bản demo hết Module 0.
// Đọc demo_videos.json. Kết quả:
//   04_VideoHoanChinh/<M00|MV>/<file>_DEMO_v1.mp4   (1920x1080, 30fps, có rãnh âm thanh im lặng)
//   04_VideoHoanChinh/<M00|MV>/<file>_DEMO_v1.vtt   (lời thoại demo, dùng cho phụ đề / khung lời thoại)
//   04_VideoHoanChinh/<M00|MV>/<file>_DEMO_v1.json  (mốc thời gian từng đoạn, dùng cho video tương tác)
// Chạy: node render_demo_videos.js
const { spawn, execFileSync } = require("child_process");
const fs = require("fs"), path = require("path"), os = require("os");
const HERE = __dirname, PROJECT = path.resolve(HERE, "..", "..");
const CHROME = process.env.CHROME || "C:/Program Files/Google/Chrome/Application/chrome.exe";
const INTRO = 5, CARD = 6, OUTRO = 6;
const cfg = JSON.parse(fs.readFileSync(path.join(HERE, "demo_videos.json"), "utf8"));

async function cdp() {
  const port = 9600 + Math.floor(Math.random() * 150);
  const prof = fs.mkdtempSync(path.join(os.tmpdir(), "edtech-demo-"));
  const proc = spawn(CHROME, ["--headless=new", "--disable-gpu", "--hide-scrollbars", "--allow-file-access-from-files", `--remote-debugging-port=${port}`, `--user-data-dir=${prof}`, "about:blank"], { stdio: "ignore" });
  let list; for (let i = 0; i < 60 && !list; i++) { try { list = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json(); } catch { await new Promise(r => setTimeout(r, 250)); } }
  const ws = new WebSocket(list.find(t => t.type === "page").webSocketDebuggerUrl);
  await new Promise(r => ws.addEventListener("open", r, { once: true }));
  let id = 0; const pend = new Map();
  ws.addEventListener("message", e => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); } });
  const send = (method, params = {}) => new Promise((res, rej) => { const i = ++id; pend.set(i, m => m.error ? rej(new Error(method + ": " + m.error.message)) : res(m.result)); ws.send(JSON.stringify({ id: i, method, params })); });
  const ev = async x => (await send("Runtime.evaluate", { expression: x, awaitPromise: true, returnByValue: true })).result.value;
  await send("Emulation.setDeviceMetricsOverride", { width: 1920, height: 1080, deviceScaleFactor: 1, mobile: false });
  return { send, ev, close: () => { ws.close(); proc.kill(); setTimeout(() => fs.rmSync(prof, { recursive: true, force: true }), 1500); } };
}
const ts = s => { const h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), x = (s % 60).toFixed(3).padStart(6, "0"); return `${String(h).padStart(2, "0")}:${String(m).padStart(2, "0")}:${x}`; };
const ff = args => execFileSync("ffmpeg", ["-y", "-loglevel", "error", ...args]);
const ENC = ["-c:v", "libx264", "-pix_fmt", "yuv420p", "-r", "30", "-preset", "medium", "-crf", "20", "-c:a", "aac", "-b:a", "96k", "-ar", "48000", "-ac", "2"];

(async () => {
  const c = await cdp();
  try {
    for (const v of cfg.videos) {
      const mod = v.code.startsWith("V") ? "MV" : "M0" + v.code.split(".")[0];
      const outDir = path.join(PROJECT, "04_VideoHoanChinh", mod.replace("M00", "M00"));
      fs.mkdirSync(outDir, { recursive: true });
      const tmp = fs.mkdtempSync(path.join(os.tmpdir(), "edtech-dv-"));
      const segs = [];
      // intro / outro có sẵn (không tiếng) -> thêm rãnh âm im lặng, mã hoá đồng nhất
      const introSrc = path.join(PROJECT, "06_TaiNguyenChung", "Intro", `${v.file}_Intro_v1.mp4`);
      const outroSrc = path.join(PROJECT, "06_TaiNguyenChung", "Outro", `${v.file}_Outro_v1.mp4`);
      ff(["-i", introSrc, "-f", "lavfi", "-i", "anullsrc=r=48000:cl=stereo", "-shortest", ...ENC, path.join(tmp, "s00.mp4")]); segs.push("s00.mp4");
      const titles = v.chapters.map(x => x.t);
      for (let i = 0; i < v.chapters.length; i++) {
        const ch = v.chapters[i];
        const hash = encodeURIComponent(JSON.stringify({ code: v.code, title: ch.t, sub: ch.s, chapter: i + 1, chapters: titles, frog: v.frog }));
        // Đổi riêng phần #hash không tải lại trang, nên qua about:blank trước để mỗi thẻ là một lần tải mới.
        await c.send("Page.navigate", { url: "about:blank" });
        await new Promise(r => setTimeout(r, 120));
        await c.send("Page.navigate", { url: "file:///" + path.join(HERE, "demo_card.html").replace(/\\/g, "/") + "?n=" + Date.now() + "#" + hash });
        for (let k = 0; k < 60; k++) { if (await c.ev("!!window.__ready")) break; await new Promise(r => setTimeout(r, 100)); }
        await c.ev("window.__ready"); await new Promise(r => setTimeout(r, 250));
        const png = path.join(tmp, `card${i + 1}.png`);
        fs.writeFileSync(png, Buffer.from((await c.send("Page.captureScreenshot", { format: "png" })).data, "base64"));
        const seg = `s${String(i + 1).padStart(2, "0")}.mp4`;
        ff(["-loop", "1", "-t", String(CARD), "-i", png, "-f", "lavfi", "-t", String(CARD), "-i", "anullsrc=r=48000:cl=stereo",
            "-vf", "scale=1920:1080,format=yuv420p,fade=t=in:st=0:d=0.35", ...ENC, "-shortest", path.join(tmp, seg)]);
        segs.push(seg);
      }
      ff(["-i", outroSrc, "-f", "lavfi", "-i", "anullsrc=r=48000:cl=stereo", "-shortest", ...ENC, path.join(tmp, "s99.mp4")]); segs.push("s99.mp4");
      fs.writeFileSync(path.join(tmp, "list.txt"), segs.map(s => `file '${s}'`).join("\n"));
      const base = path.join(outDir, `${v.file}_DEMO_v1`);
      execFileSync("ffmpeg", ["-y", "-loglevel", "error", "-f", "concat", "-safe", "0", "-i", "list.txt", "-c", "copy", "-movflags", "+faststart", base + ".mp4"], { cwd: tmp });
      // VTT + mốc thời gian
      const chapters = v.chapters.map((ch, i) => ({ title: `${String(i + 1).padStart(2, "0")} · ${ch.t}`, start: INTRO + i * CARD, end: INTRO + (i + 1) * CARD, say: ch.say }));
      const total = INTRO + v.chapters.length * CARD + OUTRO;
      let vtt = "WEBVTT\n\nNOTE Lời thoại DEMO - thay bằng lời thoại thật khi có video quay.\n\n";
      vtt += `1\n${ts(0)} --> ${ts(INTRO)}\n(Nhạc mở đầu) ${v.code.startsWith("V") ? "Video " + v.code : "Bài " + v.code} · ${v.title}\n\n`;
      chapters.forEach((ch, i) => { vtt += `${i + 2}\n${ts(ch.start)} --> ${ts(ch.end)}\n${ch.say}\n\n`; });
      vtt += `${chapters.length + 2}\n${ts(total - OUTRO)} --> ${ts(total)}\nHết phần demo. Giờ tới lượt bạn: mở file mẫu và làm theo.\n`;
      fs.writeFileSync(base + ".vtt", vtt);
      fs.writeFileSync(base + ".json", JSON.stringify({ code: v.code, title: v.title, duration: total, intro: INTRO, chapters }, null, 1));
      const dur = execFileSync("ffprobe", ["-v", "error", "-show_entries", "format=duration", "-of", "csv=p=0", base + ".mp4"]).toString().trim();
      console.log(`${path.relative(PROJECT, base)}.mp4  ${dur}s  (${v.chapters.length} đoạn)`);
      fs.rmSync(tmp, { recursive: true, force: true });
    }
  } finally { c.close(); }
})().catch(e => { console.error(e); process.exit(1); });
