# Clip vertical „Trei verificări de IT” (VITIM)

Clip de 26 de secunde, 1080×1920, cu voce în română și subtitrare sincronizată. Se reface cu patru comenzi:

```bash
bash ../../tools/media-setup.sh      # o dată pe sesiune: auto-editor, Whisper, earshot (+ pip install edge-tts)
python3 voce.py                      # vocea: propoziții citite, pauze tăiate (auto-editor), vocea găsită (earshot)
python3 aliniere.py                  # timpii reali ai cuvintelor (Whisper); textul rămâne cel din scenariu
node render.cjs                      # cadrele: sablon.html, animat cu GSAP, derulat cadru cu cadru
```

Montajul (cadre + voce + fundal sonor) se face cu ffmpeg; comanda este în istoricul proiectului și în `voce.py` /
`render.cjs` sunt explicate fișierele din `build/`.

- Textul vocii: lista `LINES` din `voce.py`. Numerele se scriu în litere, ca să fie citite corect.
- Scenele și animațiile: `sablon.html` (un singur `gsap.timeline`, legat de momentele în care se rostesc cuvintele).
- Altă voce: `python3 voce.py ro-RO-AlinaNeural`.
- Datele din scene sunt marcate „EXEMPLU”. Fără cifre sau rezultate inventate.
