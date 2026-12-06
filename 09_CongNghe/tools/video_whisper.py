"""Mốc thời gian từng chữ của giọng đọc trong video (faster-whisper, chạy offline trên CPU).

Cài một lần: python -m pip install faster-whisper   (lần chạy đầu tự tải mô hình "medium" ~1,5 GB)
  python 09_CongNghe/tools/video_whisper.py <video.mp4> <words.json>
Sau đó: video_transcript.py ghép với lời thoại trong bài soạn.
"""
import json
import os
import sys
import time

# Mô hình công khai: không gửi token Hugging Face cũ có thể đã hết hạn trên máy.
os.environ.setdefault('HF_HUB_DISABLE_IMPLICIT_TOKEN', '1')

from faster_whisper import WhisperModel  # noqa: E402

video, out = sys.argv[1], sys.argv[2]
t0 = time.time()
model = WhisperModel('medium', device='cpu', compute_type='int8')
segments, info = model.transcribe(video, language='vi', word_timestamps=True, beam_size=5, condition_on_previous_text=False)
words = []
for seg in segments:
    for w in seg.words or []:
        words.append({'s': round(w.start, 3), 'e': round(w.end, 3), 'w': w.word.strip(), 'p': round(w.probability, 3)})
    print(f'{seg.start:7.2f} {seg.text.strip()[:80]}', flush=True)
json.dump({'duration': info.duration, 'words': words}, open(out, 'w', encoding='utf-8'), ensure_ascii=False)
print(f'xong {len(words)} chữ trong {time.time() - t0:.0f} giây', flush=True)
