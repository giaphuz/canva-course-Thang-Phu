// Khung Đăng nhập | Đăng ký trên trang giới thiệu khoá (JavaScript thuần, trang này không chạy bộ JS của Moodle).
(function () {
  "use strict";
  var root = document.getElementById("edtech-auth");
  if (!root) { return; }
  var sheet = root.querySelector(".ea__dialog");
  var tabs = root.querySelector(".ea__tabs");
  var frog = root.querySelector(".ea__frog");
  var say = root.querySelector(".ea__say");
  var lastFocus = null;

  function pose(name, line) {
    var url = frog.dataset[name] || frog.dataset.wave;
    if (url && frog.getAttribute("src") !== url) {
      frog.classList.remove("is-pop"); void frog.offsetWidth; frog.classList.add("is-pop"); frog.src = url;
    }
    if (line) { say.textContent = line; }
  }

  function tab(name, focus) {
    tabs.dataset.active = name;
    root.querySelectorAll("[role=tab]").forEach(function (t) { t.setAttribute("aria-selected", t.dataset.eaTab === name ? "true" : "false"); });
    root.querySelectorAll("[role=tabpanel]").forEach(function (p) { p.hidden = p.id !== "ea-" + name; });
    pose("wave", name === "signup" ? "Chọn vai trò rồi tạo tài khoản nhé!" : "Chào bạn! Vào học tiếp nào.");
    if (focus) {
      var f = root.querySelector("#ea-" + name + " input:not([type=hidden]):not([type=radio]):not([tabindex='-1'])");
      if (f) { setTimeout(function () { f.focus(); }, 80); }
    }
  }

  function open(name) {
    lastFocus = document.activeElement;
    root.hidden = false;
    document.body.classList.add("ea-lock");
    void root.offsetWidth; // ép trình duyệt vẽ trạng thái đóng trước để có hiệu ứng mở (không phụ thuộc requestAnimationFrame).
    root.classList.add("is-open");
    tab(name || "login", true);
  }

  function close() {
    root.classList.remove("is-open");
    document.body.classList.remove("ea-lock");
    setTimeout(function () { root.hidden = true; }, 250);
    if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
    if (history.replaceState) { history.replaceState(null, "", location.pathname); }
  }

  // Nút trên trang: Đăng nhập / Đăng ký học. Đã đăng nhập thì "course" đưa thẳng vào khoá.
  document.addEventListener("click", function (e) {
    var a = e.target.closest("[data-auth]");
    if (!a) { return; }
    e.preventDefault();
    if (a.dataset.auth === "course") { location.href = root.dataset.course; return; }
    open(a.dataset.auth);
  });
  root.addEventListener("click", function (e) {
    if (e.target.closest("[data-ea-close]")) { close(); }
    var t = e.target.closest("[data-ea-tab]");
    if (t) { tab(t.dataset.eaTab, true); }
    var eye = e.target.closest("[data-ea-eye]");
    if (eye) {
      var input = eye.parentNode.querySelector("input");
      var show = input.type === "password";
      input.type = show ? "text" : "password";
      eye.setAttribute("aria-pressed", show ? "true" : "false");
      eye.setAttribute("aria-label", show ? "Ẩn mật khẩu" : "Hiện mật khẩu");
    }
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && !root.hidden) { close(); }
    if (e.key === "Tab" && !root.hidden) {
      var items = sheet.querySelectorAll("a[href], button:not([disabled]), input:not([type=hidden]):not([tabindex='-1'])");
      var visible = Array.prototype.filter.call(items, function (el) { return el.offsetParent !== null; });
      if (!visible.length) { return; }
      var first = visible[0], last = visible[visible.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  // Ếch quay lưng khi gõ mật khẩu.
  root.querySelectorAll("input[type=password]").forEach(function (p) {
    p.addEventListener("focus", function () { pose("back", "Ếch quay đi rồi, cứ gõ mật khẩu nhé!"); });
    p.addEventListener("blur", function () { pose("wave"); });
  });

  // Vai trò: đổi chữ trên nút, gắn vai trò vào nút Google.
  var signupForm = root.querySelector("[data-ea-form=signup]");
  function syncRole() {
    var role = (signupForm.querySelector("input[name=role]:checked") || {}).value || "student";
    var btn = signupForm.querySelector(".ea__btn");
    btn.textContent = role === "teacher" ? btn.dataset.teacher : btn.dataset.student;
    signupForm.querySelectorAll("[data-ea-google]").forEach(function (g) { g.href = g.href.replace(/role=\w+/, "role=" + role); });
    signupForm.querySelectorAll("[data-ea-student]").forEach(function (b) { b.hidden = role === "teacher"; });
    return role;
  }
  signupForm.addEventListener("change", function (e) {
    if (e.target.name === "role") {
      var r = syncRole();
      pose(r === "teacher" ? "letter" : "cheer", r === "teacher" ? "Giáo viên cần ban quản trị duyệt. Mình sẽ báo ngay!" : "Đăng ký xong, đơn vào khoá của bạn sẽ được duyệt sớm nhé!");
    }
  });
  syncRole();

  // Kiểm tra ngay khi gõ.
  var email = signupForm.querySelector("input[name=email]");
  var emailHint = signupForm.querySelector("[data-ea-hint=email]");
  var emailDefault = emailHint.textContent;
  email.addEventListener("input", function () {
    var v = email.value.trim().toLowerCase();
    var ok = /^[^\s@]+@gmail\.com$/.test(v);
    emailHint.classList.toggle("is-bad", v.length > 3 && !ok);
    emailHint.classList.toggle("is-ok", ok);
    emailHint.textContent = !v || ok ? (ok ? "Gmail hợp lệ. Thông báo và chứng nhận sẽ gửi về đây." : emailDefault) : "Cần là địa chỉ Gmail, ví dụ ten.ban@gmail.com.";
  });
  var pw = signupForm.querySelector("input[name=password]");
  var bar = signupForm.querySelector(".ea__meter i");
  var pwHint = signupForm.querySelector("[data-ea-hint=password]");
  var pwDefault = pwHint.textContent;
  function pwScore(v) {
    var s = 0;
    if (v.length >= 8) { s++; }
    if (/[a-z]/.test(v)) { s++; }
    if (/[A-Z]/.test(v)) { s++; }
    if (/\d/.test(v)) { s++; }
    if (/[^A-Za-z0-9]/.test(v)) { s++; }
    return s;
  }
  pw.addEventListener("input", function () {
    var s = pwScore(pw.value);
    bar.style.width = (s * 20) + "%";
    bar.style.backgroundColor = s >= 5 ? "var(--success)" : (s >= 3 ? "#E0A82E" : "var(--ruby-500)");
    var missing = [];
    if (pw.value.length < 8) { missing.push("đủ 8 ký tự"); }
    if (!/[A-Z]/.test(pw.value)) { missing.push("chữ hoa"); }
    if (!/[a-z]/.test(pw.value)) { missing.push("chữ thường"); }
    if (!/\d/.test(pw.value)) { missing.push("số"); }
    if (!/[^A-Za-z0-9]/.test(pw.value)) { missing.push("ký tự đặc biệt"); }
    pwHint.classList.toggle("is-ok", !missing.length);
    pwHint.textContent = !pw.value ? pwDefault : (missing.length ? "Còn thiếu: " + missing.join(", ") + "." : "Mật khẩu mạnh rồi!");
  });

  // Gửi form: kiểm tra nhanh, khoá nút để không bấm hai lần.
  root.querySelectorAll("form").forEach(function (f) {
    f.addEventListener("submit", function (e) {
      var bad = null;
      f.querySelectorAll("input[required]").forEach(function (i) {
        var empty = !i.value.trim();
        i.setAttribute("aria-invalid", empty ? "true" : "false");
        if (empty && !bad) { bad = i; }
      });
      if (f === signupForm && !bad) {
        if (!/^[^\s@]+@gmail\.com$/i.test(email.value.trim())) { bad = email; }
        else if (pwScore(pw.value) < 5) { bad = pw; }
      }
      if (bad) {
        e.preventDefault();
        bad.setAttribute("aria-invalid", "true");
        bad.focus();
        pose("letter", "Còn ô chưa đúng, bạn xem lại dòng chữ đỏ nhé.");
        return;
      }
      var btn = f.querySelector(".ea__btn");
      btn.disabled = true;
      btn.textContent = f === signupForm ? "Đang tạo tài khoản…" : "Đang đăng nhập…";
      pose("cheer", "Chờ mình một chút nhé!");
    });
  });

  // Đồng bộ sáng/tối với Moodle (cookie theme_boost_colourmode) khi bấm nút đổi giao diện của trang giới thiệu.
  var themeBtn = document.getElementById("themeBtn");
  function syncTheme() {
    var mode = document.documentElement.dataset.theme === "dark" ? "dark" : "light";
    document.cookie = "theme_boost_colourmode=" + mode + "; path=/; max-age=31536000; SameSite=Lax" + (location.protocol === "https:" ? "; Secure" : "");
  }
  if (themeBtn) { themeBtn.addEventListener("click", function () { setTimeout(syncTheme, 0); }); }
  syncTheme();

  if (root.dataset.open) { open(root.dataset.open); }
})();
