"""Tạo file ghi chú triển khai (Word) cho khoá Canva trên Moodle.

Chạy:  python 09_CongNghe/tools/make_note_docx.py
Kết quả: GHI_CHU_TRIEN_KHAI_KHOA_CANVA.docx ở thư mục gốc dự án.
Nội dung nằm ngay trong file này (CONTENT) để sửa và tạo lại dễ dàng.
"""
import re
from pathlib import Path

from docx import Document
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor

ROOT = Path(__file__).resolve().parents[2]
OUT = ROOT / "GHI_CHU_TRIEN_KHAI_KHOA_CANVA.docx"
FONT = "Be Vietnam Pro"
INK = RGBColor(0x0A, 0x0F, 0x1C)
TEAL = RGBColor(0x00, 0x71, 0x78)
MUTED = RGBColor(0x5B, 0x66, 0x76)
RUBY = RGBColor(0xD5, 0x0D, 0x38)

doc = Document()
sec = doc.sections[0]
sec.page_width, sec.page_height = Cm(21), Cm(29.7)
sec.left_margin = sec.right_margin = Cm(2)
sec.top_margin = sec.bottom_margin = Cm(2)


def set_font(style_or_run, size=None, bold=None, color=None):
    f = style_or_run.font
    f.name = FONT
    rpr = style_or_run.element.get_or_add_rPr() if hasattr(style_or_run, "element") else None
    if rpr is not None:
        fonts = rpr.find(qn("w:rFonts"))
        if fonts is None:
            fonts = OxmlElement("w:rFonts")
            rpr.append(fonts)
        for k in ("w:ascii", "w:hAnsi", "w:cs", "w:eastAsia"):
            fonts.set(qn(k), FONT)
    if size:
        f.size = Pt(size)
    if bold is not None:
        f.bold = bold
    if color is not None:
        f.color.rgb = color


styles = doc.styles
set_font(styles["Normal"], 10.5, color=INK)
styles["Normal"].paragraph_format.space_after = Pt(5)
styles["Normal"].paragraph_format.line_spacing = 1.2
for name, size, color, before, after in (("Title", 22, INK, 0, 4), ("Heading 1", 16, TEAL, 16, 6),
                                         ("Heading 2", 13, INK, 12, 4), ("Heading 3", 11, TEAL, 8, 2)):
    st = styles[name]
    set_font(st, size, True, color)
    st.paragraph_format.space_before = Pt(before)
    st.paragraph_format.space_after = Pt(after)
    st.paragraph_format.keep_with_next = True
for name in ("List Bullet", "List Number", "List Bullet 2"):
    set_font(styles[name], 10.5, color=INK)
    styles[name].paragraph_format.space_after = Pt(2)


def runs(par, text, size=None, color=None):
    """**đậm** và `mã` trong một đoạn."""
    for part in re.split(r"(\*\*[^*]+\*\*|`[^`]+`)", text):
        if not part:
            continue
        if part.startswith("**"):
            r = par.add_run(part[2:-2])
            r.bold = True
        elif part.startswith("`"):
            r = par.add_run(part[1:-1])
            r.font.color.rgb = TEAL
        else:
            r = par.add_run(part)
        set_font(r, size, color=color if not part.startswith("`") else None)
        if part.startswith("**"):
            r.bold = True
    return par


def P(text, size=None, color=None, align=None):
    par = runs(doc.add_paragraph(), text, size, color)
    if align:
        par.alignment = align
    return par


def H(level, text):
    return doc.add_heading(text, level)


def UL(items, level=1):
    for it in items:
        if isinstance(it, list):
            UL(it, 2)
            continue
        runs(doc.add_paragraph(style="List Bullet" if level == 1 else "List Bullet 2"), it)


def OL(items):
    """Danh sách đánh số, mỗi danh sách bắt đầu lại từ 1."""
    for i, it in enumerate(items, 1):
        par = doc.add_paragraph()
        par.paragraph_format.left_indent = Cm(0.75)
        par.paragraph_format.first_line_indent = Cm(-0.75)
        par.paragraph_format.space_after = Pt(3)
        num = par.add_run(f"{i}.\t")
        set_font(num, None, True, TEAL)
        par.paragraph_format.tab_stops.add_tab_stop(Cm(0.75))
        runs(par, it)


def shade(cell, hexcolor):
    tcpr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:val"), "clear")
    shd.set(qn("w:color"), "auto")
    shd.set(qn("w:fill"), hexcolor)
    tcpr.append(shd)


def T(headers, rows, widths):
    table = doc.add_table(rows=1, cols=len(headers))
    table.style = "Table Grid"
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    for i, h in enumerate(headers):
        c = table.rows[0].cells[i]
        c.text = ""
        runs(c.paragraphs[0], f"**{h}**", 9.5)
        shade(c, "E6FAFB")
    for row in rows:
        cells = table.add_row().cells
        for i, val in enumerate(row):
            cells[i].text = ""
            lines = val.split("\n")
            runs(cells[i].paragraphs[0], lines[0], 9.5)
            for extra in lines[1:]:
                runs(cells[i].add_paragraph(), extra, 9.5)
    for row in table.rows:
        for i, w in enumerate(widths):
            row.cells[i].width = Cm(w)
    doc.add_paragraph()
    return table


def BOX(text, fill="FFF4E5"):
    table = doc.add_table(rows=1, cols=1)
    table.style = "Table Grid"
    c = table.rows[0].cells[0]
    c.width = Cm(17)
    c.text = ""
    lines = text.split("\n")
    runs(c.paragraphs[0], lines[0])
    for extra in lines[1:]:
        runs(c.add_paragraph(), extra)
    shade(c, fill)
    doc.add_paragraph()


URL = "https://desktop-9kv485n.tail02f60b.ts.net"

# =====================================================================================================================
title = doc.add_paragraph(style="Title")
runs(title, "Ghi chú triển khai khoá học Canva trên Moodle")
P("Bản demo hết Module 0 · CLB EdTech Bách Khoa · cập nhật 04/12/2026", 10, MUTED)
P("File này gom mọi thứ đã làm thêm, phần nào là DEMO, quyền của từng vai trò, các con số đã tính và những việc cần bạn "
  "quyết định. Mỗi lần cập nhật, chạy lại `python 09_CongNghe/tools/make_note_docx.py`.", 10, MUTED)

H(1, "1. Đọc nhanh")
T(["Mục", "Thông tin"], [
    ["Link công khai", f"{URL}\nTrang giới thiệu khoá: {URL}/local/edtech/landing/index.html\nChỉ chạy khi máy bạn bật, WampServer xanh và Tailscale đã kết nối."],
    ["Link thử nội bộ", "http://127.0.0.1:8081 (chỉ trên chính máy này, không đi qua Funnel)."],
    ["Khoá học", f"{URL}/course/view.php?id=5 · Mở đầu và Module 0 học được; Module 1–3 và thử thách hiện tên bài, khoá tới 01/06/2027."],
    ["Tài khoản thử", "`hv_demo` (học viên, đã học xong Module 0 để demo huy hiệu, chứng nhận). Mật khẩu nằm trong "
                      "`09_CongNghe/moodle/.env` (không đưa lên GitHub). Đặt lại như người mới: xem mục 9."],
    ["Mã nguồn", "Plugin `09_CongNghe/moodle/plugins/` · script dựng khoá `09_CongNghe/moodle/build/` · "
                 "chép vào Moodle bằng `python 09_CongNghe/moodle/deploy.py`."],
], [3.5, 13.5])

BOX("**3 việc bạn cần làm (mình không tự làm vì cần mật khẩu, khoá bí mật của bạn):**\n"
    "1. **Hộp thư gửi email** (Gmail riêng cho khoá + mật khẩu ứng dụng): không có bước này thì email xác nhận đăng ký, "
    "chứng nhận, nhắc học, thư top 5 đều không gửi đi được. Hướng dẫn ở mục 6.1.\n"
    "2. **Nút Đăng nhập bằng Google** (nếu muốn): tạo OAuth client trên Google Cloud, dán vào Moodle. Mục 6.2.\n"
    "3. **Bảo mật vì site đang công khai:** đổi mật khẩu hoặc khoá 5 tài khoản thử cũ (mật khẩu nằm trong báo cáo cũ), "
    "đặt mật khẩu cho root MySQL, mật khẩu admin thật mạnh. Mục 7.", "FFF4E5")

H(1, "2. Đã làm thêm những gì")
P("Đối chiếu từng yêu cầu trong file “yêu cầu cần có”. Trạng thái: **Xong** (dùng được ngay), **Demo** (chạy thật nhưng nội dung "
  "giữ chỗ, cần thay), **Chờ bạn** (cần thông tin/khoá của bạn), **Sau** (để giai đoạn 2).")

H(2, "2.1 Đăng ký, đăng nhập (làm lại 05/12/2026)")
T(["Yêu cầu", "Đã làm", "Trạng thái"], [
    ["Trang chủ cho người chưa đăng nhập", "Trang giới thiệu khoá (landing) giờ chạy trong Moodle tại /local/edtech/index.php và là trang đăng nhập "
     "thay thế: vào link công khai hay mở bài học khi chưa đăng nhập đều về đây. Học viên đã đăng nhập vào thẳng khoá.", "Xong"],
    ["Đăng nhập và đăng ký chung một chỗ", "Nút “Đăng nhập” và “Đăng ký học” trên landing mở cùng một popup giữa màn hình có 2 tab. "
     "Máy tính: 2 cột (ếch Tếch + lợi ích | form); máy tính bảng: 1 cột; điện thoại: tấm trượt từ dưới lên; có chế độ tối.", "Xong"],
    ["Đăng ký 4 ô", "Vai trò (Học viên/Giáo viên) · Họ và tên · Gmail · Mật khẩu. Kiểm tra ngay khi gõ (Gmail hợp lệ, thanh độ mạnh mật khẩu). "
     "Họ tên tự tách thành họ và tên.", "Xong"],
    ["Học viên vào học ngay", "Bấm “Tạo tài khoản và vào học” là có tài khoản, tự đăng nhập, ghi danh vào khoá. Không cần email xác nhận.", "Xong"],
    ["Giáo viên chờ duyệt", "Đăng ký xong thấy trang “Đang chờ duyệt”, không vào được khoá; admin nhận thông báo, duyệt ở Duyệt giáo viên.", "Xong"],
    ["Đăng nhập bằng Gmail", "Đăng nhập bằng Gmail + mật khẩu; tài khoản cũ vẫn dùng tên đăng nhập cũ được. Sai mật khẩu báo lỗi ngay trong khung.", "Xong"],
    ["Giữ tôi đăng nhập", "Cookie 30 ngày, CSDL chỉ lưu mã băm, mã đổi sau mỗi lần dùng, đăng xuất là xoá.", "Xong"],
    ["Chống tài khoản rác", "Ô bẫy ẩn cho bot, phải điền ít nhất 3 giây, giới hạn 3 lượt/giờ mỗi phiên và 20 lượt/giờ mỗi địa chỉ, chỉ nhận Gmail.", "Xong"],
    ["Đăng nhập bằng Google", "Nút tự hiện khi bạn tạo OAuth (mục 6.2). Bấm một lần là xong: tài khoản mới nhận vai trò đã chọn ở tab Đăng ký "
     "(mặc định học viên), thông tin cá nhân bổ sung sau.", "Chờ bạn (OAuth)"],
    ["Admin vào trang đăng nhập gốc", "/login/index.php?loginredirect=0 (phòng khi trang giới thiệu lỗi).", "Xong"],
], [4, 10, 3])

H(2, "2.2 Giao diện chính")
T(["Yêu cầu", "Đã làm", "Trạng thái"], [
    ["Cột trái mục lục", "Mục lục khoá (Mở đầu, Module 0–3, thử thách), có ổ khoá cho phần chưa mở, ẩn/hiện bằng nút ở mép trái.", "Xong"],
    ["Ở giữa: ếch Tếch + Tiếp tục học", "Khi chưa chọn bài, trang khoá chỉ hiện ếch Tếch: lời nói gõ từng chữ, đổi dáng theo nội dung, "
     "bấm vào ếch để nghe câu tiếp; nút Tiếp tục học tới đúng hoạt động chưa xong; 4 ô tiến độ (%, chuỗi, sao, câu cần ôn); "
     "bản đồ các phần.", "Xong"],
    ["Ếch nhắc nhở", "Người mới: ếch chỉ vào “Mở đầu khoá học” (mục lục nhấp nháy). Học tiếp: bài tiếp theo, phút học hôm nay, "
     "câu ôn đến hạn, bài kiểm tra đang chờ, chúc mừng khi vào top 3, nhắc chọn lộ trình.", "Xong"],
    ["Chỉ hiện nội dung mục đã chọn, học xong mới qua", "Mỗi hoạt động mở khi xong hoạt động trước (Mở đầu và Module 0). "
     "Bấm một mục trong mục lục chỉ hiện nội dung mục đó.", "Xong"],
    ["Góc trên phải", "Ảnh đại diện (menu có “Trang cá nhân & thành tích”), bánh răng ⚙️ cài đặt, nút sáng/tối.", "Xong"],
    ["Cài đặt", "Bật/tắt và chỉnh âm lượng: nhạc nền, âm thanh hiệu ứng, tiếng ếch Tếch. Thêm: cỡ chữ A/A+/A++, "
     "giảm chuyển động, bật/tắt email nhắc học 19:30. Lưu theo tài khoản.", "Xong (âm thanh: Demo)"],
    ["Trang cá nhân", "Chuỗi, kỷ lục, sao, thẻ bảo vệ, huy hiệu (đã nhận/chưa nhận), tiến độ khoá, tổng phút học, hạng, "
     "cấp độ XP, lịch học 12 tuần, chứng nhận (tải PDF).", "Xong"],
    ["Cột phải", "Ô Ôn tập nhanh (kiểu Anki) → chuỗi ngày học, sao, thẻ bảo vệ, nút đổi thẻ → huy hiệu → bảng xếp hạng lộ trình. "
     "Ẩn/hiện bằng nút ở mép phải.", "Xong"],
    ["Header, footer", "Thanh trên có logo, menu (Khoá học Canva, Bảng xếp hạng, Giới thiệu khoá). Chân trang 3 cột: giới thiệu, "
     "liên kết khoá học, hỗ trợ. Email và fanpage trong chân trang là chỗ trống ghi DEMO.", "Xong (liên hệ: Demo)"],
    ["Điện thoại, máy tính bảng", "Đã thử ở 375px, 800px, 1366px, sáng và tối: ếch xếp dọc khi hẹp, nút góp ý thu gọn, "
     "khung lời thoại thành thanh dưới trên màn hình nhỏ.", "Xong"],
], [4, 10, 3])

H(2, "2.3 Mở đầu khoá học (học tuần tự)")
OL(["**Chào mừng** (nhãn có ếch, 6 bước làm quen).",
    "**① Chào bạn! Bạn là ai?** Khảo sát: tên muốn được gọi, tuổi, bạn là ai, cần làm sản phẩm gì, mức dùng Canva, điều lo nhất, có Canva Pro không.",
    "**② Hướng dẫn sử dụng khoá học và các tính năng**: bố cục, video, kiểm tra và sao, ôn tập Anki, chuỗi, thẻ bảo vệ, "
    "bảng xếp hạng, huy hiệu, sáng/tối, âm thanh, trang cá nhân, góp ý. (Ảnh minh hoạ: DEMO, bổ sung sau.)",
    "**③ Hướng dẫn học tập và lộ trình**: bản đồ khoá, 5 bước mỗi bài, quy tắc mở khoá, bảng 4 lộ trình (mục 4.1).",
    "**④ Chọn lộ trình học của bạn**: 1 tháng / 3 tháng / 6 tháng / không giới hạn; chọn xong cột phải đổi theo, học viên được xếp vào nhóm lộ trình.",
    "**⑤ Video mở đầu khoá học**: video tương tác DEMO, 3 chương, 1 câu hỏi, lời thoại. Bạn của bạn gửi video thật thì thay (mục 5).",
    "**Diễn đàn Hỏi đáp** và **Phòng tranh**: mở suốt khoá, không cần làm theo thứ tự.",
    "**⑥ Bài tự kiểm tra đầu vào** (SCORM): xong (có điểm) thì Module 0 mở. Từ 70 điểm được đi thẳng Module 1 khi Module 1 mở."])

H(2, "2.4 Module 0 và chứng nhận")
UL(["Mỗi bài: **Video tương tác** (chương, câu hỏi H5P giữa video, lời thoại) → **Đọc tóm tắt** → **Kiểm tra nhanh** (đúng 2/3 là qua, "
    "làm lại không giới hạn) → **Phiếu hướng dẫn** (tự đánh dấu) → **Nộp sản phẩm**. Bài 0.2 có thêm **Phòng lab** SCORM.",
    "Bài 0.2 mở khi nộp xong sản phẩm bài 0.1.",
    "**🎮 Trò chơi ôn tập Module 0** (H5P, 6 câu chọn nhanh, có âm thanh, ghi điểm vào sổ điểm qua xAPI). Không bắt buộc.",
    "**🏅 Chứng nhận hoàn thành Module 0 (bản demo)**: mở ngay khi nộp xong sản phẩm bài 0.1 và 0.2; PDF có tên, ngày cấp, "
    "mã chứng nhận, mã QR kiểm tra (tên in bằng Be Vietnam Pro); tự gửi email (cần mục 6.1). Sau này đổi sang cấp khi xong cả khoá (mục 5).",
    "**Huy hiệu tự cấp**: sao bạc khi xong mỗi bài (0.1, 0.2), huy hiệu vàng khi xong Module 0. Đã thử: học viên thử nhận đủ 3."])

H(2, "2.5 Module 1, 2, 3 và thử thách")
P("Học viên thấy tên module và **tên từng bài** (đầu mục) kèm ổ khoá “mở từ 01/06/2027”, không vào được nội dung. Bên trong "
  "đã đặt sẵn điều kiện học tuần tự (bài sau mở khi nộp bài trước; bài 1.1 mở khi xong Module 0 hoặc tự kiểm tra từ 70 điểm) "
  "để khi nội dung xong chỉ cần bỏ khoá ngày.")

H(2, "2.6 Video")
T(["Yêu cầu", "Đã làm"], [
    ["Câu hỏi lồng trong video", "Câu hỏi H5P bật lên đúng giây, video dừng chờ trả lời, có nhận xét đúng/sai, cộng XP; đúng lần đầu +10 ⭐."],
    ["Khung lời thoại bên phải", "Chữ chạy theo lời nói, tô sáng câu đang nói, tự cuộn, bấm câu để tua, ô tìm kiếm, ẩn/hiện được. "
                                  "Sửa lời thoại: Khoá học › Thêm › Lời thoại video."],
    ["Toàn màn hình, âm lượng, tốc độ, tên bài, thanh thời gian", "Có sẵn trong trình phát của plugin Interactive Video: thanh thời gian "
                                                                   "có dấu chương và câu hỏi, tên chương hiện trên thanh điều khiển."],
], [5, 12])

H(1, "3. Quyền của từng vai trò")
T(["Việc", "Khách", "Học viên", "Giáo viên chấm (teacher)", "Giáo viên (editingteacher)", "Admin / quản lý"], [
    ["Xem trang đăng nhập, giới thiệu, gửi góp ý", "Có", "Có", "Có", "Có", "Có"],
    ["Đăng ký tài khoản", "Có (Gmail)", "–", "–", "–", "Tạo tay"],
    ["Học Mở đầu, Module 0, làm bài, nộp sản phẩm", "–", "Có", "Xem", "Xem", "Xem"],
    ["Ôn tập, chuỗi, sao, đổi thẻ bảo vệ", "–", "Có", "–", "–", "–"],
    ["Bảng xếp hạng", "–", "Chỉ bảng lộ trình của mình", "Cả 4 bảng", "Cả 4 bảng", "Cả 4 bảng"],
    ["Chấm bài, xem sổ điểm, báo cáo", "–", "Điểm của mình", "Có", "Có", "Có"],
    ["Sửa nội dung khoá, lời thoại video", "–", "–", "–", "Có", "Có"],
    ["Duyệt giáo viên, đọc hộp thư góp ý", "–", "–", "–", "–", "Có"],
    ["Cấu hình site, plugin, email, Google, thêm admin", "–", "–", "–", "–", "Chỉ admin"],
], [5, 1.6, 2.6, 2.6, 2.6, 2.6])
UL(["Người đăng ký làm giáo viên khi **đang chờ duyệt** chỉ thấy trang “Yêu cầu đang chờ duyệt”. Bị từ chối thì được ghi danh làm học viên.",
    "Trang khoá với giáo viên hiện đầy đủ nội dung (để sửa), không ẩn sau ếch Tếch; giáo viên không tính vào bảng xếp hạng.",
    "Quyền riêng của plugin: `local/edtech:manage` (duyệt, góp ý), `local/edtech:viewallboards` (4 bảng), "
    "`local/edtech:edittranscript` (lời thoại). Chỉnh ở Quản trị site › Người dùng › Quyền › Định nghĩa vai trò."])

H(1, "4. Các con số đã tính")
H(2, "4.1 Lộ trình và chuỗi ngày học")
P("Toàn khoá khoảng **11,5 giờ**: 10 bài × ~50 phút (video 12, đọc 5, kiểm tra 3, thực hành 25, tự chấm 5) + tự kiểm tra 25 phút + "
  "mở đầu 15 phút + thử thách cuối khoá ~100 phút + ôn tập. Chia cho số ngày rồi làm tròn cho dễ nhớ:")
T(["Lộ trình", "Mục tiêu mỗi ngày", "Giữ chuỗi khi học ít nhất (50%)", "Nhịp gợi ý"], [
    ["1 tháng (30 ngày)", "25 phút", "13 phút", "~1 bài mỗi 2 ngày"],
    ["3 tháng (90 ngày)", "10 phút", "5 phút", "~1 bài mỗi 5 ngày"],
    ["6 tháng (180 ngày)", "5 phút", "3 phút", "~1 bài mỗi 10 ngày"],
    ["Không giới hạn", "tuỳ bạn", "chỉ cần đăng nhập/vào học trong ngày", "tự do"],
], [4, 3.5, 5, 4.5])
UL(["Thời gian học được cộng 30 giây một lần khi đang mở trang trong khoá **và** có thao tác trong 2 phút gần nhất hoặc đang xem video. "
    "Mở nhiều thẻ không bị cộng trùng.",
    "Ngày tính theo giờ Việt Nam (giờ máy chủ). 00:10 mỗi đêm hệ thống chốt ngày hôm qua: ai không đủ thì dùng 1 thẻ bảo vệ, hết thẻ thì chuỗi về 0.",
    "Đổi lộ trình giữa chừng: chuỗi giữ nguyên, chuyển sang bảng xếp hạng mới. (Có thể đổi luật nếu bạn muốn chặn đổi lộ trình để leo hạng.)"])

H(2, "4.2 Sao và thẻ bảo vệ chuỗi")
T(["Luật", "Giá trị", "Lý do"], [
    ["Mỗi câu đúng ở lần làm đầu (kiểm tra nhanh hoặc câu hỏi trong video)", "+10 ⭐", "Thưởng làm bài nghiêm túc ngay lần đầu"],
    ["Đúng hết bài kiểm tra ngay lần đầu", "+10 ⭐", "Khuyến khích học kỹ trước khi làm"],
    ["Làm lại bài, trả lời ở ô ôn tập", "0 ⭐", "Theo yêu cầu: làm lại không nhận sao (chống “cày” sao)"],
    ["Giá 1 thẻ bảo vệ", "100 ⭐", "≈ 10 câu đúng ≈ 2–3 bài học"],
    ["Giữ tối đa", "2 thẻ", "Theo yêu cầu"],
], [7.5, 2.5, 7])
P("Cả khoá có khoảng 56 câu tính sao (10 bài × 3 câu kiểm tra + ~26 câu trong video) → tối đa ~700 ⭐ (kể cả thưởng) ≈ 7 thẻ cho cả khoá. "
  "Lộ trình 1 tháng: đủ ~1,5 thẻ/tuần (bị chặn ở 2 thẻ). 3 tháng: ~1 thẻ mỗi 2 tuần. 6 tháng: ~1 thẻ mỗi tháng (mục tiêu mỗi ngày đã rất nhỏ nên "
  "ít cần thẻ hơn). Bản demo hết Module 0: 12 câu → ~140 ⭐ → đổi được 1 thẻ để trình diễn. Các con số chỉnh được ở Quản trị site › "
  "Plugin › Plugin cục bộ › Khoá Canva (EdTech) › Cài đặt chung.")

H(2, "4.3 Ôn tập nhanh (giống Anki)")
P("Câu trắc nghiệm và đúng/sai bạn đã làm trong bài kiểm tra nhanh tự vào hàng ôn tập: đúng thì gặp lại ngày mai, sai thì 10 phút sau. "
  "Sau mỗi câu ôn, người học tự chọn mức; sai thì chỉ được chọn Lại hoặc Khó.")
T(["Mức", "Lần ôn đầu", "Các lần sau (khoảng cách cũ I, hệ số dễ E bắt đầu 2,5)"], [
    ["Lại", "10 phút", "10 phút, đếm lại từ đầu, E giảm 0,2"],
    ["Khó", "1 ngày", "I × 1,2 (ít nhất 1 ngày), E giảm 0,15"],
    ["Được", "3 ngày", "I × E"],
    ["Dễ", "5 ngày", "I × E × 1,3, E tăng 0,15"],
], [2.5, 3, 11.5])
P("E không nhỏ hơn 1,3; khoảng cách tối đa 60 ngày (vừa với lộ trình dài nhất). Ví dụ chọn “Được” liên tục: 3 → 7,5 → 19 → 47 → 60 ngày.")

H(2, "4.4 Bảng xếp hạng")
UL(["4 bảng theo 4 lộ trình; học viên chỉ thấy bảng của lộ trình mình, giáo viên và admin thấy cả 4.",
    "Thứ tự: chuỗi dài hơn → bằng nhau thì dùng **ít** thẻ bảo vệ hơn → nhiều huy hiệu hơn → tên theo A-Z.",
    "08:00 ngày 1 hằng tháng: top 5 mỗi bảng nhận thông báo + email chúc mừng kèm nội dung phần thưởng (đang ghi DEMO, sửa trong cài đặt plugin)."])

H(1, "5. Phần DEMO cần thay sau")
T(["Thứ cần thay", "Đang là", "Thay ở đâu"], [
    ["Video V1, 0.1, 0.2", "Video thẻ chữ có nhãn “VIDEO DEMO” (29–41 giây), file trong 04_VideoHoanChinh/*_DEMO_v1.mp4",
     "Vào video tương tác › Cài đặt › tải video mới. Sửa chương/câu hỏi ở trang Tương tác của video."],
    ["Lời thoại", "Lời thoại demo khớp video demo", "Khoá học › Thêm › Lời thoại video (dán file .vtt)."],
    ["Câu hỏi trong video, trò chơi ôn tập", "Viết theo file kế hoạch; câu 0.2 đầu tiên có ghi (DEMO) vì kế hoạch chưa có đáp án",
     "Ngân hàng nội dung của khoá (H5P) và hoạt động trò chơi."],
    ["Chứng nhận", "Chứng nhận Module 0 có chữ “BẢN DEMO”", "Khi đủ khoá: ẩn chứng nhận Module 0, dùng 2 chứng nhận có sẵn ở mục Thử thách (đã khoá theo ngày)."],
    ["Âm thanh", "Tổng hợp bằng trình duyệt (nhạc nền, hiệu ứng, tiếng ếch)", "Giai đoạn 2: thay bằng file âm thanh thật (đã chừa chỗ trong mã)."],
    ["Chân trang", "Email khoá, fanpage CLB ghi “ĐIỀN …”", "Theme Boost Union › Chân trang (footnote), hoặc sửa trong build_course.php."],
    ["Phần thưởng top 5", "“Phần quà DEMO…”", "Cài đặt plugin Khoá Canva (EdTech)."],
    ["Ngày mở Module 1–3", "01/06/2027", "Sửa LOCKDATE trong build_course.php rồi chạy lại, hoặc sửa điều kiện từng bài."],
], [4, 6, 7])

H(1, "6. Cần trao đổi với bạn")
H(2, "6.1 Hộp thư gửi email (mail host)")
P("Khuyên dùng **một Gmail riêng cho khoá** (đúng lựa chọn bạn đã chọn), gửi qua SMTP của Google bằng **mật khẩu ứng dụng**. "
  "Giới hạn khoảng 500 email/ngày, đủ cho demo và lớp vài trăm người. Khi khoá lớn hơn: chuyển sang dịch vụ gửi thư (Brevo, Mailjet…) "
  "hoặc tên miền riêng.")
OL(["Tạo Gmail mới cho khoá, bật **xác minh 2 bước**.",
    "Vào myaccount.google.com/apppasswords, tạo mật khẩu ứng dụng tên “Moodle” (16 ký tự).",
    "Moodle: Quản trị site › Máy chủ › Email › **Cấu hình thư gửi đi**: SMTP hosts `smtp.gmail.com:587`, bảo mật `TLS`, "
    "kiểu xác thực `LOGIN`, tên đăng nhập = Gmail đó, mật khẩu = mật khẩu ứng dụng, địa chỉ no-reply = Gmail đó.",
    "Bấm **Kiểm tra cấu hình thư gửi đi** gửi thử tới Gmail của bạn."])
H(2, "6.2 Đăng nhập bằng Google")
P("Bạn tự làm các bước này (Client secret là khoá bí mật: chỉ dán vào Moodle, không gửi qua chat, không đưa lên GitHub). "
  "Mất khoảng 15 phút. Xong thì nút “Đăng nhập bằng Google” tự hiện trong popup.")
OL(["console.cloud.google.com, đăng nhập bằng Gmail của khoá › **Select a project › New project**, tên `Khoa Canva EdTech` › Create.",
    "**APIs & Services › OAuth consent screen** (hoặc Google Auth Platform › Branding): App name `Khoá học Canva - CLB EdTech`, "
    "User support email và Developer contact = Gmail của khoá, Audience **External**. Không cần logo (có logo phải chờ Google duyệt).",
    "**Audience** (hoặc mục Test users): để chế độ **Testing**, bấm **Add users** và thêm Gmail của người thử (tối đa 100). "
    "Chỉ những Gmail này mới đăng nhập Google được. Muốn mở cho mọi người phải bấm Publish app và xác minh tên miền, "
    "mà tên miền ts.net không xác minh được: khi đó cần tên miền riêng.",
    "**Data access / Scopes**: chỉ cần `openid`, `email`, `profile` (mặc định, không phải xin duyệt).",
    "**Credentials › Create credentials › OAuth client ID** › Application type **Web application**, tên `Moodle`. "
    f"Authorized redirect URIs thêm 2 dòng: `{URL}/admin/oauth2callback.php` và `http://127.0.0.1:8081/admin/oauth2callback.php` "
    "(dòng 2 để thử trên chính máy này). Bấm Create, giữ cửa sổ hiện Client ID và Client secret.",
    f"Moodle (đăng nhập admin qua `{URL}/login/index.php?loginredirect=0`): mở `{URL}/admin/tool/oauth2/issuers.php` › "
    "bấm nút **Google** ở mục tạo dịch vụ mới › dán **Client ID** và **Client secret**.",
    "Trong cùng form: **Show on login page** = *Login page and internal services*; **bỏ tick Require email verification** "
    "(Google đã xác minh Gmail; để tick thì người mới phải chờ email xác nhận, mà máy chủ mail chưa cấu hình). "
    "Login domains có thể để trống, hoặc ghi `gmail.com` nếu chỉ nhận Gmail. Save changes.",
    f"Bật kiểu đăng nhập: `{URL}/admin/settings.php?section=manageauths` › bấm hình con mắt ở dòng **OAuth 2** để bật.",
    "Thử: mở trang giới thiệu ở cửa sổ ẩn danh › Đăng ký › Đăng ký nhanh bằng Google. Người mới vào thẳng khoá với vai trò học viên "
    "(hoặc vai trò đã chọn ở tab Đăng ký), thông tin cá nhân bổ sung sau. Báo mình để mình kiểm tra lại cả luồng."])
H(2, "6.3 Linh vật ếch Tếch: hiệu ứng và cách làm thêm")
P("Hiện tại: 8 dáng (PNG) + hoạt ảnh CSS (nhún, nảy, bật ra khi đổi dáng, quay lưng khi gõ mật khẩu) + tiếng kêu tổng hợp. Ba hướng nâng cấp:")
T(["Hướng", "Ưu", "Nhược", "Gợi ý"], [
    ["A. Thêm dáng/biểu cảm bằng AI, giữ đúng nhân vật", "Nhanh, rẻ, dùng ngay trong hệ thống hiện tại", "Không có chuyển động liền mạch", "Làm ngay: chớp mắt, buồn, ngạc nhiên, cầm cúp"],
    ["B. Dựng rig bằng Rive (state machine)", "Đổi biểu cảm, chớp mắt, nói theo trạng thái, file nhẹ, chạy web tốt", "Cần người vẽ tách lớp và dựng rig (1–2 tuần)", "Khuyên dùng cho bản chính thức"],
    ["C. Lottie (After Effects)", "Đẹp, phổ biến", "Mỗi hoạt ảnh một file, khó đổi trạng thái", "Hợp cho vài cảnh chúc mừng"],
], [4.5, 4.5, 4.5, 3.5])
H(2, "6.4 Logo Canva")
P("“Canva” là thương hiệu của Canva Pty Ltd. Mình **không** dùng hay bắt chước logo Canva; trang đăng nhập ghi “Học thiết kế trên Canva” "
  "bằng phông của khoá, chân trang có câu khoá học không do Canva tài trợ. Nếu muốn đặt logo thật, cần xem quy định thương hiệu của Canva "
  "hoặc xin phép; khi đó chỉ cần thay chữ trong file mẫu `login_hero.mustache`.")
H(2, "6.5 Link công khai và GitHub")
UL(["Link hiện dựa vào máy bạn (Tailscale Funnel): tắt máy là mất link. Trước ngày chấm nên: giữ máy bật suốt buổi, hoặc chuyển lên một "
    "máy chủ thuê (VPS) và tên miền riêng (mình có thể làm khi bạn chọn nhà cung cấp).",
    "GitHub (repo riêng tư): tạo repo trống, rồi mình đẩy giúp. Lên GitHub: plugin, script, landing, design system, tài liệu. Không lên: "
    "00_QuanLy (có MSSV), video, file .env, config.php của Moodle. .gitignore đã sẵn.",
    "Mời bạn bè: Settings › Collaborators trên GitHub; với Moodle, tạo tài khoản giáo viên cho họ hoặc để họ đăng ký vai trò giáo viên rồi bạn duyệt."])

H(1, "7. Phản biện và rủi ro")
UL(["**Máy cá nhân làm máy chủ**: rủi ro lớn nhất cho buổi demo (mạng, tắt máy, Windows Update). Nên có phương án dự phòng: quay video demo trước.",
    "**Bảo mật**: site đang công khai. Báo cáo cũ có mật khẩu 5 tài khoản thử; root MySQL chưa có mật khẩu. Nên đổi ngay. "
    "config.php có thêm khối “kiểm thử nội bộ 127.0.0.1:8081” (chỉ khớp yêu cầu từ chính máy này), xoá nếu không cần.",
    "**Tiếng Việt trên giao diện**: gói tiếng Việt chính thức đã là bản mới nhất nhưng Moodle 5.3 chưa dịch hết; đã bổ sung 78 bản dịch "
    "(đăng nhập, chế độ màu, điều kiện mở bài, bài kiểm tra, trình phát video, chứng nhận) vào `moodledata/lang/vi_local`. Còn nhãn đọc màn hình "
    "“Content is loading” do plugin video viết cứng trong mã. Nếu sau này dùng Tuỳ chỉnh ngôn ngữ rồi “Lưu vào gói”, chạy lại `vi_local_strings.php`.",
    "**Phông**: đã tải Be Vietnam Pro (giấy phép OFL) về `06_TaiNguyenChung/ThuongHieu/Font/BeVietnamPro`, cài cho Windows (tài khoản của bạn) "
    "và thêm vào bộ phông PDF của Moodle: tên học viên trên chứng nhận in bằng Be Vietnam Pro ExtraBold, ngày và mã bằng Be Vietnam Pro.",
    "**Đăng ký mở cho mọi Gmail** có thể bị spam tài khoản. Có thể bật reCAPTCHA (cần khoá Google) hoặc duyệt cả học viên.",
    "**Câu hỏi nối (match)** trong bài 0.2 vẫn tính sao nhưng chưa vào ô ôn tập (ô ôn tập hỗ trợ trắc nghiệm và đúng/sai).",
    "**Quyền riêng tư**: plugin lưu thời gian học, sao, lịch ôn, thư góp ý; đã khai báo với Moodle nhưng chưa làm chức năng xuất/xoá dữ liệu theo yêu cầu.",
    "**Chưa thử trên SCORM thật bằng tài khoản học viên trong phiên này** (bài tự kiểm tra và phòng lab được đánh dấu hoàn thành bằng script để thử luồng)."])

H(1, "8. Đối chiếu rubric")
T(["Tiêu chí (trọng số)", "Khoá đã có", "Nên bổ sung"], [
    ["Cấu hình LMS (35%)", "Theme Boost Union tuỳ biến + 2 plugin tự viết (local_edtech, block_edtech); plugin nâng cao: Interactive Video, "
                           "Custom certificate, Level Up XP, Completion Progress, Checklist, H5P; sáng/tối; responsive.", "Ảnh chụp màn hình trong trang hướng dẫn."],
    ["Học liệu (35%)", "SCORM (tự kiểm tra, phòng lab, game thám tử), H5P (câu hỏi trong video, trò chơi ôn tập, ghi điểm qua xAPI), "
                       "video tương tác, quiz, lộ trình logic (khoá tuần tự, bỏ qua Module 0 khi ≥70).", "Video thật và nội dung Module 1–3."],
    ["Quản trị, đánh giá, tương tác (20%)", "Vai trò admin/giáo viên/chấm điểm/học viên/quản lý; sổ điểm; chứng nhận tự cấp và gửi email; "
                                            "ghi danh tự động khi đăng ký; huy hiệu tự cấp; 4 bảng xếp hạng + cấp độ XP; diễn đàn; góp ý.", "Bật email (mục 6.1) để chứng nhận và nhắc học thật sự gửi đi."],
    ["Demo (10%)", "Kịch bản theo vai trò ở mục 9; tài khoản thử sẵn.", "Diễn tập một lượt, quay video dự phòng."],
], [4, 9, 4])

H(1, "9. Kịch bản demo theo vai trò (khoảng 10 phút)")
OL(["**Khách** (cửa sổ ẩn danh): trang giới thiệu → trang đăng nhập (ếch quay lưng khi gõ mật khẩu, đổi sáng/tối, gửi góp ý) → trang đăng ký (thẻ chọn vai trò, gợi ý Gmail).",
    "**Học viên mới**: chạy `test_accounts.php --reset` để đưa hv_demo về như người mới → đăng nhập → ếch chỉ vào Mở đầu → làm khảo sát, "
    "chọn lộ trình (cột phải đổi theo) → xem video mở đầu: câu hỏi bật lên, khung lời thoại chạy theo.",
    "**Học viên đang học**: bài kiểm tra nhanh 0.1 → nhận sao → ô ôn tập (chọn Lại/Khó/Được/Dễ) → đổi thẻ bảo vệ → trang cá nhân (lịch học, huy hiệu, chứng nhận PDF).",
    "**Giáo viên**: sổ điểm, báo cáo hoàn thành, 4 bảng xếp hạng, sửa lời thoại video, Module 1–3 đã sẵn điều kiện mở.",
    "**Admin**: duyệt một yêu cầu giáo viên, đọc hộp thư góp ý, cài đặt sao/thẻ/lộ trình của plugin."])

H(1, "10. Ghi chú kỹ thuật")
T(["Việc", "Lệnh / vị trí"], [
    ["Chép plugin vào Moodle", "`python 09_CongNghe/moodle/deploy.py` rồi `php -d max_input_vars=5000 admin/cli/upgrade.php --non-interactive` và `php admin/cli/purge_caches.php`"],
    ["Dựng lại khoá (chạy lặp lại được, không mất tiến độ)", "`php -d max_input_vars=5000 09_CongNghe/moodle/build/build_course.php` (thêm `--rebuild-items` nếu muốn dựng lại chương/câu hỏi video)"],
    ["Nội dung chữ các trang", "`09_CongNghe/moodle/build/content.php`"],
    ["Tài khoản thử", "`09_CongNghe/moodle/build/test_accounts.php [--reset]` (mật khẩu đọc từ .env)"],
    ["Video, huy hiệu, nền chứng nhận demo", "`09_CongNghe/tools/render_demo_videos.js`, `render_assets.js`; ảnh ở 06_TaiNguyenChung/HuyHieu, ChungNhan"],
    ["Phông PDF và bản dịch bổ sung", "`php 09_CongNghe/moodle/build/install_pdf_fonts.php` (phông Be Vietnam Pro cho chứng nhận) · "
                                       "`php 09_CongNghe/moodle/build/vi_local_strings.php` (78 bản dịch tiếng Việt còn thiếu)"],
    ["Sao lưu trước khi sửa", "07_SaoLuu/Moodle/*.mbz (khoá 5 lúc chưa sửa) · C:/wamp64/www/moodle/config.php.bak-20261204 · trang video V1 cũ nằm trong thùng rác của khoá 7 ngày"],
    ["Tác vụ định kỳ (cron chạy mỗi phút qua Task Scheduler)", "00:10 chốt chuỗi · 19:30 nhắc học · 08:00 ngày 1 hằng tháng chúc mừng top 5 · email chứng nhận"],
    ["Cài đặt site đã đổi", "Bật chế độ sáng/tối, tự đăng ký bằng email (chỉ @gmail.com), trường hồ sơ “vai trò”, logo, màu #007178, chân trang, "
                            "bố cục đăng nhập ở giữa, tiếng Việt mặc định, tên site “Khoá học Canva · CLB EdTech Bách Khoa”, menu trên cùng"],
], [5, 12])

doc.save(OUT)
print(OUT)
