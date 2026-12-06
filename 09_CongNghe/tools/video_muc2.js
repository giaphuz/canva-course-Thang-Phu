// Dựng video "② Hướng dẫn sử dụng khoá học và các tính năng" giống 2 video bài 0.1 và 0.2:
//   mở đầu bằng đoạn intro Canva (lấy nguyên từ video bài 0.2) -> thẻ tiêu đề -> nội dung + mục tiêu -> các cảnh có giọng đọc
//   (ảnh quay màn hình khoá học thật, vòng đánh dấu, bảng) -> tổng kết -> thẻ "Bài tiếp theo".
// Chuẩn bị (xem đầu từng tệp):
//   php video_muc2_data.php tao <mk>      node video_quay.js <ảnh> <mk>      python video_muc2_tts.py video_muc2.json <work>
// Chạy:  node video_muc2.js <thư mục work> <thư mục ảnh quay> [--only D02,D03] [--force]
const { spawn, execFileSync } = require("child_process");
const fs = require("fs"), path = require("path"), os = require("os");
const HERE = __dirname, PROJECT = path.resolve(HERE, "..", "..");
const CHROME = process.env.CHROME || "C:/Program Files/Google/Chrome/Application/chrome.exe";
const a = process.argv.slice(2);
const WORK = path.resolve(a[0]), SHOTS = path.resolve(a[1]);
const only = (a.includes("--only") ? a[a.indexOf("--only") + 1] : "").split(",").filter(Boolean);
const force = a.includes("--force");
const SPEED = cfg_speed();
function cfg_speed() { try { return JSON.parse(fs.readFileSync(path.join(__dirname, "video_muc2.json"), "utf8")).speed || 1; } catch { return 1; } }
const cfg = JSON.parse(fs.readFileSync(path.join(HERE, "video_muc2.json"), "utf8"));
const audioIdx = JSON.parse(fs.readFileSync(path.join(WORK, "audio.json"), "utf8"));
// Mốc từng chữ của giọng đọc (video_muc2_kiemtra_giong.py ghi ra words/<mã>.json) để đổi hình đúng lúc người đọc nhắc tới.
const normW = t => t.toLowerCase().normalize("NFC").replace(/[^\p{L}\p{N}\s]/gu, " ").split(/\s+/).filter(Boolean);
function cueTime(id, phrase) {
  const f = path.join(WORK, "words", id + ".json");
  if (!phrase || !fs.existsSync(f)) return null;
  const words = JSON.parse(fs.readFileSync(f, "utf8")).map(w => ({ n: normW(w.w).join(""), s: w.s }));
  const want = normW(phrase);
  for (let i = 0; i + want.length <= words.length; i++) {
    let hit = 0;
    for (let k = 0; k < want.length; k++) if (words[i + k].n === want[k]) hit++;
    if (hit >= Math.max(1, want.length - 1) && hit >= Math.ceil(want.length * 0.6)) return words[i].s / SPEED;
  }
  return null;
}
const url = p => "file:///" + p.replace(/\\/g, "/");
const sleep = ms => new Promise(r => setTimeout(r, ms));
const ff = args => execFileSync("ffmpeg", ["-y", "-loglevel", "error", ...args], { stdio: ["ignore", "inherit", "inherit"] });
const ENC_V = ["-c:v", "libx264", "-pix_fmt", "yuv420p", "-r", "30", "-preset", "medium", "-crf", "20"];
const ENC_A = ["-c:a", "aac", "-b:a", "128k", "-ar", "48000", "-ac", "2"];
const MONTAGE_END = 13.9;   // giây: hết đoạn intro Canva trong video bài 0.2 (sau đó là thẻ tiêu đề riêng của từng bài)
fs.mkdirSync(path.join(WORK, "slides"), { recursive: true });
fs.mkdirSync(path.join(WORK, "seg"), { recursive: true });

// ---- chuẩn hoá một cảnh (đường dẫn ảnh, vùng cắt theo tỉ lệ khung)
const STAGE = [1682, 684];
function crop(c) {
  if (!c) return [0, 0, 1920, 1080];
  if (Array.isArray(c)) return c;
  const w = Math.min(1920, c.w), h = w * STAGE[1] / STAGE[0];
  const x = Math.max(0, Math.min(1920 - w, c.c[0] - w / 2)), y = Math.max(0, Math.min(1080 - h, c.c[1] - h / 2));
  return [Math.round(x), Math.round(y), Math.round(w), Math.round(h)];
}
function resolve(s) {
  const o = JSON.parse(JSON.stringify(s));
  if (o.img) o.img = o.img === "CERT" ? url(path.join(PROJECT, "06_TaiNguyenChung/ChungNhan/Chung_ChungNhan_XemThu_v1.png")) : url(path.join(SHOTS, o.img + ".png"));
  if (o.type === "shot") o.crop = crop(o.crop);
  (o.items || []).forEach(it => {
    if (it.img === "CERT") it.img = url(path.join(PROJECT, "06_TaiNguyenChung/ChungNhan/Chung_ChungNhan_XemThu_v1.png"));
    (it.icons || []).forEach(f => { if (f[0].startsWith("I3D:")) f[0] = url(path.join(PROJECT, "09_CongNghe/moodle/plugins/local_edtech/pix/i3d", f[0].slice(4) + ".webp")); });
  });
  return o;
}

async function cdp() {
  const port = 9100 + Math.floor(Math.random() * 300);
  const prof = fs.mkdtempSync(path.join(os.tmpdir(), "edtech-v2-"));
  const proc = spawn(CHROME, ["--headless=new", "--disable-gpu", "--hide-scrollbars", "--allow-file-access-from-files",
    `--remote-debugging-port=${port}`, `--user-data-dir=${prof}`, "about:blank"], { stdio: "ignore" });
  let list; for (let i = 0; i < 60 && !list; i++) { try { list = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json(); } catch { await sleep(250); } }
  const ws = new WebSocket(list.find(t => t.type === "page").webSocketDebuggerUrl);
  await new Promise(r => ws.addEventListener("open", r, { once: true }));
  let id = 0; const pend = new Map();
  ws.addEventListener("message", e => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); } });
  const send = (method, params = {}) => new Promise((res, rej) => { const i = ++id; pend.set(i, m => m.error ? rej(new Error(method + ": " + m.error.message)) : res(m.result)); ws.send(JSON.stringify({ id: i, method, params })); });
  const ev = async x => (await send("Runtime.evaluate", { expression: x, awaitPromise: true, returnByValue: true })).result.value;
  await send("Emulation.setDeviceMetricsOverride", { width: 1920, height: 1080, deviceScaleFactor: 1, mobile: false });
  return { send, ev, close: () => { ws.close(); proc.kill(); setTimeout(() => fs.rmSync(prof, { recursive: true, force: true }), 1500); } };
}

(async () => {
  const c = await cdp();
  const scenes = cfg.scenes.filter(s => !only.length || only.includes(s.id));
  const parts = [];
  try {
    // 1. Intro Canva lấy từ video bài 0.2 (cùng intro với bài 0.1)
    const montage = path.join(WORK, "seg", "montage.mp4");
    if (force || !fs.existsSync(montage)) {
      ff(["-i", path.join(PROJECT, "04_VideoHoanChinh/M00/B0.2_BonNguyenTacNhin_v1.mp4"), "-t", String(MONTAGE_END), ...ENC_V, ...ENC_A, montage]);
    }
    parts.push(montage);

    // 2. Từng cảnh
    for (const sc of scenes) {
      const sceneFile = path.join(WORK, "seg", `${sc.id}.mp4`);
      const audioSec = sc.say ? audioIdx[sc.id].sec / SPEED : 0;
      const dur = sc.hold || (audioSec + 0.7);
      const wsum = sc.shots.reduce((s, x) => s + (x.w || 1), 0);
      // Mốc bắt đầu từng hình: theo "cue" (chữ được đọc) nếu tìm thấy, không thì chia theo trọng số "w".
      const starts = []; let acc = 0;
      sc.shots.forEach((sh, i) => {
        let t = i === 0 ? 0 : (sh.cue ? cueTime(sc.id, sh.cue) : null);
        if (t != null && i > 0) t = Math.max(starts[i - 1] + 1.5, t - 0.25);
        if (t == null) t = acc;
        starts.push(Math.min(t, dur - 1));
        acc += dur * (sh.w || 1) / wsum;
      });
      const pieces = [];
      for (let i = 0; i < sc.shots.length; i++) {
        const sh = sc.shots[i];
        const png = path.join(WORK, "slides", `${sc.id}_${i + 1}.png`);
        if (force || !fs.existsSync(png)) {
          const hash = encodeURIComponent(JSON.stringify(resolve(sh)));
          await c.send("Page.navigate", { url: "about:blank" }); await sleep(100);
          await c.send("Page.navigate", { url: url(path.join(HERE, "video_muc2_slide.html")) + "?n=" + Date.now() + "#" + hash });
          for (let k = 0; k < 80; k++) { if (await c.ev("!!window.__ready")) break; await sleep(100); }
          await sleep(300);
          fs.writeFileSync(png, Buffer.from((await c.send("Page.captureScreenshot", { format: "png" })).data, "base64"));
        }
        const sd = (i + 1 < sc.shots.length ? starts[i + 1] : dur) - starts[i];
        const piece = path.join(WORK, "seg", `${sc.id}_${i + 1}.mp4`);
        // Hình tĩnh như hai video bài 0.1 và 0.2: chỉ làm mờ vào 0,2 giây (nhẹ, dựng nhanh).
        ff(["-loop", "1", "-framerate", "30", "-i", png, "-t", sd.toFixed(3), "-vf", "fade=t=in:st=0:d=0.2,format=yuv420p",
          "-an", ...ENC_V, "-tune", "stillimage", piece]);
        pieces.push(piece);
      }
      const list = path.join(WORK, "seg", `${sc.id}.txt`);
      fs.writeFileSync(list, pieces.map(p => `file '${p.replace(/\\/g, "/")}'`).join("\n"));
      const vOnly = path.join(WORK, "seg", `${sc.id}_v.mp4`);
      ff(["-f", "concat", "-safe", "0", "-i", list, "-c", "copy", vOnly]);
      if (sc.say) {
        ff(["-i", vOnly, "-i", path.join(WORK, "audio", `${sc.id}.mp3`), "-filter_complex", `[1:a]aresample=48000,atempo=${SPEED},loudnorm=I=-15.5:TP=-1.0:LRA=9,aresample=48000,apad[a]`, "-map", "0:v", "-map", "[a]",
          "-t", dur.toFixed(3), "-c:v", "copy", ...ENC_A, sceneFile]);
      } else {
        ff(["-i", vOnly, "-f", "lavfi", "-t", dur.toFixed(3), "-i", "anullsrc=r=48000:cl=stereo", "-map", "0:v", "-map", "1:a", "-t", dur.toFixed(3), "-c:v", "copy", ...ENC_A, sceneFile]);
      }
      parts.push(sceneFile);
      console.log("xong cảnh", sc.id, dur.toFixed(1) + "s", "| mốc hình:", starts.map(t => t.toFixed(1)).join(", "));
    }

    // Mốc bắt đầu từng cảnh trong video hoàn chỉnh (dùng làm mục lục chương, câu hỏi và phụ đề).
    const probe = f => parseFloat(execFileSync("ffprobe", ["-v", "error", "-show_entries", "format=duration", "-of", "csv=p=0", f]).toString().trim());
    const starts = {}, gwords = []; let t0 = 0;
    for (let i = 0; i < parts.length; i++) {
      const id = i === 0 ? "MONTAGE" : path.basename(parts[i], ".mp4");
      starts[id] = +t0.toFixed(2);
      const wf = path.join(WORK, "words", id + ".json");
      if (fs.existsSync(wf)) JSON.parse(fs.readFileSync(wf, "utf8")).forEach(w => gwords.push({ w: w.w, s: +(t0 + w.s / SPEED).toFixed(2), sc: id }));
      t0 += probe(parts[i]);
    }
    // 3. Ghép tất cả
    const all = path.join(WORK, "seg", "all.txt");
    fs.writeFileSync(all, parts.map(p => `file '${p.replace(/\\/g, "/")}'`).join("\n"));
    const outDir = only.length ? WORK : path.join(PROJECT, "04_VideoHoanChinh", "MV");
    fs.mkdirSync(outDir, { recursive: true });
    const out = path.join(outDir, only.length ? "xem_thu.mp4" : `${cfg.file.replace("MuC2", "V0").replace(/^M00_/, "")}_v1.mp4`);
    ff(["-f", "concat", "-safe", "0", "-i", all, "-c", "copy", "-movflags", "+faststart", out]);
    const dur = execFileSync("ffprobe", ["-v", "error", "-show_entries", "format=duration", "-of", "csv=p=0", out]).toString().trim();
    if (!only.length) {
      fs.writeFileSync(out.replace(/\.mp4$/, ".json"), JSON.stringify({ duration: +(+dur).toFixed(2), scenes: starts }, null, 1));
      fs.writeFileSync(path.join(WORK, "words_all.json"), JSON.stringify(gwords));
    }
    console.log("Xong:", out, Math.round(+dur) + " giây");
  } catch (e) { console.error("LỖI:", e.message); process.exitCode = 1; }
  c.close();
})();
