"""Lời thoại (WebVTT, mốc từng chữ) của video mục ② từ kịch bản video_muc2.json và mốc giọng nói thật.

  python 09_CongNghe/tools/video_muc2_transcript.py <thư mục work> <video.mp4 đã dựng>
Đọc <work>/words_all.json (video_muc2.js ghi, mốc theo dòng thời gian video hoàn chỉnh) và ghi <video>.vtt.

Chữ hiển thị lấy từ "say" trong kịch bản (đổi cách đọc "ích pê" -> XP, "pi đi ép" -> PDF); Whisper chỉ để lấy thời điểm
từng chữ, chữ không khớp được nội suy từ các chữ khớp gần nhất (giống tools/video_transcript.py của bài 0.1 và 0.2).
"""
import difflib
import json
import os
import re
import sys
import unicodedata

HERE = os.path.dirname(os.path.abspath(__file__))
work, video = sys.argv[1], sys.argv[2]
cfg = json.load(open(os.path.join(HERE, 'video_muc2.json'), encoding='utf-8'))
heard_all = json.load(open(os.path.join(work, 'words_all.json'), encoding='utf-8'))
meta = json.load(open(os.path.splitext(video)[0] + '.json', encoding='utf-8'))
MAXWORDS = 14


def norm(w):
    return re.sub(r'[^\w]', '', unicodedata.normalize('NFC', w.lower()))


def stamp(t):
    t = max(0.0, t)
    h, rem = divmod(t, 3600)
    m, s = divmod(rem, 60)
    return f'{int(h):02d}:{int(m):02d}:{s:06.3f}'


def display(words, times):
    """Cách đọc -> cách viết: "ích pê" -> XP, "pi đi ép" -> PDF (giữ mốc của chữ đầu, dấu câu cuối giữ nguyên)."""
    out, outt, i = [], [], 0
    while i < len(words):
        n = [norm(x) for x in words[i:i + 3]]
        tail = lambda w: re.search(r'[^\w]*$', w).group(0)
        if n[:2] == ['ích', 'pê']:
            out.append('XP' + tail(words[i + 1])); outt.append(times[i]); i += 2
        elif n[:3] == ['pi', 'đi', 'ép']:
            out.append('PDF' + tail(words[i + 2])); outt.append(times[i]); i += 3
        else:
            out.append(words[i]); outt.append(times[i]); i += 1
    return out, outt


script, times = [], []   # (mã cảnh, chữ) và mốc
for sc in cfg['scenes']:
    if not sc.get('say'):
        continue
    ws = sc['say'].split()
    heard = [h for h in heard_all if h['sc'] == sc['id']]
    a = [norm(w) for w in ws]
    b = [norm(h['w']) for h in heard]
    t = [None] * len(ws)
    for blk in difflib.SequenceMatcher(None, a, b, autojunk=False).get_matching_blocks():
        for k in range(blk.size):
            t[blk.a + k] = heard[blk.b + k]['s']
    known = [i for i, x in enumerate(t) if x is not None]
    for i in range(len(t)):
        if t[i] is not None:
            continue
        prev = max((k for k in known if k < i), default=None)
        nxt = min((k for k in known if k > i), default=None)
        if prev is None and nxt is None:
            t[i] = meta['scenes'][sc['id']]
        elif prev is None:
            t[i] = t[nxt]
        elif nxt is None:
            t[i] = t[prev] + 0.3 * (i - prev)
        else:
            t[i] = t[prev] + (t[nxt] - t[prev]) * (i - prev) / (nxt - prev)
    for i in range(1, len(t)):
        t[i] = max(t[i], t[i - 1])
    dw, dt = display(ws, t)
    script += [(sc['id'], w) for w in dw]
    times += dt
    print(sc['id'], 'khớp', f"{sum(x is not None for x in known) / max(1, len(ws)):.0%}" if False else f"{len(known)}/{len(ws)} chữ")

cues, cur = [], []
for i, (code, w) in enumerate(script):
    if cur and script[cur[0]][0] != code:
        cues.append(cur)
        cur = []
    cur.append(i)
    if re.search(r'[.?!:]["”]?$', w) or (len(cur) >= 7 and w.endswith(',')) or len(cur) >= MAXWORDS:
        cues.append(cur)
        cur = []
if cur:
    cues.append(cur)

lines = ['WEBVTT', '', 'NOTE Sinh từ kịch bản bằng 09_CongNghe/tools/video_muc2_transcript.py (mốc từng chữ theo Whisper).', '']
for n, cue in enumerate(cues, 1):
    start = times[cue[0]]
    nxt = times[cues[n][0]] if n < len(cues) else meta['duration']
    end = min(nxt, times[cue[-1]] + 2.5)
    text = ' '.join(f'<{stamp(times[i])}>{script[i][1]}' for i in cue)
    lines += [str(n), f'{stamp(start)} --> {stamp(max(end, start + 0.5))}', text, '']
open(os.path.splitext(video)[0] + '.vtt', 'w', encoding='utf-8').write('\n'.join(lines))
print(len(cues), 'câu phụ đề')
