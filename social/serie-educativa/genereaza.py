#!/usr/bin/env python3
"""Generează proiectele video (HyperFrames) și paginile de carusel ale seriei educative VITIM.

Folosire:  python3 genereaza.py <folder-de-lucru> [fisier.json]   (implicit episoade.json)
Pentru fiecare episod din episoade.json scrie <folder>/<slug>/ (proiect video 1080x1920) și <folder>/<slug>/carusel.html.
"""
import html
import json
import shutil
import sys
from pathlib import Path

AICI = Path(__file__).resolve().parent
RADACINA = AICI.parent.parent
DATE = json.loads((AICI / (sys.argv[2] if len(sys.argv) > 2 and Path(sys.argv[0]).name == "genereaza.py" else "episoade.json")).read_text(encoding="utf-8"))
E = html.escape

CSS_BAZA = """
@font-face{font-family:"Geist";src:url("assets/fonts/Geist-Variable.woff2") format("woff2");font-weight:100 900}
*{margin:0;padding:0;box-sizing:border-box}
"""

FUNDAL = """
<div id="bg" style="position:absolute;inset:0;background:#05070d;overflow:hidden">
  <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:90px 90px"></div>
  <div id="bg-glow" style="position:absolute;left:-200px;top:260px;width:1100px;height:1100px;border-radius:50%;background:radial-gradient(circle,rgba(77,130,236,.34),rgba(77,130,236,0) 65%)"></div>
  <div style="position:absolute;right:-380px;bottom:120px;width:900px;height:900px;border-radius:50%;background:radial-gradient(circle,rgba(63,111,214,.2),rgba(63,111,214,0) 65%)"></div>
</div>
"""


def scena(ident: str, stil: str, corp: str, script: str) -> str:
    return f"""<template>
  <style>
    #root {{ position: absolute; inset: 0; font-family: "Geist", sans-serif; color: #eef1f8; }}
{stil}
  </style>
  <div id="root" data-composition-id="{ident}" data-width="1080" data-height="1920">
{corp}
  </div>
  <script>
    (function () {{
      const tl = gsap.timeline({{ paused: true }});
{script}
      window.__timelines["{ident}"] = tl;
    }})();
  </script>
</template>
"""


BANDA = "position: absolute; left: 130px; right: 130px; top: 200px; height: 1120px; display: flex; flex-direction: column; justify-content: center;"


def hook(ep: dict, nr: int, durata: float) -> str:
    stil = f"""
    #hook-band {{ {BANDA} }}
    #hook-chip {{ font-size: 36px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: #4d82ec; margin-bottom: 56px; }}
    #hook-text {{ font-size: 150px; line-height: 1.02; font-weight: 800; letter-spacing: -.04em; text-wrap: balance; }}
    #hook-line {{ width: 320px; height: 14px; border-radius: 7px; background: #4d82ec; transform-origin: left center; margin: 70px 0 44px; }}
    #hook-sub {{ font-size: 54px; color: #aeb6c8; font-weight: 500; }}"""
    corp = f"""    <div id="hook-band">
      <div id="hook-chip" class="clip" data-start="0" data-duration="{durata}" data-track-index="1">{E(DATE['serie'])} · {nr:02d}</div>
      <div id="hook-text" class="clip" data-start="0" data-duration="{durata}" data-track-index="2"><span id="hook-text-in" style="display:block">{E(ep['hook'])}</span></div>
      <div id="hook-line" class="clip" data-start="0" data-duration="{durata}" data-track-index="3"></div>
      <div id="hook-sub" class="clip" data-start="0" data-duration="{durata}" data-track-index="4"><span id="hook-sub-in" style="display:block">3 lucruri de știut</span></div>
    </div>"""
    script = f"""      // cadrul 0 e miniatura: titlul e deja pe ecran, doar se așază
      tl.fromTo("#hook-text-in", {{ scale: 1.05, transformOrigin: "left center" }}, {{ scale: 1, duration: 0.9, ease: "power3.out" }}, 0);
      tl.fromTo("#hook-line", {{ scaleX: 0.15 }}, {{ scaleX: 1, duration: 0.7, ease: "power3.out" }}, 0.15);
      tl.fromTo("#hook-sub-in", {{ opacity: 0, y: 30 }}, {{ opacity: 1, y: 0, duration: 0.45, ease: "power3.out" }}, 0.7);
      tl.to(["#hook-text-in", "#hook-sub-in"], {{ opacity: 0, y: -50, duration: 0.3, ease: "power2.in" }}, {durata - 0.32});
      tl.to("#hook-line", {{ scaleX: 0, duration: 0.3, ease: "power2.in" }}, {durata - 0.32});"""
    return scena("hook", stil, corp, script)


def punct(i: int, titlu: str, text: str, durata: float) -> str:
    p = f"p{i}"
    puncte = "".join(
        f'<span style="width:{84 if k == i else 26}px;height:26px;border-radius:13px;background:{"#4d82ec" if k == i else "rgba(255,255,255,.18)"}"></span>' for k in (1, 2, 3))
    stil = f"""
    #{p}-band {{ {BANDA} }}
    #{p}-pas {{ font-size: 40px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: #4d82ec; margin-bottom: 40px; }}
    #{p}-titlu {{ font-size: 150px; line-height: 1.02; font-weight: 800; letter-spacing: -.04em; text-wrap: balance; }}
    #{p}-bar {{ width: 14px; height: 250px; border-radius: 7px; background: #4d82ec; position: absolute; left: -44px; top: 0; transform-origin: center top; }}
    #{p}-text {{ position: relative; margin: 64px 0 0 44px; font-size: 62px; line-height: 1.28; font-weight: 500; color: #c9d0df; text-wrap: pretty; }}
    #{p}-dots {{ display: flex; gap: 16px; margin-top: 90px; }}"""
    corp = f"""    <div id="{p}-band">
      <div id="{p}-pas" class="clip" data-start="0" data-duration="{durata}" data-track-index="1"><span id="{p}-pas-in" style="display:block">{i} din 3</span></div>
      <div id="{p}-titlu" class="clip" data-start="0" data-duration="{durata}" data-track-index="2"><span id="{p}-titlu-in" style="display:block">{E(titlu)}</span></div>
      <div id="{p}-text" class="clip" data-start="0" data-duration="{durata}" data-track-index="3"><i id="{p}-bar"></i><span id="{p}-text-in" style="display:block">{E(text)}</span></div>
      <div id="{p}-dots" class="clip" data-start="0" data-duration="{durata}" data-track-index="4">{puncte}</div>
    </div>"""
    script = f"""      tl.fromTo("#{p}-pas-in", {{ opacity: 0, x: -60 }}, {{ opacity: 1, x: 0, duration: 0.35, ease: "power4.out" }}, 0);
      tl.fromTo("#{p}-titlu-in", {{ opacity: 0, y: 70 }}, {{ opacity: 1, y: 0, duration: 0.42, ease: "power4.out" }}, 0.08);
      tl.fromTo("#{p}-bar", {{ scaleY: 0 }}, {{ scaleY: 1, duration: 0.5, ease: "power3.out" }}, 0.45);
      tl.fromTo("#{p}-text-in", {{ opacity: 0, x: 40 }}, {{ opacity: 1, x: 0, duration: 0.45, ease: "power3.out" }}, 0.5);
      tl.to(["#{p}-pas-in", "#{p}-titlu-in", "#{p}-text-in"], {{ opacity: 0, x: -70, duration: 0.26, ease: "power2.in" }}, {durata - 0.28});
      tl.to("#{p}-bar", {{ scaleY: 0, duration: 0.26, ease: "power2.in" }}, {durata - 0.28});"""
    return scena(p, stil, corp, script)


def final(ep: dict, durata: float) -> str:
    stil = f"""
    #end-band {{ {BANDA} }}
    #end-text {{ font-size: 108px; line-height: 1.08; font-weight: 800; letter-spacing: -.035em; text-wrap: balance; }}
    #end-brand {{ margin-top: 110px; }}
    #end-brand img {{ width: 180px; height: 180px; border-radius: 40px; }}
    #end-name {{ font-size: 92px; font-weight: 800; letter-spacing: -.02em; line-height: 1; }}
    #end-url {{ font-size: 50px; color: #4d82ec; font-weight: 600; margin-top: 14px; }}"""
    corp = f"""    <div id="end-band">
      <div id="end-text" class="clip" data-start="0" data-duration="{durata}" data-track-index="1"><span id="end-text-in" style="display:block">{E(ep['concluzie'])}</span></div>
      <div id="end-brand" class="clip" data-start="0" data-duration="{durata}" data-track-index="2"><div id="end-brand-in" style="display:flex;align-items:center;gap:36px">
        <img src="assets/logo.png" alt="VITIM"><div><div id="end-name">VITIM</div><div id="end-url">vitim.ro</div></div></div></div>
    </div>"""
    script = """      tl.fromTo("#end-text-in", { opacity: 0, y: 70 }, { opacity: 1, y: 0, duration: 0.5, ease: "power4.out" }, 0);
      tl.fromTo("#end-brand-in", { opacity: 0, y: 50 }, { opacity: 1, y: 0, duration: 0.5, ease: "power3.out" }, 1.2);"""
    return scena("end", stil, corp, script)


def video(ep: dict, nr: int, tinta: Path) -> None:
    d_hook, d_punct, d_final = 3.0, 4.6, 4.4
    total = d_hook + 3 * d_punct + d_final
    (tinta / "compositions").mkdir(parents=True, exist_ok=True)
    (tinta / "assets" / "fonts").mkdir(parents=True, exist_ok=True)
    shutil.copy(RADACINA / "assets/fonts/Geist-Variable.woff2", tinta / "assets/fonts/Geist-Variable.woff2")
    shutil.copy(RADACINA / "assets/img/logo.png", tinta / "assets/logo.png")
    (tinta / "compositions/hook.html").write_text(hook(ep, nr, d_hook), encoding="utf-8")
    for i, (titlu, text) in enumerate(ep["puncte"], 1):
        (tinta / f"compositions/p{i}.html").write_text(punct(i, titlu, text, d_punct), encoding="utf-8")
    (tinta / "compositions/end.html").write_text(final(ep, d_final), encoding="utf-8")
    gazde, t = [], 0.0
    for ident, durata in [("hook", d_hook), ("p1", d_punct), ("p2", d_punct), ("p3", d_punct), ("end", d_final)]:
        gazde.append(f'      <div id="{ident}" data-composition-id="{ident}" data-composition-src="compositions/{ident}.html" data-start="{t:g}" data-duration="{durata:g}" '
                     f'data-track-index="1" data-track-kind="graphics" data-width="1080" data-height="1920" style="z-index:2"></div>')
        t += durata
    (tinta / "index.html").write_text(f"""<!doctype html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=1080, height=1920" />
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.15.0/dist/gsap.min.js"></script>
    <style>{CSS_BAZA}
      html, body {{ width: 1080px; height: 1920px; overflow: hidden; background: #05070d; }}
      #root {{ position: relative; width: 100%; height: 100%; font-family: "Geist", sans-serif; }}
    </style>
  </head>
  <body>
    <div id="root" data-composition-id="main" data-start="0" data-duration="{total:g}" data-width="1080" data-height="1920">
{FUNDAL}
{chr(10).join(gazde)}
    </div>
    <script>
      (function () {{
        const tl = gsap.timeline({{ paused: true }});
        // lumina din fundal se mișcă lent pe toată durata, ca imaginea să nu stea pe loc
        tl.fromTo("#bg-glow", {{ x: 0, y: 0 }}, {{ x: 260, y: -220, duration: {total:g}, ease: "sine.inOut" }}, 0);
        window.__timelines["main"] = tl;
      }})();
    </script>
  </body>
</html>
""", encoding="utf-8")
    for nume in ("hyperframes.json", "meta.json", "package.json"):
        sursa = AICI / "sablon" / nume
        if sursa.exists():
            shutil.copy(sursa, tinta / nume)


def carusel(ep: dict, nr: int, tinta: Path) -> None:
    def pagina(continut: str) -> str:
        return f'<section class="s">{FUNDAL}<div class="chip">{E(DATE["serie"])} · {nr:02d}</div>{continut}<div class="brand"><img src="assets/logo.png" alt=""><b>VITIM</b><span>vitim.ro</span></div></section>'
    pagini = [pagina(f'<div class="col"><h1>{E(ep["hook"])}</h1><i class="line"></i><p class="sub">3 lucruri de știut. Glisează →</p></div>')]
    for i, (titlu, text) in enumerate(ep["puncte"], 1):
        pagini.append(pagina(f'<div class="col"><div class="pas">{i} din 3</div><h2>{E(titlu)}</h2><p class="txt">{E(text)}</p></div>'))
    pagini.append(pagina(f'<div class="col"><h2 class="end">{E(ep["concluzie"])}</h2><p class="txt cta">Salvează postarea și trimite-o unui coleg.</p></div>'))
    (tinta / "carusel.html").write_text(f"""<!doctype html><html lang="ro"><head><meta charset="utf-8"><style>{CSS_BAZA}
body{{background:#000;font-family:"Geist",sans-serif;color:#eef1f8}}
.s{{position:relative;width:1080px;height:1350px;overflow:hidden}}
.chip{{position:absolute;left:80px;top:84px;font-size:28px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:#4d82ec}}
.nr{{position:absolute;right:80px;top:74px;font-size:38px;font-weight:700;color:#7a8398}}
.col{{position:absolute;left:80px;right:80px;top:170px;bottom:190px;display:flex;flex-direction:column;justify-content:center}}
h1{{font-size:136px;line-height:1.03;font-weight:800;letter-spacing:-.04em;text-wrap:balance}}
.line{{display:block;width:280px;height:13px;border-radius:7px;background:#4d82ec;margin:60px 0 40px}}
.sub{{font-size:46px;color:#aeb6c8;font-weight:500}}
.pas{{font-size:36px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:#4d82ec;margin-bottom:34px}}
h2{{font-size:128px;line-height:1.03;font-weight:800;letter-spacing:-.04em;text-wrap:balance}}
h2.end{{font-size:96px;line-height:1.08}}
.txt{{font-size:56px;line-height:1.3;font-weight:500;color:#c9d0df;text-wrap:pretty;margin-top:56px;padding-left:40px;border-left:13px solid #4d82ec}}
.txt.cta{{color:#eef1f8;border:0;padding:0;font-size:46px}}
.brand{{position:absolute;left:80px;bottom:76px;display:flex;align-items:center;gap:18px;font-size:34px}}
.brand img{{width:64px;height:64px;border-radius:15px}}.brand b{{font-weight:800}}.brand span{{color:#4d82ec;font-weight:600}}
</style></head><body>{''.join(pagini)}</body></html>""", encoding="utf-8")


def main() -> None:
    lucru = Path(sys.argv[1]).resolve()
    for nr, ep in enumerate(DATE["episoade"], DATE.get("primul_numar", 1)):
        tinta = lucru / ep["slug"]
        video(ep, nr, tinta)
        carusel(ep, nr, tinta)
        (tinta / "text-postare.txt").write_text(ep["text"] + "\n\n" + ep["hashtaguri"] + "\n", encoding="utf-8")
        print(ep["slug"])


if __name__ == "__main__":
    main()
