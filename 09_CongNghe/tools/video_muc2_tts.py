"""Giọng đọc cho video mục ②: mỗi cảnh một tệp mp3 (giọng nữ Microsoft HoaiMy qua edge-tts), kèm độ dài thật.

  python -m pip install edge-tts          (một lần)
  python 09_CongNghe/tools/video_muc2_tts.py <video_muc2.json> <thư mục làm việc>

Ghi <thư mục>/audio/<mã cảnh>.mp3 và <thư mục>/audio.json ({mã: giây}). Cảnh đã có mp3 và chữ không đổi thì bỏ qua.
Lời trong "say" viết theo cách đọc (XP đọc là "ích pê", PDF đọc là "pi đi ép").
"""
import asyncio
import hashlib
import json
import os
import subprocess
import sys

import edge_tts

cfg = json.load(open(sys.argv[1], encoding='utf-8'))
work = sys.argv[2]
out = os.path.join(work, 'audio')
os.makedirs(out, exist_ok=True)
index_path = os.path.join(work, 'audio.json')
index = json.load(open(index_path, encoding='utf-8')) if os.path.exists(index_path) else {}


def duration(path):
    r = subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', path], capture_output=True, text=True, check=True)
    return float(r.stdout.strip())


async def speak(text, path):
    for attempt in range(6):
        try:
            await asyncio.wait_for(edge_tts.Communicate(text, cfg['voice'], rate=cfg.get('rate', '+0%')).save(path), timeout=100)
            if os.path.getsize(path) > 2000:
                return
        except Exception as e:  # dịch vụ đôi khi đóng kết nối giữa chừng
            print('  thử lại', attempt + 1, str(e)[:80], flush=True)
        await asyncio.sleep(2 + attempt * 2)
    raise SystemExit('Không lấy được giọng cho: ' + text[:60])


async def main():
    for sc in cfg['scenes']:
        if not sc.get('say'):
            continue
        key = hashlib.md5((cfg['voice'] + cfg.get('rate', '') + sc['say']).encode('utf-8')).hexdigest()
        path = os.path.join(out, sc['id'] + '.mp3')
        if index.get(sc['id'], {}).get('key') == key and os.path.exists(path):
            print(sc['id'], 'giữ nguyên', round(index[sc['id']]['sec'], 1), flush=True)
            continue
        await speak(sc['say'], path)
        index[sc['id']] = {'key': key, 'sec': duration(path)}
        print(sc['id'], 'đã đọc', round(index[sc['id']]['sec'], 1), 'giây', flush=True)
        json.dump(index, open(index_path, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)

asyncio.run(main())
json.dump(index, open(index_path, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print('tổng', round(sum(v['sec'] for v in index.values())), 'giây giọng đọc')
