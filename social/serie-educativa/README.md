# Seriile VITIM pentru social media

Două serii, fiecare cu textele ei și cu generatorul ei:

- **„Ecosistem, nu bucăți”** (`ecosistem.json`, `genereaza_ecosistem.py`): proiecte reale și de ce contează un flux făcut pe firmă. Spune doar ce scrie în studiile de caz de pe vitim.ro și folosește capturile reale ale site-urilor.
- **„IT pe înțelesul firmei”** (`episoade.json`, `genereaza.py`): sfaturi scurte de IT.

## „IT pe înțelesul firmei”

Postări educative pentru paginile de Facebook și Instagram ale VITIM. Fiecare episod are:

- un video vertical (1080×1920, circa 21 de secunde, fără sunet) pentru Reels / TikTok;
- un carusel de 5 imagini (1080×1350) pentru postarea din flux;
- textul postării, cu hashtaguri.

Textele sunt în `episoade.json`. Reguli: doar lucruri adevărate și verificabile, fără cifre sau statistici inventate,
fără promisiuni; despre VITIM se spune doar ce scrie pe vitim.ro.

## Refacere

```bash
python3 genereaza.py /cale/de/lucru          # scrie câte un proiect video și un carusel.html pe episod
# video: în folderul fiecărui episod, cu HyperFrames (vezi .claude/skills/hyperframes)
#   hyperframes check --json      apoi      hyperframes render -o video.mp4
# imagini: fiecare <section class="s"> din carusel.html se salvează ca PNG de 1080×1350
```

Fontul (Geist) și sigla se iau din `assets/` ale site-ului.
