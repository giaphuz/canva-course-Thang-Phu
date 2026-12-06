/* Bộ sinh poster SVG theo tham số, dùng chung cho 3 gói SCORM.
   opt: {title, sub, lines[], titleSize(14-44), align:'left'|'center'|'messy', margin(4-40),
         palette:'navy'|'teal'|'rainbow'|'low', fonts:2|5, photo:bool, w, h} */
var Designs = (function () {
  var PAL = {
    navy: {bg: '#f6f4ef', band: '#1f3a5f', title: '#ffffff', text: '#2b3640', accent: '#f2a541'},
    teal: {bg: '#ffffff', band: '#264653', title: '#ffffff', text: '#2b3640', accent: '#e9c46a'},
    low:  {bg: '#e9eef3', band: '#cfd9e2', title: '#e9eef3', text: '#b8c4cf', accent: '#d7dee5'},
    rainbow: {bg: '#ff4fa3', band: '#7c4dff', title: '#ffff00', text: '#00e5ff', accent: '#00c853'}
  };
  var GOOD_FONTS = ['Montserrat, Arial, sans-serif', 'Arial, sans-serif'];
  var BAD_FONTS = ['Comic Sans MS, cursive', 'Times New Roman, serif', 'Impact, sans-serif', 'Courier New, monospace', 'Brush Script MT, cursive'];
  function esc(s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;'); }
  function poster(o) {
    o = Object.assign({title: 'TUYỂN THÀNH VIÊN', sub: 'CLB TRUYỀN THÔNG', lines: ['Học thiết kế từ A đến Z', 'Làm sự kiện thật', 'Chứng nhận cuối kỳ'],
      titleSize: 32, align: 'left', margin: 24, palette: 'navy', fonts: 2, photo: true, w: 300, h: 380, cta: 'ĐĂNG KÝ TRƯỚC 30/12'}, o);
    var p = PAL[o.palette] || PAL.navy, W = o.w, H = o.h, m = o.margin;
    var f = function (i) { return o.fonts <= 2 ? GOOD_FONTS[i % 2] : BAD_FONTS[i % BAD_FONTS.length]; };
    var xs = function (i) {
      if (o.align === 'center') return {x: W / 2, a: 'middle'};
      if (o.align === 'messy') return {x: [m, m + 38, m + 12, m + 64, m + 22, m + 50][i % 6], a: 'start'};
      return {x: m, a: 'start'};
    };
    var s = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + W + ' ' + H + '" width="' + W + '" style="background:' + p.bg + ';border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.15)">';
    s += '<rect width="' + W + '" height="' + H + '" fill="' + p.bg + '"/>';
    var bandH = Math.round(H * 0.44);
    s += '<rect x="0" y="0" width="' + W + '" height="' + bandH + '" fill="' + p.band + '"/>';
    if (o.photo) s += '<circle cx="' + (W - 34) + '" cy="34" r="22" fill="' + p.accent + '" opacity=".95"/><circle cx="' + (W - 34) + '" cy="34" r="10" fill="' + p.band + '" opacity=".5"/>';
    var y = Math.max(m + 18, 40), i = 0, pos;
    pos = xs(i++); s += '<text x="' + pos.x + '" y="' + y + '" text-anchor="' + pos.a + '" font-family="' + f(0) + '" font-size="12" font-weight="700" letter-spacing="2" fill="' + p.accent + '">' + esc(o.sub) + '</text>';
    var words = o.title.split(' '), half = Math.ceil(words.length / 2), t1 = words.slice(0, half).join(' '), t2 = words.slice(half).join(' ');
    // Tự thu nhỏ để tiêu đề không tràn khung (ước lượng bề rộng chữ in đậm ~0.66 cỡ chữ)
    var avail = W - 2 * Math.max(m, 12), longest = Math.max(t1.length, t2.length);
    var ts = Math.min(o.titleSize, Math.floor(avail / (0.66 * longest)));
    y += ts + 10;
    pos = xs(i++); s += '<text x="' + pos.x + '" y="' + y + '" text-anchor="' + pos.a + '" font-family="' + f(1) + '" font-size="' + ts + '" font-weight="800" fill="' + p.title + '">' + esc(t1) + '</text>';
    if (t2) { y += ts + 4; pos = xs(i++); s += '<text x="' + pos.x + '" y="' + y + '" text-anchor="' + pos.a + '" font-family="' + f(2) + '" font-size="' + ts + '" font-weight="800" fill="' + p.title + '">' + esc(t2) + '</text>'; }
    y = bandH + Math.max(26, m + 6);
    o.lines.forEach(function (l, k) {
      pos = xs(i++);
      s += '<text x="' + pos.x + '" y="' + y + '" text-anchor="' + pos.a + '" font-family="' + f(3 + k) + '" font-size="13" fill="' + p.text + '">• ' + esc(l) + '</text>';
      y += Math.max(18, 14 + m * 0.5);
    });
    var by = Math.min(H - m - 36, y + 10);
    pos = xs(i++);
    var bx = pos.a === 'middle' ? W / 2 - 80 : pos.x;
    s += '<rect x="' + bx + '" y="' + by + '" width="160" height="34" rx="17" fill="' + p.accent + '"/>';
    s += '<text x="' + (bx + 80) + '" y="' + (by + 22) + '" text-anchor="middle" font-family="' + f(4) + '" font-size="12" font-weight="700" fill="' + p.band + '">' + esc(o.cta) + '</text>';
    return s + '</svg>';
  }
  return {poster: poster, PAL: PAL};
})();
