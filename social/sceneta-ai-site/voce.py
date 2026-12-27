#!/usr/bin/env python3
"""Vocile scenetei animate: fiecare replică citită de vocea personajului ei, pauzele tăiate cu auto-editor,
apoi timpii reali ai cuvintelor luați cu Whisper. Scrie build/voce.wav și build/timp.json.   python3 voce.py
Vocile au fost alese dintre mai multe după cât de corect pronunță româna (vezi README)."""
import asyncio, difflib, json, os, re, subprocess, sys, time
D = os.path.dirname(os.path.abspath(__file__)); B = os.path.join(D, 'build'); os.makedirs(B, exist_ok=True)
VOICES = {'C': ('en-US-AvaMultilingualNeural', '+6%'), 'V': ('en-US-AndrewMultilingualNeural', '+4%')}
SCRIPT = [
    ('C', 'M-am răzgândit, nu mai fac site-ul la voi.'),
    ('C', 'Mi l-a făcut inteligența artificială, în douăzeci de minute și gratis.'),
    ('V', 'Chiar așa? Foarte bine.'),
    ('C', 'Da. Am doar o întrebare mică: cum îl pun pe domeniul meu?'),
    ('card', 'a doua zi:'),
    ('C', 'Auziți, de ce nu-mi vin pe email cererile din formular?'),
    ('card', 'peste trei zile:'),
    ('C', 'Un client a plătit cu cardul. Banii s-au luat, dar comanda nu apare nicăieri.'),
    ('C', 'Ce fac acum?'),
    ('V', 'Poate vă ajută tot ea. Eu sunt doar un om.'),
    ('card', 'peste o săptămână:'),
    ('C', 'Bine. Puteți să-mi preluați voi proiectul?'),
    ('V', 'Sigur. Haideți să vedem ce se mai poate salva.'),
]
END = 4.2  # cartonașul de final, fără voce

def dur(f): return float(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', f], capture_output=True, text=True).stdout)

async def speak(text, voice, rate, out):
    import certifi
    if os.path.exists('/root/.ccr/ca-bundle.crt'): certifi.where = lambda: '/root/.ccr/ca-bundle.crt'
    import edge_tts
    for a in range(7):
        try:
            await edge_tts.Communicate(text, voice, rate=rate).save(out)
            if os.path.getsize(out) > 2000: return
        except Exception as e:
            print('  reîncerc:', type(e).__name__)
        time.sleep(2 + a * 2)
    raise SystemExit('Serviciul de voce nu a răspuns.')

t, lines, cards, parts, last = 0.5, [], [], [], None
for i, (who, text) in enumerate(SCRIPT):
    if who == 'card':
        t += 0.35; cards.append({'text': text, 't0': round(t, 3), 't1': round(t + 2.4, 3)}); t += 1.0; last = None; continue
    voice, rate = VOICES[who]
    mp3, raw, cut = f'{B}/l{i}.mp3', f'{B}/l{i}-brut.wav', f'{B}/l{i}.wav'
    if not os.path.exists(mp3) or '--din-nou' in sys.argv: asyncio.run(speak(text, voice, rate, mp3))
    subprocess.run(['ffmpeg', '-v', 'error', '-y', '-i', mp3, '-ar', '44100', '-ac', '1', '-af', 'loudnorm=I=-17:TP=-2', raw], check=True)
    subprocess.run(['auto-editor', raw, '--margin', '0.1sec', '--no-open', '-o', cut], check=True, capture_output=True)
    if last is not None: t += 0.22 if last == who else 0.34
    d = dur(cut)
    lines.append({'who': who, 'text': text, 't0': round(t, 3), 't1': round(t + d, 3), 'card': len(cards)})
    parts.append((cut, t)); print(f'{who} {dur(raw):.2f}s → {d:.2f}s  {text}')
    t += d; last = who
total = round(t + END, 2)
inp, filt = [], []
for k, (f, at) in enumerate(parts):
    inp += ['-i', f]; filt.append(f'[{k}:a]adelay={int(at * 1000)}|{int(at * 1000)}[a{k}]')
filt.append(''.join(f'[a{k}]' for k in range(len(parts))) + f'amix=inputs={len(parts)}:normalize=0,apad=whole_dur={total}[out]')
subprocess.run(['ffmpeg', '-v', 'error', '-y', *inp, '-filter_complex', ';'.join(filt), '-map', '[out]', '-ar', '44100', '-t', str(total), f'{B}/voce.wav'], check=True)

# timpii cuvintelor: Whisper ascultă tot dialogul; textul rămâne cel din scenariu
subprocess.run(['whisper', f'{B}/voce.wav', '--model', 'medium', '--language', 'ro', '--word_timestamps', 'True', '--output_format', 'json', '--output_dir', B], check=True, capture_output=True)
heard = [x for s in json.load(open(f'{B}/voce.json'))['segments'] for x in s.get('words', [])]
norm = lambda s: re.sub(r'[^a-zăâîșț0-9]', '', s.lower())
NUM = {'20': 'douăzeci'}
flat = [(li, w) for li, l in enumerate(lines) for w in l['text'].split()]
hit = {}
for a, b, n in difflib.SequenceMatcher(None, [norm(w) for _, w in flat], [NUM.get(norm(x['word']), norm(x['word'])) for x in heard], autojunk=False).get_matching_blocks():
    for k in range(n): hit[a + k] = heard[b + k]
pos = 0
for li, l in enumerate(lines):
    ws = l['text'].split(); tm = [None] * len(ws)
    for k in range(len(ws)):
        h = hit.get(pos + k)
        if h and l['t0'] - 0.3 <= float(h['start']) <= l['t1'] + 0.3: tm[k] = (float(h['start']), float(h['end']))
    known = [-1] + [k for k in range(len(ws)) if tm[k]] + [len(ws)]
    for a, b in zip(known, known[1:]):
        lo = tm[a][1] if a >= 0 else l['t0']; hi = tm[b][0] if b < len(ws) else l['t1']
        for g in range(b - a - 1): tm[a + 1 + g] = (lo + (hi - lo) * g / (b - a - 1), lo + (hi - lo) * (g + 1) / (b - a - 1))
    l['words'] = [{'w': w, 't0': round(max(l['t0'], s), 3), 't1': round(min(l['t1'] + 0.1, e), 3)} for w, (s, e) in zip(ws, tm)]
    pos += len(ws)
script = ' '.join(norm(w) for _, w in flat); got = ' '.join(NUM.get(norm(x['word']), norm(x['word'])) for x in heard)
match = round(difflib.SequenceMatcher(None, script.split(), got.split()).ratio() * 100, 1)
json.dump({'duration': total, 'end': END, 'lines': lines, 'cards': cards, 'understood': match}, open(f'{B}/timp.json', 'w'), ensure_ascii=False, indent=1)
print(f'total {total}s · Whisper a recunoscut {len(hit)} din {len(flat)} cuvinte ({match}% potrivire)')
print('auzit:', ' '.join(x['word'].strip() for x in heard))
