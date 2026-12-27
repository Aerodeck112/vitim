#!/usr/bin/env python3
"""Găsește porțiunile cu voce dintr-un fișier audio sau video (earshot + ffmpeg).

  python3 tools/vad.py clip.mp4                 # afișează segmentele cu voce, în secunde
  python3 tools/vad.py clip.mp4 --json          # aceleași segmente, ca JSON
  python3 tools/vad.py clip.mp4 --threshold 0.6 --min-speech 0.25 --min-silence 0.4 --pad 0.1

Spre deosebire de tăierea după volum, detectorul recunoaște vocea: muzica de fundal sau zgomotul nu trec drept vorbire.
Unelte de lucru (nu rulează pe server). Instalare: bash tools/media-setup.sh
"""
import argparse
import json
import subprocess
import sys

FRAME = 256      # eșantioane pe cadru (16 ms la 16 kHz), cât cere earshot
RATE = 16000


def segments(path, threshold=0.5, min_speech=0.2, min_silence=0.35, pad=0.08):
    import numpy as np
    from earshot import Detector

    raw = subprocess.run(['ffmpeg', '-v', 'error', '-i', path, '-vn', '-ac', '1', '-ar', str(RATE), '-f', 's16le', '-'],
                         check=True, capture_output=True).stdout
    audio = np.frombuffer(raw, dtype=np.int16)
    detector = Detector()
    step = FRAME / RATE
    voiced = [detector.predict_i16(audio[i:i + FRAME]) >= threshold for i in range(0, len(audio) - FRAME + 1, FRAME)]

    out, start, silence = [], None, 0
    for i, v in enumerate(voiced + [False] * (int(min_silence / step) + 1)):
        if v:
            start = i if start is None else start
            silence = 0
        elif start is not None:
            silence += 1
            if silence * step >= min_silence:
                end = i - silence + 1
                if (end - start) * step >= min_speech:
                    out.append([max(0.0, round(start * step - pad, 2)), round(min(len(audio) / RATE, end * step + pad), 2)])
                start, silence = None, 0
    return out, round(len(audio) / RATE, 2)


def main():
    ap = argparse.ArgumentParser(description='Porțiunile cu voce dintr-un fișier audio sau video.')
    ap.add_argument('file')
    ap.add_argument('--threshold', type=float, default=0.5, help='scor minim pentru voce, între 0 și 1 (implicit 0.5)')
    ap.add_argument('--min-speech', type=float, default=0.2, help='cea mai scurtă porțiune de voce păstrată, în secunde')
    ap.add_argument('--min-silence', type=float, default=0.35, help='pauza care desparte două porțiuni, în secunde')
    ap.add_argument('--pad', type=float, default=0.08, help='margine lăsată în jurul vocii, în secunde')
    ap.add_argument('--json', action='store_true')
    a = ap.parse_args()
    segs, total = segments(a.file, a.threshold, a.min_speech, a.min_silence, a.pad)
    speech = round(sum(e - s for s, e in segs), 2)
    if a.json:
        json.dump({'duration': total, 'speech': speech, 'segments': segs}, sys.stdout)
        print()
    else:
        for s, e in segs:
            print(f'{s:8.2f} → {e:8.2f}  ({e - s:.2f} s)')
        print(f'voce: {speech} s din {total} s, în {len(segs)} porțiuni')


if __name__ == '__main__':
    main()
