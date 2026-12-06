"""Nghe lại giọng đọc bằng Whisper để bắt chỗ đọc sai: so chữ nhận ra với lời trong "say" của từng cảnh.

  python 09_CongNghe/tools/video_muc2_kiemtra_giong.py <video_muc2.json> <thư mục làm việc>
In tỉ lệ khớp và các chỗ khác nhau của từng cảnh (dưới 90% nên nghe lại hoặc viết lại chữ cho dễ đọc).
"""
import difflib
import json
import os
import re
import sys
import unicodedata

os.environ.setdefault('HF_HUB_DISABLE_IMPLICIT_TOKEN', '1')
from faster_whisper import WhisperModel  # noqa: E402

cfg = json.load(open(sys.argv[1], encoding='utf-8'))
work = sys.argv[2]


def norm(t):
    t = unicodedata.normalize('NFC', t.lower())
    return re.sub(r'[^\w\s]', ' ', t).split()


model = WhisperModel('medium', device='cpu', compute_type='int8')
for sc in cfg['scenes']:
    if not sc.get('say'):
        continue
    path = os.path.join(work, 'audio', sc['id'] + '.mp3')
    done = os.path.join(work, 'words', sc['id'] + '.json')
    if not os.path.exists(path) or (os.path.exists(done) and os.path.getmtime(done) > os.path.getmtime(path)):
        continue   # chưa có giọng, hoặc đã nghe kiểm tra rồi
    segs, _ = model.transcribe(path, language='vi', beam_size=5, condition_on_previous_text=False, word_timestamps=True)
    segs = list(segs)
    # Mốc từng chữ (giây) để video_muc2.js đổi hình đúng lúc người đọc nhắc tới ("cue" trong video_muc2.json).
    os.makedirs(os.path.join(work, 'words'), exist_ok=True)
    json.dump([{'w': w.word.strip(), 's': round(w.start, 2), 'e': round(w.end, 2)} for sg in segs for w in (sg.words or [])],
              open(os.path.join(work, 'words', sc['id'] + '.json'), 'w', encoding='utf-8'), ensure_ascii=False)
    heard = norm(' '.join(s.text for s in segs))
    want = norm(sc['say'])
    sm = difflib.SequenceMatcher(None, want, heard, autojunk=False)
    print(f"{sc['id']}: khớp {sm.ratio():.0%}", flush=True)
    for tag, i1, i2, j1, j2 in sm.get_opcodes():
        if tag != 'equal':
            print('   ', tag, '| muốn:', ' '.join(want[i1:i2]) or '-', '| nghe:', ' '.join(heard[j1:j2]) or '-', flush=True)
