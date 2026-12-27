#!/usr/bin/env python3
"""Aliniază subtitrarea la voce: Whisper ascultă build/voce.wav și spune când începe fiecare cuvânt.
Textul rămâne cel din scenariu (Whisper mai greșește cuvinte); din transcriere se iau doar timpii.
Cuvintele pe care Whisper nu le-a recunoscut primesc timpul dintre vecinii lor.   python3 aliniere.py
"""
import difflib, json, os, re, subprocess
B = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'build')
subprocess.run(['whisper', f'{B}/voce.wav', '--model', 'small', '--language', 'ro', '--word_timestamps', 'True',
                '--output_format', 'json', '--output_dir', B], check=True, capture_output=True)
heard = [x for seg in json.load(open(f'{B}/voce.json'))['segments'] for x in seg.get('words', [])]
T = json.load(open(f'{B}/timp.json'))
norm = lambda s: re.sub(r'[^a-zăâîșț0-9]', '', s.lower())
NUM = {'1': 'unu', '2': 'doi', '3': 'trei', '10': 'zece'}
mine = [w for s in T['scenes'] for w in s['words']]
a = [norm(w['w']) for w in mine]
b = [NUM.get(norm(x['word']), norm(x['word'])) for x in heard]
hit = {}
for i, j, n in difflib.SequenceMatcher(None, a, b, autojunk=False).get_matching_blocks():
    for k in range(n):
        hit[i + k] = heard[j + k]
for s in T['scenes']:                       # fiecare propoziție se aliniază în interiorul ei
    ws = s['words']; base = mine.index(ws[0])
    known = [(k, hit[base + k]) for k in range(len(ws)) if base + k in hit and s['t0'] - 0.3 <= hit[base + k]['start'] <= s['t1'] + 0.3]
    anchors = [(-1, s['t0'], s['t0'])] + [(k, float(h['start']), float(h['end'])) for k, h in known] + [(len(ws), s['t1'], s['t1'])]
    for (k0, _, e0), (k1, s1, _) in zip(anchors, anchors[1:]):
        gap = k1 - k0 - 1                    # cuvinte nerecunoscute între două repere: împărțite egal
        for g in range(gap):
            ws[k0 + 1 + g]['t0'] = round(e0 + (s1 - e0) * g / gap, 3)
            ws[k0 + 1 + g]['t1'] = round(e0 + (s1 - e0) * (g + 1) / gap, 3)
    for k, h in known:
        ws[k]['t0'], ws[k]['t1'] = round(float(h['start']), 3), round(float(h['end']), 3)
    for k in range(1, len(ws)):              # timpii cresc mereu
        ws[k]['t0'] = max(ws[k]['t0'], ws[k - 1]['t0'] + 0.02)
        ws[k - 1]['t1'] = min(max(ws[k - 1]['t1'], ws[k - 1]['t0'] + 0.05), ws[k]['t0'])
T['aligned'] = f'{len(hit)} din {len(mine)} cuvinte după Whisper'
json.dump(T, open(f'{B}/timp.json', 'w'), ensure_ascii=False, indent=1)
print(T['aligned'])
