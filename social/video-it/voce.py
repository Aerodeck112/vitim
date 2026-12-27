#!/usr/bin/env python3
"""Vocea clipului: fiecare propoziție citită în română, pauzele tăiate cu auto-editor, vocea găsită cu earshot.
Scrie build/voce.wav și build/timp.json (când începe și se termină fiecare propoziție și fiecare cuvânt).
  python3 voce.py [voce]      # voce: ro-RO-EmilNeural (implicit) sau ro-RO-AlinaNeural
"""
import asyncio, json, os, subprocess, sys, time
sys.path.insert(0, os.path.join(os.path.dirname(__file__), '..', '..', 'tools'))
from vad import segments

VOICE = sys.argv[1] if len(sys.argv) > 1 else 'ro-RO-EmilNeural'
GAP = 0.38  # pauza dintre propoziții, în secunde
LINES = [
    'Luni dimineață. Trei verificări de IT care te scutesc de o săptămână proastă.',
    'Unu. Pornește autentificarea în doi pași, la email și la conturile firmei.',
    'Doi. Verifică cine mai are acces. Colegii plecați nu ar trebui să mai aibă parole.',
    'Trei. Încearcă să restaurezi un backup. Un backup neîncercat este doar o speranță.',
    'Zece minute acum, liniște toată săptămâna.',
]
B = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'build')
os.makedirs(B, exist_ok=True)

async def speak(text, out):
    import certifi
    if os.path.exists('/root/.ccr/ca-bundle.crt'):
        certifi.where = lambda: '/root/.ccr/ca-bundle.crt'
    import edge_tts
    for attempt in range(6):  # serviciul de voce mai închide conexiunea: reîncercăm
        try:
            await edge_tts.Communicate(text, VOICE, rate='+4%').save(out)
            if os.path.getsize(out) > 2000:
                return
        except Exception as e:
            print('  reîncerc:', type(e).__name__)
        time.sleep(2 + attempt * 2)
    raise SystemExit('Serviciul de voce nu a răspuns.')

def dur(f):
    return float(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', f], capture_output=True, text=True).stdout)

def main():
    t, scenes, parts = 0.25, [], []
    for i, line in enumerate(LINES):
        mp3, raw, cut = f'{B}/s{i}.mp3', f'{B}/s{i}-brut.wav', f'{B}/s{i}.wav'
        asyncio.run(speak(line, mp3))
        subprocess.run(['ffmpeg', '-v', 'error', '-y', '-i', mp3, '-ar', '44100', '-ac', '1', raw], check=True)
        # auto-editor scoate liniștea de la capete și pauzele lungi dintre fraze
        subprocess.run(['auto-editor', raw, '--margin', '0.12sec', '--no-open', '-o', cut], check=True, capture_output=True)
        d = dur(cut)
        # earshot: unde este vocea în propoziție; cuvintele se împart pe porțiunile cu voce, după lungime
        segs, _ = segments(cut, min_silence=0.22, pad=0.02)
        segs = segs or [[0.0, d]]
        words = line.split()
        voiced = sum(e - s for s, e in segs)
        chars = sum(len(w) for w in words)
        out, si, pos = [], 0, segs[0][0]
        for w in words:
            need = voiced * len(w) / chars
            start = pos
            while need > 1e-6:
                room = segs[si][1] - pos
                if room >= need or si == len(segs) - 1:
                    pos += need; need = 0
                else:
                    need -= room; si += 1; pos = segs[si][0]
            out.append({'w': w, 't0': round(t + start, 3), 't1': round(t + pos, 3)})
        scenes.append({'text': line, 't0': round(t, 3), 't1': round(t + d, 3), 'words': out, 'before': dur(raw), 'after': d})
        parts.append((cut, t))
        print(f'{i}: {dur(raw):.2f}s → {d:.2f}s, voce în {len(segs)} porțiuni · {line}')
        t += d + GAP
    total = round(t - GAP + 1.6, 2)  # câteva clipe pentru sigla de la final
    inputs, filt = [], []
    for k, (f, at) in enumerate(parts):
        inputs += ['-i', f]
        filt.append(f'[{k}:a]adelay={int(at * 1000)}|{int(at * 1000)}[a{k}]')
    filt.append(''.join(f'[a{k}]' for k in range(len(parts))) + f'amix=inputs={len(parts)}:normalize=0,apad=whole_dur={total},loudnorm=I=-16:TP=-1.5[out]')
    subprocess.run(['ffmpeg', '-v', 'error', '-y', *inputs, '-filter_complex', ';'.join(filt), '-map', '[out]', '-ar', '44100', '-t', str(total), f'{B}/voce.wav'], check=True)
    json.dump({'duration': total, 'voice': VOICE, 'scenes': scenes}, open(f'{B}/timp.json', 'w'), ensure_ascii=False, indent=1)
    print('total', total, 's')

main()
