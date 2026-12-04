/* Bộ vẽ poster SVG cho bài tự kiểm tra đầu vào. Mọi tham số đều đo được để chấm điểm. */
var Pz = (function () {
  var FF = {
    sans: 'Arial, Helvetica, sans-serif',
    verdana: 'Verdana, Geneva, sans-serif',
    serif: 'Georgia, "Times New Roman", serif',
    mono: '"Courier New", monospace',
    script: '"Brush Script MT","Segoe Script",cursive',
    round: '"Comic Sans MS","Chalkboard SE",cursive',
    display: 'Impact, "Arial Black", sans-serif'
  };
  var PAL = {
    navy:  {bg: '#ffffff', band: '#1f3a5f', titleCol: '#ffffff', subCol: '#f2a541', text: '#2b3640', muted: '#5b6b79', accent: '#f2a541', ctaCol: '#1f3a5f'},
    teal:  {bg: '#f7fbfa', band: '#264653', titleCol: '#ffffff', subCol: '#e9c46a', text: '#26323a', muted: '#4b5d68', accent: '#e9c46a', ctaCol: '#264653'},
    sunny: {bg: '#fffaf0', band: '#f2a541', titleCol: '#ffffff', subCol: '#fff3d6', text: '#2b3640', muted: '#6b7c8a', accent: '#1f3a5f', ctaCol: '#ffffff'},
    neon:  {bg: '#ff4fa3', band: '#7c4dff', titleCol: '#ffff00', subCol: '#00e5ff', text: '#00e5ff', muted: '#ffff00', accent: '#00c853', ctaCol: '#ffffff'}
  };
  var GAP = {grouped: [4, 22], even: [12, 12], tight: [3, 6], inverted: [18, 5]};

  function esc(s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;'); }
  function lum(h) {
    h = h.replace('#', '');
    if (h.length === 3) { h = h.split('').map(function (c) { return c + c; }).join(''); }
    var c = [0, 2, 4].map(function (i) { return parseInt(h.substr(i, 2), 16) / 255; }).map(function (v) {
      return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
    });
    return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
  }
  function ratio(a, b) {
    var x = lum(a), y = lum(b);
    return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05);
  }

  function poster(o) {
    var d = {
      W: 300, H: 400, m: 24, align: 'left', ts: 30, ds: 20, bs: 13, gap: 'grouped',
      f: {sub: 'sans', title: 'sans', date: 'sans', body: 'sans', cta: 'sans'},
      sub: 'CLB ÂM NHẠC BÁCH KHOA', title: ['ĐÊM NHẠC', 'ACOUSTIC'],
      when: '20/12, 19:00', where: 'Hội trường C2', bullets: ['Vào cửa miễn phí', '6 tiết mục', 'Có quà tặng'],
      cta: 'ĐĂNG KÝ: BIT.LY/ACOUSTIC', dateW: 700, titleW: 800, bodyCol: null, dateCol: null, accentBody: false
    };
    var k;
    for (k in PAL.navy) { d[k] = PAL.navy[k]; }
    for (k in o) { if (k !== 'f') { d[k] = o[k]; } }
    d.f = Object.assign({}, d.f, o.f || {});
    var W = d.W, m = d.m, gi = GAP[d.gap][0], go = GAP[d.gap][1], idx = 0, parts = [];
    var pos = function () {
      var i = idx++;
      if (d.align === 'center') { return {x: W / 2, a: 'middle'}; }
      if (d.align === 'messy') { return {x: m + [0, 40, 12, 70, 24, 52][i % 6], a: 'start'}; }
      return {x: m, a: 'start'};
    };
    var T = function (p, y, s, size, fill, fam, w, extra) {
      return '<text x="' + p.x + '" y="' + y + '" text-anchor="' + p.a + '" font-family=\'' + FF[fam] + '\' font-size="' + size +
        '" font-weight="' + (w || 400) + '" fill="' + fill + '"' + (extra || '') + '>' + esc(s) + '</text>';
    };
    var y = Math.max(m, 14) + 10;
    parts.push(T(pos(), y, d.sub, 10, d.subCol, d.f.sub, 700, ' letter-spacing="1.5"'));
    y += 6;
    d.title.forEach(function (t) { y += d.ts; parts.push(T(pos(), y, t, d.ts, d.titleCol, d.f.title, d.titleW)); y += 4; });
    var bandH = y + 16;
    y = bandH + go;
    var bodyCol = d.bodyCol || d.text, mutedCol = d.muted;
    var block = function (label, value, size, w, col, fam) {
      y += 9; parts.push(T(pos(), y, label, 9, mutedCol, d.f.body, 700, ' letter-spacing="1"'));
      y += gi + size; parts.push(T(pos(), y, value, size, col, fam, w));
      y += go;
    };
    var p0 = idx;
    block('THỜI GIAN', d.when, d.ds, d.dateW, d.dateCol || d.text, d.f.date);
    block('ĐỊA ĐIỂM', d.where, Math.max(d.bs + 2, 14), 600, d.text, d.f.body);
    d.bullets.forEach(function (b) {
      y += d.bs; parts.push(T(pos(), y, '• ' + b, d.bs, d.accentBody ? d.accent : bodyCol, d.f.body, 400));
      y += gi > 10 ? 9 : 7;
    });
    y += go - 6;
    var cp = pos(), bw = 176, bx = cp.a === 'middle' ? W / 2 - bw / 2 : cp.x;
    parts.push('<rect x="' + bx + '" y="' + y + '" width="' + bw + '" height="30" rx="15" fill="' + d.accent + '"/>');
    parts.push(T({x: bx + bw / 2, a: 'middle'}, y + 20, d.cta, 11, d.ctaCol, d.f.cta, 700));
    var H = Math.max(d.H, y + 30 + m);
    return '<svg class="pz" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Poster">' +
      '<rect width="' + W + '" height="' + H + '" fill="' + d.bg + '"/><rect width="' + W + '" height="' + bandH + '" fill="' + d.band + '"/>' +
      parts.join('') + '</svg>';
  }

  /* Poster nhiều lỗi cho phần tìm lỗi (8 vùng). Toạ độ vùng nằm trong ZONES. */
  var ZONES = [
    {id: 0, x: 12, y: 24, w: 214, h: 50, p: 'Phân cấp', t: 'Tiêu đề và dòng phụ cùng cỡ, cùng độ đậm: mắt không biết đọc gì trước.'},
    {id: 1, x: 224, y: 12, w: 80, h: 36, p: 'Màu và font', t: 'Logo bị kéo dãn ngang: tỉ lệ ảnh và chữ bị méo.'},
    {id: 2, x: 12, y: 108, w: 296, h: 42, p: 'Tương phản', t: 'Chữ xám xanh trên nền xanh nhạt: tương phản khoảng 1,7:1, cần từ 4,5:1.'},
    {id: 3, x: 12, y: 164, w: 292, h: 80, p: 'Khoảng trắng', t: 'Nhãn "Địa điểm" nằm sát dòng thời gian ở trên, xa giá trị của nó: sai nguyên tắc gần nhau.'},
    {id: 4, x: 12, y: 256, w: 210, h: 60, p: 'Căn lề', t: 'Ba dấu đầu dòng lệch nhau vài điểm ảnh: không bám cùng một đường gióng.'},
    {id: 5, x: 0, y: 322, w: 320, h: 18, p: 'Khoảng trắng', t: 'Dòng chữ sát mép trái và phải trang: thiếu lề an toàn.'},
    {id: 6, x: 12, y: 346, w: 296, h: 42, p: 'Phân cấp', t: 'Đoạn IN HOA nhiều dòng, giãn dòng quá chặt: dấu tiếng Việt dính nhau, khó đọc.'},
    {id: 7, x: 12, y: 394, w: 296, h: 24, p: 'Màu và font', t: 'Một dòng dùng ba font khác nhau (chân, đơn cách, viết tay) và ba màu.'}
  ];
  function flawed() {
    var s = '<svg class="pz" id="fp" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 420" role="img" aria-label="Poster có lỗi">';
    s += '<rect width="320" height="420" fill="#fbfbfb"/><rect width="320" height="96" fill="#1f3a5f"/>';
    s += '<text x="24" y="44" font-family=\'' + FF.sans + '\' font-size="17" font-weight="700" fill="#ffffff">NGÀY HỘI VIỆC LÀM</text>';
    s += '<text x="24" y="66" font-family=\'' + FF.sans + '\' font-size="17" font-weight="700" fill="#f2a541">Sinh viên Bách khoa 2027</text>';
    s += '<ellipse cx="264" cy="30" rx="34" ry="12" fill="#f2a541"/><text transform="translate(238 35) scale(1.9 .7)" font-family=\'' + FF.sans + '\' font-size="14" font-weight="700" fill="#1f3a5f">CLB</text>';
    s += '<rect y="108" width="320" height="44" fill="#c7d3e0"/><text x="24" y="136" font-family=\'' + FF.sans + '\' font-size="17" font-weight="700" fill="#a9b9cc">50+ doanh nghiệp tuyển dụng</text>';
    s += '<text x="24" y="176" font-family=\'' + FF.sans + '\' font-size="9" font-weight="700" fill="#6b7c8a" letter-spacing="1">THỜI GIAN</text>';
    s += '<text x="24" y="193" font-family=\'' + FF.sans + '\' font-size="13" fill="#2b3640">8h00 đến 17h00, thứ Bảy 15/3</text>';
    s += '<text x="24" y="206" font-family=\'' + FF.sans + '\' font-size="9" font-weight="700" fill="#6b7c8a" letter-spacing="1">ĐỊA ĐIỂM</text>';
    s += '<text x="24" y="238" font-family=\'' + FF.sans + '\' font-size="13" fill="#2b3640">Hội trường C2, ĐH Bách khoa Hà Nội</text>';
    s += '<text x="24" y="268" font-family=\'' + FF.sans + '\' font-size="13" fill="#2b3640">• Phỏng vấn trực tiếp</text>';
    s += '<text x="31" y="287" font-family=\'' + FF.sans + '\' font-size="13" fill="#2b3640">• Sửa CV miễn phí</text>';
    s += '<text x="27" y="306" font-family=\'' + FF.sans + '\' font-size="13" fill="#2b3640">• Quà tặng hấp dẫn</text>';
    s += '<text x="1" y="334" textLength="318" lengthAdjust="spacingAndGlyphs" font-family=\'' + FF.sans + '\' font-size="12" fill="#2b3640">Sinh viên mang thẻ để vào cửa và nhận quà tặng khi tham dự nhé</text>';
    ['TẤT CẢ SINH VIÊN CÓ THỂ ĐẾN THAM QUAN', 'GIAN HÀNG, ĐƯỢC TƯ VẤN HƯỚNG NGHỀ VÀ', 'LỘ TRÌNH SỰ NGHIỆP, MIỄN PHÍ HOÀN TOÀN.'].forEach(function (l, i) {
      s += '<text x="24" y="' + (360 + i * 10) + '" font-family=\'' + FF.sans + '\' font-size="10" fill="#2b3640">' + l + '</text>';
    });
    s += '<text x="24" y="410" font-family=\'' + FF.serif + '\' font-style="italic" font-size="13" fill="#e91e63">Đăng ký:</text>';
    s += '<text x="88" y="410" font-family=\'' + FF.mono + '\' font-size="13" fill="#009688">bit.ly/ngayhoi</text>';
    s += '<text x="214" y="410" font-family=\'' + FF.script + '\' font-size="15" fill="#4caf50">Hotline 09xx</text>';
    ZONES.forEach(function (z) { s += '<rect class="zone" data-z="' + z.id + '" x="' + z.x + '" y="' + z.y + '" width="' + z.w + '" height="' + z.h + '" rx="6"/>'; });
    return s + '</svg>';
  }

  return {poster: poster, flawed: flawed, ZONES: ZONES, PAL: PAL, FF: FF, ratio: ratio};
})();
