"""Lời thoại video (WebVTT, mốc từng chữ) từ bài soạn Word + mốc giọng nói của Whisper.

Chữ hiển thị lấy đúng từ cột "Lời thoại" của bài soạn (D01, D02, ...); Whisper chỉ dùng để lấy thời điểm từng chữ.
Chữ Whisper nghe khác bài soạn (ví dụ PNG đọc "pê nờ gờ") được nội suy mốc từ các chữ khớp hai bên.

  python 09_CongNghe/tools/video_whisper.py <video.mp4> <words.json>          (lấy mốc từng chữ)
  python 09_CongNghe/tools/video_transcript.py <baisoan.docx> <words.json> <video.mp4> <ra.vtt> <ra.json>

<ra.json>: thời lượng video và mốc bắt đầu của từng cảnh (D01...), dùng đặt mục lục và câu hỏi trong video.
"""
import difflib
import json
import re
import subprocess
import sys
import unicodedata
import zipfile

MAXWORDS = 14


def scenes_from_docx(path):
    """Các dòng bảng có ô đầu là mã cảnh Dxx: (mã, lời thoại)."""
    xml = zipfile.ZipFile(path).read('word/document.xml').decode('utf-8')
    out = []
    for row in re.findall(r'<w:tr[ >].*?</w:tr>', xml, flags=re.S):
        cells = []
        for cell in re.findall(r'<w:tc[ >].*?</w:tc>', row, flags=re.S):
            paras = [''.join(re.findall(r'<w:t[^>]*>([^<]*)</w:t>', p)) for p in re.findall(r'<w:p[ >].*?</w:p>', cell, flags=re.S)]
            cells.append(' '.join(p for p in paras if p.strip()).strip())
        if len(cells) >= 4 and re.fullmatch(r'D\d{2}', cells[0]):
            text = re.sub(r'\[[^\]]*\]', ' ', cells[3])  # bỏ chỉ dẫn dựng kiểu [Dừng 5 giây ...]
            out.append((cells[0], re.sub(r'\s+', ' ', text).strip()))
    return out


def norm(word):
    w = unicodedata.normalize('NFC', word.lower())
    return re.sub(r'[^\w]', '', w)


DIGITS = {'không': '0', 'một': '1', 'hai': '2', 'ba': '3', 'bốn': '4', 'năm': '5', 'sáu': '6', 'bảy': '7', 'tám': '8', 'chín': '9'}


def spoken_to_written(script, times):
    """Lời thoại viết theo cách đọc cho giọng AI -> cách viết khi hiện chữ: "không chấm một" -> 0.1, "Ctrl cộng C" -> Ctrl + C.
    Cụm gộp lại giữ mốc của chữ đầu, dấu câu cuối cụm giữ nguyên."""
    out, outt, i = [], [], 0
    while i < len(script):
        code, w = script[i]
        n = [norm(x) for _, x in script[i:i + 3]]
        tail = re.search(r'[^\w]*$', script[min(i + 2, len(script) - 1)][1]).group(0)
        same = all(c == code for c, _ in script[i:i + 3])
        if same and len(n) == 3 and n[0] in DIGITS and n[1] == 'chấm' and n[2] in DIGITS:
            out.append((code, f'{DIGITS[n[0]]}.{DIGITS[n[2]]}{tail}'))
        elif same and len(n) == 3 and n[1] == 'cộng' and re.match(r'(ctrl|shift|alt)$', n[0]):
            key = DIGITS.get(n[2], re.sub(r'[^\w]*$', '', script[i + 2][1]))
            out.append((code, f'{w} + {key}{tail}'))
        else:
            out.append((code, w))
            outt.append(times[i])
            i += 1
            continue
        outt.append(times[i])
        i += 3
    return out, outt


def duration(video):
    r = subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', video],
                       capture_output=True, text=True, check=True)
    return float(r.stdout.strip())


def stamp(t):
    t = max(0.0, t)
    h, rem = divmod(t, 3600)
    m, s = divmod(rem, 60)
    return f'{int(h):02d}:{int(m):02d}:{s:06.3f}'


def main(docx, wordsjson, video, outvtt, outjson):
    scenes = scenes_from_docx(docx)
    heard = json.load(open(wordsjson, encoding='utf-8'))['words']
    total = duration(video)

    script = []  # (cảnh, chữ gốc)
    for code, text in scenes:
        for w in text.split():
            script.append((code, w))
    a = [norm(w) for _, w in script]
    b = [norm(w['w']) for w in heard]
    times = [None] * len(script)
    for blk in difflib.SequenceMatcher(None, a, b, autojunk=False).get_matching_blocks():
        for k in range(blk.size):
            times[blk.a + k] = heard[blk.b + k]['s']
    matched = sum(t is not None for t in times)

    # Nội suy chữ không khớp giữa hai chữ khớp gần nhất.
    known = [i for i, t in enumerate(times) if t is not None]
    for i in range(len(times)):
        if times[i] is not None:
            continue
        prev = max((k for k in known if k < i), default=None)
        nxt = min((k for k in known if k > i), default=None)
        if prev is None:
            times[i] = times[nxt]
        elif nxt is None:
            times[i] = times[prev] + 0.3 * (i - prev)
        else:
            times[i] = times[prev] + (times[nxt] - times[prev]) * (i - prev) / (nxt - prev)
    for i in range(1, len(times)):
        times[i] = max(times[i], times[i - 1])

    script, times = spoken_to_written(script, times)

    # Chia câu phụ đề: hết câu thì ngắt; dài quá thì ngắt ở dấu phẩy, không có thì ngắt cứng.
    cues, cur = [], []
    for i, (code, w) in enumerate(script):
        if cur and script[cur[0]][0] != code:
            cues.append(cur)
            cur = []
        cur.append(i)
        end_sentence = re.search(r'[.?!:]["”]?$', w)
        long_comma = len(cur) >= 7 and w.endswith(',')
        if end_sentence or long_comma or len(cur) >= MAXWORDS:
            cues.append(cur)
            cur = []
    if cur:
        cues.append(cur)

    lines = ['WEBVTT', '', 'NOTE Sinh từ bài soạn bằng 09_CongNghe/tools/video_transcript.py (mốc từng chữ theo Whisper).', '']
    for n, cue in enumerate(cues, 1):
        start = times[cue[0]]
        nxt = times[cues[n][0]] if n < len(cues) else total
        end = min(nxt, times[cue[-1]] + 2.5)
        text = ' '.join(f'<{stamp(times[i])}>{script[i][1]}' for i in cue)
        lines += [str(n), f'{stamp(start)} --> {stamp(max(end, start + 0.5))}', text, '']
    open(outvtt, 'w', encoding='utf-8').write('\n'.join(lines))

    starts = {}
    for i, (code, _) in enumerate(script):
        starts.setdefault(code, round(times[i], 2))
    json.dump({'duration': round(total, 2), 'scenes': starts, 'matched': f'{matched}/{len(script)}'},
              open(outjson, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print(f'{len(cues)} câu phụ đề, khớp {matched}/{len(script)} chữ, video {total:.1f} giây')


if __name__ == '__main__':
    main(*sys.argv[1:6])
