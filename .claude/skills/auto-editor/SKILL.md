---
name: auto-editor
description: Taie automat pauzele și timpii morți din video sau audio cu auto-editor și transcrie vorbirea cu Whisper (subtitrări SRT/VTT, inclusiv în română). Folosește-l când utilizatorul cere să scoți pauzele dintr-o filmare, să scurtezi un clip vorbit, să faci subtitrări sau o transcriere.
---

# auto-editor și Whisper

Dacă `auto-editor` sau `whisper` lipsesc (mediul se resetează între sesiuni): `bash tools/media-setup.sh`.

## Tăierea pauzelor (auto-editor)

```bash
auto-editor intrare.mp4 --margin 0.2sec -o iesire.mp4          # scoate liniștea, lasă 0,2 s în jurul vorbirii
auto-editor intrare.mp4 --edit audio:threshold=0.04 -o iesire.mp4   # prag de liniște mai sensibil (implicit 0.04)
auto-editor intrare.mp4 --export premiere                        # cronologie pentru montaj, fără re-encodare
```

- `--margin` mai mare (0.3–0.5sec) sună mai natural la vorbire; mai mic taie mai strâns.
- Verifică durata înainte și după cu `ffprobe`; ascultă/privește rezultatul înainte să îl livrezi.
- Muzica de fundal continuă păcălește detecția: taie pe pista de voce sau ridică pragul.

## Transcriere și subtitrări (Whisper)

```bash
whisper clip.mp4 --model small --language ro --output_format srt --output_dir .
```

- Modele: `tiny`, `base`, `small`, `medium`, `large-v3`, `turbo`. Pe procesor, `small` este un compromis bun pentru
  română; `medium` și `large-v3` sunt mai exacte și mult mai lente. Prima rulare descarcă modelul.
- Subtitrările se verifică de un om înainte de publicare: numele proprii și diacriticele pot ieși greșit.
- Ordinea recomandată: întâi tai pauzele, apoi transcrii clipul tăiat (altfel timpii subtitrărilor nu mai corespund).
