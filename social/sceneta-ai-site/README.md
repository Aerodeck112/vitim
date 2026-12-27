# Sceneta „Site-ul făcut în 20 de minute” (VITIM)

Două feluri de a o face, cu același scenariu.

## 1. Animație, cu voci generate (`site-in-20-de-minute.mp4`)

```bash
bash ../../tools/media-setup.sh && python3 -m pip install edge-tts
python3 voce.py        # replicile, fiecare cu vocea personajului; pauze tăiate (auto-editor); timpii cuvintelor (Whisper)
node render.cjs        # cadrele: sablon.html, animat cu GSAP (gura urmărește cuvintele rostite)
```

apoi montajul cu ffmpeg (cadre + `build/voce.wav` + un fundal sonor discret).

- Replicile: lista `SCRIPT` din `voce.py`. Vocile: `VOICES` (clienta: Ava, Echipa VITIM: Andrew, ambele multilingve).
  Au fost alese dintre 11 voci după cât de corect le înțelege Whisper în română; cele două au ieșit 100%, vocile
  românești clasice (Emil, Alina) 91–97%.
- Vocile multilingve pronunță prost cuvintele scurte puse singure („Gratis.”, „Bravo.”). După orice schimbare de
  text, citește rândul „auzit:” afișat de `voce.py` și reformulează replica dacă un cuvânt a ieșit altfel.
- Personajele sunt desenate și marcate „personaje fictive”; datele de pe ecran sunt marcate „EXEMPLU”.

## 2. Filmată, cu oameni și voci reale (`monteaza.py`)

Pune clipurile filmate în `brut/` cu numele din `montaj.json` (`01.mp4` … `04.mp4`, câte unul pe „zi”) și rulează
`python3 monteaza.py`. Taie timpii morți, pune subtitrarea din scenariu peste vocea filmată (albă pentru clientă,
galbenă pentru VITIM), cartonașele „a doua zi:” și cartonașul de final. Nimic din voce nu este generat.

Filmare: telefon vertical, la nivelul ochilor, lumină din față (fereastră), microfon lavalieră sau telefonul la cel
mult un metru; fiecare „zi” ca un clip separat, cu clienta îmbrăcată altfel sau cu alt obiect în mână.
