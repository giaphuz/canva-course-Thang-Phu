# -*- coding: utf-8 -*-
"""Sinh template slide bài giảng chung của khóa Canva (C05).
Chạy:  python build_slide_template.py
Kết quả: 06_TaiNguyenChung/TemplateSlide/Chung_TemplateSlide_v1.pptx  (16:9, 1920x1080, font Be Vietnam Pro)
Mỗi trang là một kiểu slide mẫu, điền sẵn nội dung thật của bài 1.2 để nhóm thay chữ.
"""
import os
from pptx import Presentation
from pptx.util import Emu, Pt
from pptx.dml.color import RGBColor
from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import PP_ALIGN, MSO_ANCHOR
from pptx.enum.dml import MSO_LINE

HERE = os.path.dirname(os.path.abspath(__file__))
PROJECT = os.path.dirname(os.path.dirname(HERE))
BRAND = os.path.join(PROJECT, "06_TaiNguyenChung", "ThuongHieu")
OUT = os.path.join(PROJECT, "06_TaiNguyenChung", "TemplateSlide", "Chung_TemplateSlide_v1.pptx")


def asset(name):
    """Logo nằm trong ThuongHieu/Logo, sticker linh vật trong ThuongHieu/LinhVat/Sticker."""
    sub = ("Logo",) if name.startswith("edtech-") else ("LinhVat", "Sticker")
    return os.path.join(BRAND, *sub, name)

FONT = "Be Vietnam Pro"
HAND = FONT  # một họ font duy nhất: không dùng font viết tay
C = dict(
    teal="00C4CC", teal50="EDFBFB", teal100="D9F6F7", teal300="75DFE3", teal800="007178", tealInk="06222A",
    violet="5A32FA", violet50="F3F1FF", violetLight="A79BFF",
    ruby="D50D38", ruby50="FFEEF2", rubyLight="FF5C7A",
    ink="0F1720", slate="556270", slate400="8A97A6", line="E3E8EC", lineStrong="CBD3DA",
    paper="F5F7F8", mist="EDF1F4", white="FFFFFF",
    night="0A0F1C", night900="111827", night800="1A2333", night700="243044", fog="93A3B5", snow="EAF0F5",
    green="15803D",
)
STEPS = ["Kết nối", "Khái niệm", "Thực hành", "Kết luận"]


def px(v):
    return Emu(int(round(v * 6350)))  # 1920 px = 12192000 EMU


def rgb(h):
    return RGBColor.from_string(h)


prs = Presentation()
prs.slide_width, prs.slide_height = px(1920), px(1080)
BLANK = prs.slide_layouts[6]


def text(slide, x, y, w, h, runs, size=36, color="ink", bold=False, font=FONT, align="l", anchor="t",
         spacing=1.15, name=None):
    """runs: str hoặc list[(text, {opts})]. size theo px của khung 1920 (pt = px/2)."""
    tb = slide.shapes.add_textbox(px(x), px(y), px(w), px(h))
    if name:
        tb.name = name
    tf = tb.text_frame
    tf.word_wrap = True
    tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
    tf.vertical_anchor = {"t": MSO_ANCHOR.TOP, "m": MSO_ANCHOR.MIDDLE, "b": MSO_ANCHOR.BOTTOM}[anchor]
    if isinstance(runs, str):
        runs = [(runs, {})]
    # tách theo \n thành nhiều đoạn
    paras = [[]]
    for t, o in runs:
        parts = t.split("\n")
        for i, part in enumerate(parts):
            if i > 0:
                paras.append([])
            if part:
                paras[-1].append((part, o))
    for i, pr in enumerate(paras):
        p = tf.paragraphs[0] if i == 0 else tf.add_paragraph()
        p.alignment = {"l": PP_ALIGN.LEFT, "c": PP_ALIGN.CENTER, "r": PP_ALIGN.RIGHT}[align]
        p.line_spacing = spacing
        for t, o in pr:
            r = p.add_run()
            r.text = t
            f = r.font
            f.name = o.get("font", font)
            f.size = Pt(o.get("size", size) / 2)
            f.bold = o.get("bold", bold)
            f.italic = o.get("italic", False)
            f.color.rgb = rgb(C.get(o.get("color", color), o.get("color", color)))
    return tb


def box(slide, x, y, w, h, fill=None, radius=0, line=None, line_w=2, dash=False, rot=0, name=None, shape=None):
    shp = slide.shapes.add_shape(shape or (MSO_SHAPE.ROUNDED_RECTANGLE if radius else MSO_SHAPE.RECTANGLE),
                                 px(x), px(y), px(w), px(h))
    if name:
        shp.name = name
    if radius and shape is None:
        shp.adjustments[0] = min(0.5, radius / min(w, h))
    if fill:
        shp.fill.solid()
        shp.fill.fore_color.rgb = rgb(C.get(fill, fill))
    else:
        shp.fill.background()
    if line:
        shp.line.color.rgb = rgb(C.get(line, line))
        shp.line.width = px(line_w)
        if dash:
            shp.line.dash_style = MSO_LINE.DASH
    else:
        shp.line.fill.background()
    shp.shadow.inherit = False
    shp.rotation = rot
    shp.text_frame.text = ""
    return shp


def circle(slide, x, y, d, fill=None, line=None, line_w=2, name=None):
    return box(slide, x, y, d, d, fill=fill, line=line, line_w=line_w, shape=MSO_SHAPE.OVAL, name=name)


def pic(slide, file, x, y, w=None, h=None, rot=0, name=None):
    p = slide.shapes.add_picture(asset(file), px(x), px(y),
                                 px(w) if w else None, px(h) if h else None)
    p.rotation = rot
    if name:
        p.name = name
    return p


def placeholder(slide, x, y, w, h, label, dark=False, name="Ảnh — thay bằng ảnh của bạn"):
    box(slide, x, y, w, h, fill="night800" if dark else "mist", radius=20,
        line="night700" if dark else "lineStrong", line_w=3, dash=True, name=name)
    text(slide, x + 24, y + h / 2 - 50, w - 48, 100,
         [("Thay ảnh\n", {"bold": True, "size": 32, "color": "fog" if dark else "slate"}),
          (label, {"size": 26, "color": "fog" if dark else "slate400"})], align="c", anchor="m")


def chip(slide, x, y, label, fill="teal50", color="teal800", size=26, h=52, pad=24, name=None):
    w = pad * 2 + len(label) * size * 0.58
    box(slide, x, y, w, h, fill=fill, radius=h / 2, name=name)
    text(slide, x, y, w, h, label, size=size, color=color, bold=True, align="c", anchor="m")
    return w


def chrome(slide, code, section, step, dark=False, on_teal=False):
    """Đầu trang chung: mã bài + tên đoạn (trái), thanh 4C (phải)."""
    w = chip(slide, 96, 56, f"BÀI {code}", fill="night800" if dark else ("tealInk" if on_teal else "teal50"),
             color="teal300" if dark else ("white" if on_teal else "teal800"), name="Mã bài")
    text(slide, 96 + w + 20, 56, 760, 52, section, size=26, color="fog" if dark else ("tealInk" if on_teal else "slate"), anchor="m",
         name="Tên đoạn")
    xr = 1824
    widths = [len(s) * 26 * 0.56 + 44 for s in STEPS]
    x = xr - sum(widths)
    for i, s in enumerate(STEPS):
        on = i == step
        col = ("teal300" if dark else "teal800") if on else ("night700" if dark else "lineStrong")
        tcol = ("snow" if dark else "ink") if on else ("fog" if dark else "slate400")
        if on_teal:
            col, tcol = "tealInk", "tealInk"
        if on_teal and not on:
            circle(slide, x, 56 + 19, 14, line="tealInk", line_w=2)
        else:
            circle(slide, x, 56 + 19, 14, fill=col)
        text(slide, x + 22, 56, widths[i] - 22, 52, s, size=26, color=tcol, bold=on, anchor="m")
        x += widths[i]


def title(slide, t, x=96, y=148, w=1728, h=200, size=72, color="ink"):
    return text(slide, x, y, w, h, t, size=size, bold=True, color=color, spacing=1.05, name="Tiêu đề")


def notes(slide, t):
    slide.notes_slide.notes_text_frame.text = t


# ============================================================ 0. HƯỚNG DẪN
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="paper")
text(s, 96, 72, 1100, 60, "DÀNH CHO NHÓM — XOÁ TRANG NÀY TRƯỚC KHI DÙNG", size=26, bold=True, color="ruby")
text(s, 96, 128, 1100, 200, "Template slide bài giảng\nkhoá Canva · CLB EdTech Bách Khoa", size=64, bold=True, spacing=1.05)
rules = [
    ("Khung 1920×1080, font Be Vietnam Pro.", "Không đổi font: đây là font có đủ dấu tiếng Việt và có sẵn trong Canva."),
    ("Chừa trống 180px ở đáy (vùng đỏ bên phải).", "Phụ đề và thanh điều khiển của trình phát video nằm ở đó."),
    ("Chữ thân bài tối thiểu 34px (17pt).", "Học viên xem trên điện thoại; nhỏ hơn sẽ không đọc được."),
    ("Mỗi slide một ý, tối đa khoảng 25 chữ.", "Phần còn lại để giọng đọc nói, không ghi hết lên slide."),
    ("Chỉ dùng 4 màu của khoá.", "Teal #00C4CC · Trắng · Violet #5A32FA · Ruby #D50D38 (rất ít). Nút teal luôn chữ tối."),
    ("Đổi mã bài và thanh 4C ở đầu mỗi slide.", "Chấm đậm trên thanh 4C là phần đang nói: Kết nối, Khái niệm, Thực hành, Kết luận."),
]
y = 380
for i, (a, b) in enumerate(rules):
    circle(s, 96, y + 4, 44, fill="teal")
    text(s, 96, y + 4, 44, 44, str(i + 1), size=24, bold=True, color="tealInk", align="c", anchor="m")
    text(s, 164, y, 880, 100, [(a + "\n", {"bold": True, "size": 32}), (b, {"size": 26, "color": "slate"})], spacing=1.1)
    y += 104
# sơ đồ vùng an toàn
sx, sy, sw, sh = 1160, 380, 640, 360
box(s, sx, sy, sw, sh, fill="white", line="lineStrong", line_w=2)
box(s, sx, sy + sh * (900 / 1080), sw, sh * (180 / 1080), fill="ruby50", line="ruby", line_w=2, dash=True)
text(s, sx, sy + sh * (900 / 1080), sw, sh * (180 / 1080), "Vùng phụ đề — để trống", size=22, bold=True,
     color="ruby", align="c", anchor="m")
box(s, sx + sw * 96 / 1920, sy + sh * 140 / 1080, sw * 1728 / 1920, sh * 740 / 1080, line="teal", line_w=2, dash=True)
text(s, sx, sy + sh * 0.42, sw, 40, "Vùng nội dung 1728 × 740", size=22, bold=True, color="teal800", align="c")
text(s, sx, sy + sh + 16, sw, 80, "Lề trái/phải 96px. Nội dung nằm trong khung teal.", size=24, color="slate", align="c")
pic(s, "frog-book.png", 1610, 800, w=210, rot=6, name="Linh vật")
notes(s, "Trang hướng dẫn nội bộ. Xoá trước khi xuất video. Mỗi trang sau là một KIỂU slide; nhân bản kiểu cần dùng rồi thay chữ và ảnh.")

# ============================================================ 1. BÌA
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="teal")
pic(s, "edtech-mark.png", 96, 72, w=60, name="Logo")
text(s, 172, 72, 600, 60, "CLB EdTech Bách Khoa", size=28, bold=True, color="tealInk", anchor="m")
w = chip(s, 96, 214, "BÀI 1.2 · MODULE 1", fill="tealInk", color="white", size=28, h=60, name="Mã bài")
text(s, 96, 300, 1050, 420, "Poster sự kiện: biến một tấm ảnh thành điểm nhấn", size=104, bold=True,
     color="tealInk", spacing=1.0, name="Tên bài")
text(s, 96, 760, 1000, 60, "Poster và bài đăng  ·  12 phút  ·  có file mẫu", size=36, color="tealInk", name="Thông tin bài")
# poster mẫu nghiêng
box(s, 1240, 170, 470, 590, fill="white", radius=18, rot=-5, name="Poster mẫu")
box(s, 1268, 200, 414, 330, fill="teal100", radius=10, rot=-5)
text(s, 1300, 300, 360, 120, "Thay ảnh\nsản phẩm mẫu", size=28, bold=True, color="teal800", align="c", anchor="m")
box(s, 1290, 560, 300, 26, fill="ink", radius=8, rot=-5)
box(s, 1296, 606, 360, 16, fill="lineStrong", radius=8, rot=-5)
box(s, 1300, 640, 260, 16, fill="lineStrong", radius=8, rot=-5)
pic(s, "frog-hero.png", 1480, 520, w=340, rot=5, name="Linh vật")
notes(s, "Bìa bài. Đổi: mã bài, tên bài, dòng thông tin, ảnh sản phẩm mẫu trong poster nghiêng. Giữ nền teal + chữ màu #06222A (tương phản 8.9:1).")

# ============================================================ 2. KẾT NỐI — tình huống + mục tiêu
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="white")
chrome(s, "1.2", "Mở đầu", 0)
title(s, "Tối nay CLB cần poster, bạn chỉ có một tấm ảnh", w=1000, h=200)
box(s, 96, 400, 980, 210, fill="teal50", radius=24, name="Tình huống")
text(s, 136, 430, 900, 160, "“Ảnh chụp bằng điện thoại, nền lộn xộn, chữ đặt lên là chìm mất…”",
     size=40, font=HAND, color="teal800", spacing=1.2, anchor="m")
text(s, 96, 660, 980, 50, "SAU BÀI NÀY, BẠN LÀM ĐƯỢC", size=26, bold=True, color="teal800")
text(s, 96, 712, 980, 160, "Dọn và biến đổi ảnh, rồi đặt chữ đọc được trên ảnh.", size=44, bold=True, spacing=1.1, name="Mục tiêu")
placeholder(s, 1204, 150, 600, 740, "Sản phẩm mẫu của bài · 1080 × 1350")
notes(s, "Kết nối (0:30). Tình huống neo + sản phẩm cuối + mục tiêu một câu. Ảnh bên phải là sản phẩm mẫu hoàn chỉnh của bài.")

# ============================================================ 3. TRƯỚC / SAU
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="white")
chrome(s, "1.2", "Mở đầu", 0)
title(s, "Cùng một tấm ảnh, hai kết quả", h=100)
for i, (tag, fill, col, cap) in enumerate([
    ("TRƯỚC", "ruby", "white", "Chữ chìm vào nền, ảnh lộn xộn, mắt không biết nhìn đâu"),
    ("SAU", "teal", "tealInk", "Nền được dọn, chữ có vùng yên tĩnh, đọc được trong 3 giây"),
]):
    x = 96 + i * 888
    placeholder(s, x, 290, 840, 470, "Ảnh " + tag.lower() + " · tỉ lệ 16:9")
    chip(s, x + 24, 314, tag, fill=fill, color=col, size=26)
    text(s, x, 784, 840, 100, cap, size=34, color="ink", spacing=1.15, name="Chú thích " + tag.lower())
notes(s, "Bắt buộc cho mỗi nguyên lý/công cụ (checklist review). Hai ảnh cùng khung, cùng góc nhìn để dễ so sánh.")

# ============================================================ 4. CHUYỂN ĐOẠN (mục lục theo công cụ)
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="night")
chrome(s, "1.2", "Thực hành", 2, dark=True)
text(s, 96, 190, 500, 60, "ĐOẠN 2 / 5", size=30, bold=True, color="teal300")
text(s, 96, 250, 900, 150, "Xoá nền", size=128, bold=True, color="snow", spacing=1.0, name="Tên công cụ")
text(s, 96, 410, 900, 60, "Background Remover", size=40, color="fog", name="Tên tiếng Anh")
chip(s, 96, 500, "Cần Canva Pro", fill="violet", color="white", size=26)
text(s, 96, 590, 900, 140, "Chưa có Pro? Dùng app Remove.bg trong mục Ứng dụng, rồi tải ảnh đã tách nền lên lại.",
     size=34, color="snow", spacing=1.2, name="Phương án không có Pro")
toc = ["Mở file mẫu và đặt ảnh", "Xoá nền", "Sửa ảnh: Điều chỉnh, Bộ lọc", "Đặt chữ lên ảnh", "Xuất bản xem thử"]
text(s, 1180, 190, 640, 50, "MỤC LỤC BÀI", size=26, bold=True, color="fog")
for i, t in enumerate(toc):
    on = i == 1
    yy = 250 + i * 104
    box(s, 1180, yy, 644, 88, fill="night800" if on else None, radius=14, line=None if on else "night700", line_w=2)
    text(s, 1212, yy, 80, 88, f"{i + 1:02d}", size=30, bold=True, color="teal300" if on else "fog", anchor="m")
    text(s, 1292, yy, 520, 88, t, size=30, bold=on, color="snow" if on else "fog", anchor="m")
notes(s, "Đầu mỗi đoạn công cụ (bài nhiều công cụ). Ghi luôn mốc thời gian vào mô tả video để học viên nhảy tới. Nêu tính năng Pro và cách thay thế.")

# ============================================================ 5. NGUYÊN TẮC (Khái niệm)
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="paper")
chrome(s, "1.2", "Chữ trên ảnh", 1)
title(s, "Ba cách giúp chữ đọc được trên ảnh", h=100)
cards = [("Tạo vùng yên tĩnh", "Đặt chữ vào chỗ ảnh ít chi tiết, hoặc làm mờ phần nền phía sau chữ."),
         ("Tăng tương phản", "Chữ sáng trên nền tối hoặc ngược lại; thêm lớp phủ màu nếu cần."),
         ("Đổ bóng nhẹ", "Bóng mờ, lệch ít giúp chữ tách khỏi ảnh mà không làm bẩn.")]
for i, (h, b) in enumerate(cards):
    x = 96 + i * 592
    box(s, x, 290, 552, 560, fill="white", radius=24, line="line", line_w=2, name=f"Thẻ {i + 1}")
    circle(s, x + 40, 330, 88, fill="teal")
    text(s, x + 40, 330, 88, 88, str(i + 1), size=44, bold=True, color="tealInk", align="c", anchor="m")
    text(s, x + 40, 456, 472, 120, h, size=44, bold=True, spacing=1.05)
    text(s, x + 40, 540, 472, 280, b, size=34, color="slate", spacing=1.25)
notes(s, "Khái niệm (1:30). 1–3 nguyên tắc, mỗi thẻ một tiêu đề ngắn + một câu. Nếu chỉ có 2 nguyên tắc, xoá thẻ thứ 3 và giãn 2 thẻ còn lại.")

# ============================================================ 6. NÊN / KHÔNG NÊN
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="white")
chrome(s, "1.2", "Chữ trên ảnh", 1)
title(s, "Chữ đặt lên ảnh: nên và không nên", h=100)
for i, (mark, fill, col, cap) in enumerate([
    ("✗", "ruby", "white", "Chữ trắng đặt thẳng lên vùng trời sáng"),
    ("✓", "green", "white", "Chữ trắng trên lớp phủ tối 40% ở vùng ít chi tiết"),
]):
    x = 96 + i * 888
    placeholder(s, x, 290, 840, 470, "Ví dụ " + ("sai" if i == 0 else "đúng"))
    circle(s, x + 24, 314, 72, fill=fill)
    text(s, x + 24, 314, 72, 72, mark, size=40, bold=True, color=col, align="c", anchor="m")
    text(s, x, 784, 840, 100, cap, size=34, spacing=1.15, name="Chú thích")
notes(s, "So sánh đúng/sai cho từng nguyên tắc. Dấu ✗ dùng ruby, dấu ✓ dùng xanh lá; chú thích nói rõ vì sao.")

# ============================================================ 7. CÁC BƯỚC (Thực hành)
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="white")
chrome(s, "1.2", "Đoạn 2 · Xoá nền", 2)
title(s, "Xoá nền trong 4 bước", w=700, h=100)
steps = ["Chọn ảnh trên trang", "Bấm Chỉnh sửa (Edit) trên thanh công cụ", "Chọn Xoá nền (BG Remover)",
         "Soi mép tóc; lẹm thì dùng Khôi phục"]
for i, t in enumerate(steps):
    yy = 290 + i * 140
    circle(s, 96, yy, 72, fill="teal" if i == 2 else "teal50")
    text(s, 96, yy, 72, 72, str(i + 1), size=34, bold=True, color="tealInk" if i == 2 else "teal800", align="c", anchor="m")
    text(s, 196, yy - 4, 560, 120, t, size=36, bold=(i == 2), spacing=1.1, anchor="t")
placeholder(s, 824, 180, 1000, 700, "Ảnh chụp màn hình Canva · 16:9")
circle(s, 1330, 380, 150, line="violet", line_w=8, name="Vòng đánh dấu nút đang bấm")
text(s, 1490, 330, 320, 60, "bấm vào đây", size=30, bold=True, color="violet")
notes(s, "Thực hành. Bước đang làm được tô teal đậm. Vòng tím đánh dấu đúng nút đang bấm (nguyên tắc Tín hiệu). Kéo vòng tới vị trí nút trên ảnh chụp.")

# ============================================================ 8. ẢNH CHỤP TOÀN KHUNG
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="paper")
chrome(s, "1.2", "Đoạn 3 · Sửa ảnh", 2)
placeholder(s, 96, 136, 1728, 744, "Ảnh chụp màn hình toàn khung · 1728 × 744")
chip(s, 128, 168, "Thanh Điều chỉnh (Adjust)", fill="white", color="ink", size=28, h=56)
circle(s, 1500, 460, 130, line="violet", line_w=8, name="Vòng đánh dấu")
box(s, 1180, 640, 470, 120, fill="white", radius=16, line="violet", line_w=3, name="Chú thích")
text(s, 1204, 650, 430, 100, "Kéo Độ sáng xuống −15 để chữ trắng nổi hơn", size=30, bold=True, color="ink", anchor="m", spacing=1.1)
notes(s, "Dùng khi cần ảnh chụp to (thao tác chi tiết). Tối đa 1 chú thích + 1 vòng đánh dấu mỗi slide; phần còn lại để giọng đọc nói.")

# ============================================================ 9. PHÍM TẮT
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="white")
chrome(s, "1.2", "Đoạn 1 · Đặt ảnh", 2)
title(s, "Phím tắt dùng trong bài", h=100)
keys = [(["Ctrl", "G"], "Nhóm đối tượng"), (["Ctrl", "Shift", "G"], "Bỏ nhóm"),
        (["Ctrl", "D"], "Nhân bản"), (["Ctrl", "Z"], "Hoàn tác")]
for i, (ks, lab) in enumerate(keys):
    x = 96 + (i % 2) * 888
    yy = 290 + (i // 2) * 270
    box(s, x, yy, 840, 230, fill="paper", radius=24, name="Thẻ phím tắt")
    kx = x + 40
    for j, k in enumerate(ks):
        kw = 60 + len(k) * 22
        box(s, kx, yy + 46 + 6, kw, 84, fill="lineStrong", radius=14)
        box(s, kx, yy + 46, kw, 84, fill="white", radius=14, line="lineStrong", line_w=2)
        text(s, kx, yy + 46, kw, 84, k, size=32, bold=True, align="c", anchor="m")
        kx += kw
        if j < len(ks) - 1:
            text(s, kx, yy + 46, 50, 84, "+", size=36, color="slate400", align="c", anchor="m")
            kx += 50
    text(s, x + 40, yy + 150, 760, 60, lab, size=36, bold=True, color="teal800")
text(s, 96, 840, 1728, 50, "Trên máy Mac, thay Ctrl bằng ⌘ Cmd.", size=30, color="slate")
notes(s, "Chỉ ghi phím tắt thật sự dùng trong bài. Khi edit video, hiện nhãn phím tắt cùng kiểu này ở góc trên phải lúc bấm.")

# ============================================================ 10. KIỂM TRA NHANH
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="teal50")
chrome(s, "1.2", "Kiểm tra nhanh", 3)
title(s, "Chữ khó đọc trên ảnh nhiều chi tiết. Hai cách nào giúp tiêu đề nổi lên?", w=1280, h=200, size=60)
opts = ["A. Phóng to chữ hết cỡ", "B. Thêm lớp phủ màu phía sau chữ", "C. Đặt chữ vào vùng ảnh ít chi tiết",
        "D. Đổi sang một font viết tay"]
for i, o in enumerate(opts):
    x = 96 + (i % 2) * 664
    yy = 420 + (i // 2) * 170
    box(s, x, yy, 624, 140, fill="white", radius=20, line="teal300", line_w=3, name=f"Đáp án {o[0]}")
    text(s, x + 32, yy, 560, 140, o, size=36, bold=True, anchor="m", spacing=1.1)
text(s, 96, 780, 900, 70, "Tạm dừng video và chọn trước khi xem đáp án nhé!", size=32, bold=True, color="teal800")
pic(s, "frog-magnifier.png", 1460, 330, w=380, rot=6, name="Linh vật")
notes(s, "1 câu hỏi/bài, lấy từ cột câu hỏi nhanh trong tab BÀI HỌC NHỎ. Slide sau: tô viền xanh lá đáp án đúng (B và C) + giải thích 1 câu.")

# ============================================================ 11. LỖI THƯỜNG GẶP
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="white")
chrome(s, "1.2", "Tổng kết", 3)
title(s, "Ba lỗi hay gặp và cách sửa", h=100)
rows = [("Xoá nền làm lẹm mất tóc", "Dùng Khôi phục, tô lại phần bị mất"),
        ("Chữ trắng trên nền trời sáng", "Thêm lớp phủ tối 30–40% phía sau chữ"),
        ("Ảnh vỡ khi phóng to", "Dùng ảnh gốc, không chụp lại màn hình")]
for i, (bad, fix) in enumerate(rows):
    yy = 290 + i * 190
    box(s, 96, yy, 620, 160, fill="ruby50", radius=20)
    text(s, 136, yy, 560, 160, [("✗  ", {"color": "ruby", "bold": True}), (bad, {})], size=36, bold=True, anchor="m", spacing=1.1)
    text(s, 736, yy, 60, 160, "→", size=48, color="slate400", align="c", anchor="m")
    box(s, 816, yy, 620, 160, fill="teal50", radius=20)
    text(s, 856, yy, 560, 160, [("✓  ", {"color": "green", "bold": True}), (fix, {})], size=36, bold=True, anchor="m", spacing=1.1)
pic(s, "frog-megaphone.png", 1490, 420, w=340, rot=-4, name="Linh vật")
notes(s, "Kết luận: lỗi thường gặp + cách sửa. Tối đa 3 dòng.")

# ============================================================ 12. KẾT LUẬN
s = prs.slides.add_slide(BLANK)
box(s, 0, 0, 1920, 1080, fill="teal")
chrome(s, "1.2", "Tổng kết", 3, on_teal=True)
text(s, 96, 170, 600, 50, "NHỚ MỘT CÂU", size=28, bold=True, color="tealInk")
text(s, 96, 226, 1200, 260, "Chữ trên ảnh chỉ đẹp khi đọc được trong 3 giây.", size=84, bold=True, color="tealInk",
     spacing=1.02, name="Câu tóm tắt")
box(s, 96, 540, 1060, 200, fill="white", radius=24, name="Làm ngay")
text(s, 136, 560, 980, 50, "LÀM NGAY", size=26, bold=True, color="teal800")
text(s, 136, 610, 980, 120, "Mở file mẫu 1.2, thay ảnh bằng ảnh CLB của bạn, xuất PNG và tự chấm theo bảng tiêu chí.",
     size=34, spacing=1.2)
text(s, 96, 780, 1100, 90, [("Bài tiếp theo  ", {"size": 28, "bold": True}),
                            ("1.3 · Chữ làm điểm nhấn: tiêu đề poster nổi bật", {"size": 34})], color="tealInk", anchor="m")
pic(s, "frog-cheer.png", 1300, 390, w=520, rot=4, name="Linh vật")
notes(s, "Kết luận (1:00). Một câu tóm tắt, một việc làm ngay, bài tiếp theo. Nền teal giống bìa để khép bài.")

prs.save(OUT)
print("saved", OUT, len(prs.slides), "slides")
