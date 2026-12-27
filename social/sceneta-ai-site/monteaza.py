#!/usr/bin/env python3
"""Montează sceneta filmată: taie pauzele, pune subtitrarea din scenariu peste vocea reală, cartonașele de timp și finalul.

  python3 monteaza.py                 # citește montaj.json și clipurile din brut/, scrie sceneta-ai-site.mp4
  python3 monteaza.py --fara-taiere   # păstrează pauzele așa cum au fost filmate

Vocea rămâne cea filmată: nimic nu este generat. Whisper doar ascultă, ca subtitrarea să apară odată cu vorba;
textul subtitrării este cel din montaj.json (scris corect, cu diacritice). Dacă actorii au schimbat o replică,
schimb-o și în montaj.json. Unelte: bash ../../tools/media-setup.sh
"""
import difflib, json, os, re, subprocess, sys
D = os.path.dirname(os.path.abspath(__file__))
B = os.path.join(D, 'build'); os.makedirs(B, exist_ok=True)
CFG = json.load(open(os.path.join(D, sys.argv[sys.argv.index('--config') + 1] if '--config' in sys.argv else 'montaj.json')))
RAW = os.path.join(D, CFG.get('brut', 'brut'))
CUT = '--fara-taiere' not in sys.argv
FONTS = os.path.join(D, 'fonturi')   # Geist Bold ca fișier TTF (subtitrarea nu citește woff2)
W, H, FPS = 1080, 1920, 30

def run(*a): subprocess.run(a, check=True, capture_output=True)
def dur(f): return float(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', f], capture_output=True, text=True).stdout)
norm = lambda s: re.sub(r'[^a-zăâîșț0-9]', '', s.lower())
def ts(t): h, r = divmod(max(0, t), 3600); m, s = divmod(r, 60); return f'{int(h)}:{int(m):02d}:{s:05.2f}'

def chunks(text, limit=30):
    """Subtitrare pe bucăți scurte, de cel mult două rânduri, ca în clipurile verticale."""
    out, cur = [], []
    for w in text.split():
        if cur and len(' '.join(cur + [w])) > limit * 2: out.append(cur); cur = []
        cur.append(w)
        if re.search(r'[.?!]$', w) and len(' '.join(cur)) > 12: out.append(cur); cur = []
    if cur: out.append(cur)
    return out

def wrap(words, limit=30):
    line, lines = [], []
    for w in words:
        if line and len(' '.join(line + [w])) > limit: lines.append(' '.join(line)); line = []
        line.append(w)
    lines.append(' '.join(line))
    return r'\N'.join(lines)

events, parts, t = [], [], 0.0
for i, c in enumerate(CFG['clipuri']):
    src = os.path.join(RAW, c['fisier'])
    if not os.path.exists(src): sys.exit(f'Lipsește {src}. Pune clipurile filmate în brut/, cu numele din montaj.json.')
    fit, cut = f'{B}/{i}-fit.mp4', f'{B}/{i}.mp4'
    # același format pentru toate: vertical 1080×1920, 30 de cadre, sunet egalizat
    run('ffmpeg', '-v', 'error', '-y', '-i', src, '-vf', f'scale={W}:{H}:force_original_aspect_ratio=increase,crop={W}:{H},fps={FPS}',
        '-af', 'loudnorm=I=-16:TP=-1.5', '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '17', '-c:a', 'aac', '-ar', '48000', '-ac', '2', fit)
    if CUT: run('auto-editor', fit, '--margin', '0.18sec', '--no-open', '-o', cut)   # scoate timpii morți dintre replici
    else: os.replace(fit, cut)
    d = dur(cut)
    run('ffmpeg', '-v', 'error', '-y', '-i', cut, '-vn', '-ar', '16000', '-ac', '1', f'{B}/{i}.wav')
    run('whisper', f'{B}/{i}.wav', '--model', CFG.get('model', 'medium'), '--language', 'ro', '--word_timestamps', 'True', '--output_format', 'json', '--output_dir', B)
    heard = [x for s in json.load(open(f'{B}/{i}.json'))['segments'] for x in s.get('words', [])]
    lines = c.get('replici') or [{'cine': 'C', 'text': ' '.join(x['word'].strip() for x in heard)}]
    mine = [(k, w) for k, l in enumerate(lines) for ch in chunks(l['text']) for w in ch]
    words = [w for _, w in mine]
    hit = {}
    for a, b, n in difflib.SequenceMatcher(None, [norm(w) for w in words], [norm(x['word']) for x in heard], autojunk=False).get_matching_blocks():
        for k in range(n): hit[a + k] = heard[b + k]
    # timpul fiecărui cuvânt: cel auzit de Whisper, altfel între vecinii lui
    tm = [None] * len(words)
    for k, h in hit.items(): tm[k] = (float(h['start']), float(h['end']))
    known = [-1] + [k for k in range(len(words)) if tm[k]] + [len(words)]
    for a, b in zip(known, known[1:]):
        lo = tm[a][1] if a >= 0 else 0.0; hi = tm[b][0] if b < len(words) else d
        for g in range(b - a - 1): tm[a + 1 + g] = (lo + (hi - lo) * g / (b - a - 1), lo + (hi - lo) * (g + 1) / (b - a - 1))
    pos = 0
    for k, l in enumerate(lines):
        for ch in chunks(l['text']):
            s, e = tm[pos][0], tm[pos + len(ch) - 1][1]; pos += len(ch)
            events.append((t + max(0, s - 0.05), t + min(d, e + 0.25), l['cine'], wrap(ch)))
    if c.get('carton'): events.append((t, t + min(d, 2.6), 'carton', c['carton']))
    print(f"{c['fisier']}: {dur(fit) if CUT else d:.1f}s → {d:.1f}s · {len(hit)}/{len(words)} cuvinte recunoscute")
    parts.append(cut); t += d

# finalul: cartonaș pe fundal închis, fără voce
end = CFG.get('final')
if end:
    run('ffmpeg', '-v', 'error', '-y', '-f', 'lavfi', '-i', f'color=c=0x05070d:s={W}x{H}:r={FPS}:d=3.2', '-f', 'lavfi', '-i', 'anullsrc=r=48000:cl=stereo',
        '-t', '3.2', '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '17', '-c:a', 'aac', '-shortest', f'{B}/final.mp4')
    events.append((t + 0.15, t + 3.2, 'final', r'\N'.join(end[:-1]) + r'\N\N{\fs84\c&HEC824D&}' + end[-1]))
    parts.append(f'{B}/final.mp4'); t += 3.2

# subtitrarea nu se suprapune niciodată peste următoarea
subs = sorted([e for e in events if e[2] in CFG['roluri']], key=lambda e: e[0])
for a, b in zip(subs, subs[1:]):
    if a[1] > b[0]: events[events.index(a)] = (a[0], b[0], a[2], a[3])
styles = {k: f'Style: {k},Geist,62,{col},&H00000000,&H00000000,&H96000000,-1,0,0,0,100,100,0,0,1,4,2,2,70,70,560,1'
          for k, col in zip(CFG['roluri'], ['&H00FFFFFF', '&H0052D7FF'])}   # primul rol alb, al doilea galben
ass = ['[Script Info]', 'ScriptType: v4.00+', f'PlayResX: {W}', f'PlayResY: {H}', 'WrapStyle: 2', '', '[V4+ Styles]',
       'Format: Name,Fontname,Fontsize,PrimaryColour,SecondaryColour,OutlineColour,BackColour,Bold,Italic,Underline,StrikeOut,ScaleX,ScaleY,Spacing,Angle,BorderStyle,Outline,Shadow,Alignment,MarginL,MarginR,MarginV,Encoding',
       *styles.values(),
       'Style: carton,Geist,66,&H00FFFFFF,&H00000000,&H00857A1D,&H00857A1D,-1,0,0,0,100,100,0,0,3,14,0,8,70,70,330,1',
       'Style: final,Geist,70,&H00FBF2EE,&H00000000,&H00000000,&H00000000,-1,0,0,0,100,100,0,0,1,0,0,5,90,90,0,1',
       '', '[Events]', 'Format: Layer,Start,End,Style,Name,MarginL,MarginR,MarginV,Effect,Text']
for s, e, who, text in sorted(events):
    ass.append(f'Dialogue: 0,{ts(s)},{ts(e)},{who},,0,0,0,,' + (r'{\fad(120,120)}' if who in ('carton', 'final') else '') + text)
open(f'{B}/subtitrare.ass', 'w', encoding='utf-8').write('\n'.join(ass) + '\n')
open(f'{B}/lista.txt', 'w').write(''.join(f"file '{p}'\n" for p in parts))
out = os.path.join(D, CFG['titlu'] + '.mp4')
run('ffmpeg', '-v', 'error', '-y', '-f', 'concat', '-safe', '0', '-i', f'{B}/lista.txt', '-vf', f"ass={B}/subtitrare.ass:fontsdir={FONTS}",
    '-c:v', 'libx264', '-preset', 'slow', '-crf', '19', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '160k', '-movflags', '+faststart', out)
print(f'gata: {out} · {dur(out):.1f}s')
