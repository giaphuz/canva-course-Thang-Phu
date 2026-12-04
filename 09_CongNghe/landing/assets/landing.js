/* Landing khoá Canva: đổi giao diện sáng/tối, thanh so sánh trước/sau, lộ trình, bảng so sánh, hiện dần. */
(() => {
  const root = document.documentElement;
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const icon = name => `<svg class="i" aria-hidden="true"><use href="#i-${name}"/></svg>`;

  /* sáng / tối */
  document.getElementById("themeBtn").addEventListener("click", () => {
    const next = root.dataset.theme === "dark" ? "light" : "dark";
    const apply = () => { root.dataset.theme = next; try { localStorage.setItem("edtech-theme", next); } catch (e) {} };
    document.startViewTransition && !reduce ? document.startViewTransition(apply) : apply();
  });

  /* nút đăng ký dính đáy (điện thoại) + tô mục đang xem trên thanh điều hướng */
  const stick = document.getElementById("stick"), ctas = document.querySelector(".hero .ctas");
  const links = [...document.querySelectorAll(".nav-links a")];
  const targets = links.map(a => document.querySelector(a.getAttribute("href")));
  const onScroll = () => {
    const r = ctas.getBoundingClientRect();
    const nearEnd = innerHeight + scrollY > document.body.scrollHeight - 420;
    stick.classList.toggle("show", r.bottom < 0 && !nearEnd);
    let cur = -1;
    targets.forEach((t, i) => { if (t && t.getBoundingClientRect().top < innerHeight * .4) cur = i; });
    links.forEach((a, i) => a.classList.toggle("on", i === cur));
  };
  addEventListener("scroll", onScroll, { passive: true }); onScroll();

  /* poster trước / sau */
  const cmp = document.getElementById("compare"), slider = document.getElementById("slider");
  const set = v => cmp.style.setProperty("--pos", v + "%");
  slider.addEventListener("input", () => set(slider.value));
  let touched = false; slider.addEventListener("pointerdown", () => touched = true, { once: true });
  if (!reduce) {
    // gợi ý kéo: đưa thanh qua lại đúng một lần
    const frames = [[0, 50], [600, 50], [1300, 78], [2100, 24], [2800, 50]];
    const t0 = performance.now() + 700;
    const tick = now => {
      if (touched) return;
      const t = now - t0; if (t < 0) return requestAnimationFrame(tick);
      let v = 50;
      for (let i = 1; i < frames.length; i++) {
        if (t <= frames[i][0]) { const [ta, va] = frames[i - 1], [tb, vb] = frames[i]; const p = (t - ta) / (tb - ta), e = p < .5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2; v = va + (vb - va) * e; break; }
      }
      set(v); slider.value = Math.round(v);
      if (t < frames[frames.length - 1][0]) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }

  /* lộ trình */
  const MODS = [
    { n: "0", t: "Nền tảng: thao tác và con mắt thiết kế", s: "Bỏ qua được nếu bài tự kiểm tra đạt từ 70 điểm", min: "36 phút", skip: true, open: true, ls: [
      ["TK", "Bài tự kiểm tra đầu vào: bạn đang ở mức nào?", "Checklist, 5 câu chọn hình, sửa một poster có lỗi", "12 phút"],
      ["0.1", "Thao tác nền: từ mẫu có sẵn đến file hoàn chỉnh", "Layers, thước kẻ, nhóm đối tượng, phím tắt, lưu và tải về", "12 phút"],
      ["0.2", "Bốn nguyên tắc nhìn", "Phân cấp, căn lề, khoảng trắng, màu và font", "12 phút"]] },
    { n: "1", t: "Poster và bài đăng: một trang, thu hút ngay", s: "Từ mẫu có sẵn tới bản in, bài đăng và story", min: "48 phút", ls: [
      ["1.1", "Poster tuyển thành viên", "Từ mẫu thành bản của riêng bạn", "12 phút"],
      ["1.2", "Poster sự kiện", "Biến một tấm ảnh thành điểm nhấn", "12 phút"],
      ["1.3", "Chữ làm điểm nhấn", "Tiêu đề poster nổi bật", "12 phút"],
      ["1.4", "Xuất file và đổi cỡ", "Một poster ra bản in, bài đăng và story", "12 phút"]] },
    { n: "2", t: "Slide thuyết trình: rõ ý, gọn mắt", s: "Từ đề cương chữ dài tới bộ slide trình chiếu", min: "24 phút", ls: [
      ["2.1", "Bộ 8 slide", "Biến đề cương thành bài thuyết trình", "12 phút"],
      ["2.2", "Slide số liệu và quy trình", "Đọc hiểu trong 5 giây", "12 phút"]] },
    { n: "3", t: "CV và infographic: thông tin gọn, dễ đọc", s: "Sản phẩm cho xin việc và làm báo cáo", min: "24 phút", ls: [
      ["3.1", "CV một trang", "Thông tin gọn, dễ đọc", "12 phút"],
      ["3.2", "Infographic", "Biến số liệu thành một trang đọc từ trên xuống", "12 phút"]] },
  ];
  document.getElementById("road").innerHTML = MODS.map((m, i) => `
    <details class="card mod" data-reveal style="--i:${i}" ${m.open ? "open" : ""}>
      <summary><span class="num">${m.n}</span><div><h3>Module ${m.n}: ${m.t}</h3><div class="sub2">${m.s}</div></div><span class="time">${m.ls.length} bài · ${m.min}</span>${icon("chevron-down").replace('class="i"', 'class="i chev"')}</summary>
      ${m.skip ? `<div class="skipnote">${icon("sparkles")}Làm bài tự kiểm tra trước. Từ 70 điểm trở lên, bạn vào thẳng Module 1.</div>` : ""}
      <ul class="lessons">${m.ls.map(l => `<li><code>${l[0]}</code><div><b>${l[1]}</b><span>${l[2]}</span></div><em>${l[3]}</em></li>`).join("")}</ul>
    </details>`).join("");

  /* so sánh với các cách học khác */
  const VS = [
    ["Video miễn phí trên YouTube, TikTok", "Nhiều nhưng rời rạc, không có lộ trình, không có bài tập hay phản hồi", "Có lộ trình, bài tập và tiêu chí chấm rõ ràng"],
    ["Khoá dạy theo từng tính năng", "Đi qua từng nút, dài, học xong vẫn chưa ra sản phẩm", "Chia theo sản phẩm, bài ngắn, công cụ nào cần thì học công cụ đó"],
    ["Khoá quốc tế", "Phần lớn bằng tiếng Anh, ví dụ xa với bối cảnh Việt Nam", "Ví dụ từ CLB, môn học và CV của sinh viên Việt Nam"],
    ["Workshop của CLB", "Học trực tiếp nhưng theo đợt, không xem lại được", "Xem video bất cứ lúc nào; thử thách cuối khoá có người chấm"],
    ["Tự mày mò với mẫu sẵn và AI", "Nhanh nhưng làm theo cảm tính, không có tiêu chí tự đánh giá", "Dạy lý do đằng sau từng lựa chọn thiết kế"],
  ];
  document.getElementById("vs").innerHTML = VS.map((r, i) => `
    <div class="vs-row" data-reveal style="--i:${i}"><div class="them">${icon("x")}<div><b>${r[0]}</b><span>${r[1]}</span></div></div><div class="arrow" aria-hidden="true">${icon("arrow-right")}</div><div class="us">${icon("check")}<span>${r[2]}</span></div></div>`).join("");

  /* hiện dần khi cuộn tới (một lần) */
  const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } }), { threshold: .12, rootMargin: "0px 0px -30px 0px" });
  document.querySelectorAll("[data-reveal]").forEach(el => io.observe(el));
})();
