#!/usr/bin/env python3
"""Seria „Ecosistem, nu bucăți”: proiecte reale VITIM și de ce contează un flux făcut pe firmă.

Folosire:  python3 genereaza_ecosistem.py <folder-de-lucru>
Textele sunt în ecosistem.json și spun doar ce scrie în studiile de caz de pe vitim.ro (app/Data/seed_projects.php).
Capturile site-urilor sunt cele reale, din app/Data/images/proiecte/.
"""
import json
import re
import shutil
import sys
from pathlib import Path

from genereaza import AICI, BANDA, CSS_BAZA, FUNDAL, RADACINA, scena
from genereaza import E as _E


def E(text: str) -> str:
    """Text pentru pagină; cratima dintre litere („dintr-o”, „display-uri”) nu se rupe la capăt de rând."""
    return re.sub(r"(?<=\w)-(?=\w)", "\u2011", _E(text))

DATE = json.loads((AICI / (sys.argv[2] if len(sys.argv) > 2 else "ecosistem.json")).read_text(encoding="utf-8"))
ALBASTRU = "linear-gradient(160deg,#5a8cef 0%,#3f6fd6 55%,#2f57b3 100%)"
# așezarea cipurilor „înainte”: (stânga %, sus px, rotație grade), ca să pară împrăștiate
LOCURI = [(0, 0, -5), (36, 122, 4), (8, 244, 3), (42, 366, -5), (2, 488, 5), (30, 610, -3)]


def hook(ep: dict, d: float) -> str:
    stil = f"""
    #hook-band {{ {BANDA} }}
    #hook-chip {{ font-size: 38px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #4d82ec; margin-bottom: 60px; }}
    #hook-a {{ font-size: 138px; line-height: 1.04; font-weight: 800; letter-spacing: -.04em; text-wrap: balance; }}
    #hook-b {{ font-size: 138px; line-height: 1.16; font-weight: 800; letter-spacing: -.04em; margin-top: 18px; }}
    #hook-b-in {{ padding: 0 22px 8px; margin-left: -22px; border-radius: 18px; -webkit-box-decoration-break: clone; box-decoration-break: clone;
      background: linear-gradient(#4d82ec, #4d82ec) no-repeat 0 0 / 0% 100%; }}"""
    corp = f"""    <div id="hook-band">
      <div id="hook-chip" class="clip" data-start="0" data-duration="{d}" data-track-index="1">{E(ep['eticheta'])}</div>
      <div id="hook-a" class="clip" data-start="0" data-duration="{d}" data-track-index="2"><span id="hook-a-in" style="display:block">{E(ep['hook'][0])}</span></div>
      <div id="hook-b" class="clip" data-start="0" data-duration="{d}" data-track-index="3"><span id="hook-b-in">{E(ep['hook'][1])}</span></div>
    </div>"""
    script = f"""      // cadrul 0 e miniatura: tot titlul e deja pe ecran; evidențierea se întinde peste a doua parte
      tl.fromTo("#hook-a-in", {{ scale: 1.05, transformOrigin: "left center" }}, {{ scale: 1, duration: 0.8, ease: "power3.out" }}, 0);
      tl.fromTo("#hook-b-in", {{ backgroundSize: "0% 100%" }}, {{ backgroundSize: "100% 100%", duration: 0.55, ease: "power4.out" }}, 0.25);
      tl.to("#hook-band", {{ opacity: 0, y: -70, duration: 0.28, ease: "power2.in" }}, {d - 0.3});"""
    return scena("hook", stil, corp, script)


def inainte(ep: dict, d: float) -> str:
    cipuri = ep["inainte"]["cipuri"]
    stil = f"""
    #ina-band {{ {BANDA} justify-content: flex-start; padding-top: 30px; }}
    #ina-pas {{ font-size: 40px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #f87171; }}
    #ina-zona {{ position: relative; height: {122 * len(cipuri) + 20}px; margin-top: 56px; }}
    .ina-cip {{ position: absolute; padding: 20px 40px; border-radius: 24px; font-size: 60px; font-weight: 700; background: #0d1220; border: 3px solid rgba(255,255,255,.16); color: #eef1f8; white-space: nowrap; }}
    #ina-text {{ font-size: 64px; line-height: 1.24; font-weight: 600; color: #c9d0df; text-wrap: balance; margin-top: 36px; }}"""
    elemente = "".join(
        f'<div class="ina-cip clip" id="ina-c{i}" data-start="0" data-duration="{d}" data-track-index="{2 + i}" style="left:{LOCURI[i][0]}%;top:{LOCURI[i][1]}px">{E(c)}</div>'
        for i, c in enumerate(cipuri))
    corp = f"""    <div id="ina-band">
      <div id="ina-pas" class="clip" data-start="0" data-duration="{d}" data-track-index="1"><span id="ina-pas-in" style="display:block">Înainte</span></div>
      <div id="ina-zona">{elemente}</div>
      <div id="ina-text" class="clip" data-start="0" data-duration="{d}" data-track-index="9"><span id="ina-text-in" style="display:block">{E(ep['inainte']['text'])}</span></div>
    </div>"""
    pasi = [f"""      tl.fromTo("#ina-c{i}", {{ opacity: 0, scale: 0.4, rotation: {LOCURI[i][2] * 3} }}, {{ opacity: 1, scale: 1, rotation: {LOCURI[i][2]}, duration: 0.32, ease: "back.out(2.2)" }}, {0.15 + i * 0.16:.2f});
      tl.to("#ina-c{i}", {{ rotation: {-LOCURI[i][2]}, y: {(-1) ** i * 14}, duration: 0.9, ease: "sine.inOut", repeat: 1, yoyo: true }}, {1.3 + i * 0.07:.2f});""" for i in range(len(cipuri))]
    script = f"""      tl.fromTo("#ina-pas-in", {{ opacity: 0, x: -60 }}, {{ opacity: 1, x: 0, duration: 0.3, ease: "power4.out" }}, 0);
{chr(10).join(pasi)}
      tl.fromTo("#ina-text-in", {{ opacity: 0, y: 40 }}, {{ opacity: 1, y: 0, duration: 0.4, ease: "power3.out" }}, {0.3 + len(cipuri) * 0.16:.2f});
      tl.to("#ina-band", {{ opacity: 0, scale: 0.94, duration: 0.26, ease: "power2.in" }}, {d - 0.28});"""
    return scena("inainte", stil, corp, script)


def construit(ep: dict, d: float) -> str:
    stil = f"""
    #con-pas {{ position: absolute; left: 130px; top: 230px; font-size: 40px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #4d82ec; }}
    #con-text {{ position: absolute; left: 130px; right: 130px; top: 300px; font-size: 76px; line-height: 1.1; font-weight: 800; letter-spacing: -.03em; text-wrap: balance; }}
    #con-desk {{ position: absolute; left: 70px; top: 700px; width: 940px; }}
    #con-desk-in {{ border-radius: 26px; overflow: hidden; border: 3px solid rgba(255,255,255,.2); box-shadow: 0 60px 120px -30px rgba(30,60,160,.75); background: #0d1220; }}
    #con-desk-in img {{ display: block; width: 100%; }}
    #con-tel {{ position: absolute; right: 70px; top: 860px; width: 330px; }}
    #con-tel-in {{ border-radius: 44px; overflow: hidden; border: 10px solid #0d1220; outline: 3px solid rgba(255,255,255,.25); box-shadow: 0 50px 100px -20px rgba(0,0,0,.85); background: #0d1220; }}
    #con-tel-in img {{ display: block; width: 100%; }}
    #con-site {{ position: absolute; left: 130px; top: 600px; font-size: 44px; font-weight: 700; color: #aeb6c8; }}"""
    corp = f"""    <div id="con-pas" class="clip" data-start="0" data-duration="{d}" data-track-index="1"><span id="con-pas-in" style="display:block">Ce am construit</span></div>
    <div id="con-text" class="clip" data-start="0" data-duration="{d}" data-track-index="2"><span id="con-text-in" style="display:block">{E(ep['construit'])}</span></div>
    <div id="con-site" class="clip" data-start="0" data-duration="{d}" data-track-index="3"><span id="con-site-in" style="display:block">{E(ep['site'])}</span></div>
    <div id="con-desk" class="clip" data-start="0" data-duration="{d}" data-track-index="4" data-layout-allow-overflow data-layout-allow-overlap><div id="con-desk-in"><img src="assets/captura.webp" alt="Site-ul {E(ep['site'])} pe calculator"></div></div>
    <div id="con-tel" class="clip" data-start="0" data-duration="{d}" data-track-index="5" data-layout-allow-overflow data-layout-allow-overlap><div id="con-tel-in"><img src="assets/captura-m.webp" alt="Site-ul {E(ep['site'])} pe telefon"></div></div>"""
    script = f"""      tl.fromTo("#con-pas-in", {{ opacity: 0, x: -60 }}, {{ opacity: 1, x: 0, duration: 0.3, ease: "power4.out" }}, 0);
      tl.fromTo("#con-text-in", {{ opacity: 0, y: 60 }}, {{ opacity: 1, y: 0, duration: 0.4, ease: "power4.out" }}, 0.08);
      tl.fromTo("#con-site-in", {{ opacity: 0 }}, {{ opacity: 1, duration: 0.3 }}, 0.5);
      tl.fromTo("#con-desk-in", {{ opacity: 0, y: 260, rotation: 5, scale: 0.9 }}, {{ opacity: 1, y: 0, rotation: -2, scale: 1, duration: 0.7, ease: "power4.out" }}, 0.3);
      tl.fromTo("#con-tel-in", {{ opacity: 0, y: 340, rotation: -10 }}, {{ opacity: 1, y: 0, rotation: 4, duration: 0.7, ease: "back.out(1.3)" }}, 0.55);
      tl.to("#con-desk-in", {{ y: -34, scale: 1.035, duration: {d - 1.3:.2f}, ease: "none" }}, 1.0);
      tl.to("#con-tel-in", {{ y: -70, duration: {d - 1.3:.2f}, ease: "none" }}, 1.25);
      tl.to(["#con-pas-in", "#con-text-in", "#con-site-in", "#con-desk-in", "#con-tel-in"], {{ opacity: 0, x: -90, duration: 0.26, ease: "power2.in" }}, {d - 0.28});"""
    return scena("construit", stil, corp, script)


def flux(ep: dict, d: float) -> str:
    pasi = ep["flux"]["pasi"]
    pas_h = 205
    stil = f"""
    #flux-bg {{ position: absolute; inset: 0; background: {ALBASTRU}; transform-origin: center bottom; }}
    #flux-band {{ {BANDA} justify-content: flex-start; padding-top: 40px; }}
    #flux-titlu {{ font-size: 44px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: rgba(255,255,255,.82); margin-bottom: 70px; }}
    #flux-lista {{ position: relative; }}
    #flux-linie {{ position: absolute; left: 33px; top: 40px; width: 10px; height: {pas_h * (len(pasi) - 1)}px; border-radius: 5px; background: rgba(255,255,255,.9); transform-origin: center top; }}
    .flux-pas {{ position: relative; height: {pas_h}px; display: flex; align-items: flex-start; gap: 44px; }}
    .flux-nod {{ flex: none; width: 76px; height: 76px; border-radius: 50%; background: #2f57b3; border: 10px solid #fff; }}
    .flux-nod.plin {{ background: #fff; }}
    .flux-text {{ font-size: 68px; line-height: 1.12; font-weight: 800; letter-spacing: -.025em; color: #fff; text-wrap: balance; padding-top: 2px; }}"""
    randuri = "".join(
        f'<div class="flux-pas clip" id="flux-p{i}" data-start="0" data-duration="{d}" data-track-index="{3 + i}"><i class="flux-nod{" plin" if i == len(pasi) - 1 else ""}" id="flux-n{i}"></i>'
        f'<span class="flux-text" id="flux-t{i}">{E(p)}</span></div>' for i, p in enumerate(pasi))
    corp = f"""    <div id="flux-bg"></div>
    <div id="flux-band">
      <div id="flux-titlu" class="clip" data-start="0" data-duration="{d}" data-track-index="1"><span id="flux-titlu-in" style="display:block">{E(ep['flux']['titlu'])}</span></div>
      <div id="flux-lista"><i id="flux-linie" class="clip" data-start="0" data-duration="{d}" data-track-index="2"></i>{randuri}</div>
    </div>"""
    ritm = min(1.05, (d - 2.4) / len(pasi))
    anim = [f"""      tl.fromTo("#flux-n{i}", {{ scale: 0 }}, {{ scale: 1, duration: 0.34, ease: "back.out(2.6)" }}, {0.55 + i * ritm:.2f});
      tl.fromTo("#flux-t{i}", {{ opacity: 0, x: 60 }}, {{ opacity: 1, x: 0, duration: 0.36, ease: "power4.out" }}, {0.62 + i * ritm:.2f});""" for i in range(len(pasi))]
    script = f"""      // fundalul albastru urcă peste cadru: schimbarea de la „înainte” la „flux”
      tl.fromTo("#flux-bg", {{ scaleY: 0 }}, {{ scaleY: 1, duration: 0.4, ease: "power4.out" }}, 0);
      tl.fromTo("#flux-titlu-in", {{ opacity: 0, y: 40 }}, {{ opacity: 1, y: 0, duration: 0.3, ease: "power3.out" }}, 0.3);
      tl.fromTo("#flux-linie", {{ scaleY: 0 }}, {{ scaleY: 1, duration: {ritm * (len(pasi) - 1):.2f}, ease: "none" }}, 0.7);
{chr(10).join(anim)}
      tl.to("#flux-band", {{ opacity: 0, y: -60, duration: 0.26, ease: "power2.in" }}, {d - 0.28});
      tl.to("#flux-bg", {{ opacity: 0, duration: 0.22 }}, {d - 0.24});"""
    return scena("flux", stil, corp, script)


def final(ep: dict, d: float) -> str:
    stil = f"""
    #end-band {{ {BANDA} }}
    #end-pas {{ font-size: 40px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #34d399; margin-bottom: 44px; }}
    #end-text {{ font-size: 110px; line-height: 1.07; font-weight: 800; letter-spacing: -.035em; text-wrap: balance; }}
    #end-brand {{ margin-top: 110px; }}
    #end-brand img {{ width: 180px; height: 180px; border-radius: 40px; }}
    #end-name {{ font-size: 92px; font-weight: 800; letter-spacing: -.02em; line-height: 1; }}
    #end-url {{ font-size: 50px; color: #4d82ec; font-weight: 600; margin-top: 14px; }}"""
    corp = f"""    <div id="end-band">
      <div id="end-pas" class="clip" data-start="0" data-duration="{d}" data-track-index="1"><span id="end-pas-in" style="display:block">Acum</span></div>
      <div id="end-text" class="clip" data-start="0" data-duration="{d}" data-track-index="2"><span id="end-text-in" style="display:block">{E(ep['rezultat'])}</span></div>
      <div id="end-brand" class="clip" data-start="0" data-duration="{d}" data-track-index="3"><div id="end-brand-in" style="display:flex;align-items:center;gap:36px">
        <img src="assets/logo.png" alt="VITIM"><div><div id="end-name">VITIM</div><div id="end-url">vitim.ro</div></div></div></div>
    </div>"""
    script = """      tl.fromTo("#end-pas-in", { opacity: 0, x: -60 }, { opacity: 1, x: 0, duration: 0.3, ease: "power4.out" }, 0);
      tl.fromTo("#end-text-in", { opacity: 0, y: 80, scale: 0.96, transformOrigin: "left center" }, { opacity: 1, y: 0, scale: 1, duration: 0.5, ease: "power4.out" }, 0.08);
      tl.fromTo("#end-brand-in", { opacity: 0, y: 50 }, { opacity: 1, y: 0, duration: 0.5, ease: "power3.out" }, 1.3);"""
    return scena("end", stil, corp, script)


def video(ep: dict, tinta: Path) -> None:
    scene = [("hook", hook, 3.0), ("inainte", inainte, 4.4)]
    if ep.get("captura"):
        scene.append(("construit", construit, 5.0))
    scene += [("flux", flux, 2.6 + 1.05 * len(ep["flux"]["pasi"])), ("end", final, 4.6)]
    (tinta / "compositions").mkdir(parents=True, exist_ok=True)
    (tinta / "assets" / "fonts").mkdir(parents=True, exist_ok=True)
    shutil.copy(RADACINA / "assets/fonts/Geist-Variable.woff2", tinta / "assets/fonts/Geist-Variable.woff2")
    shutil.copy(RADACINA / "assets/img/logo.png", tinta / "assets/logo.png")
    if ep.get("captura"):
        for sufix in ("", "-m"):
            shutil.copy(RADACINA / f"app/Data/images/proiecte/{ep['captura']}{sufix}.webp", tinta / f"assets/captura{sufix}.webp")
    gazde, t = [], 0.0
    for ident, functie, d in scene:
        d = round(d, 2)
        (tinta / f"compositions/{ident}.html").write_text(functie(ep, d), encoding="utf-8")
        gazde.append(f'      <div id="{ident}" data-composition-id="{ident}" data-composition-src="compositions/{ident}.html" data-start="{t:g}" data-duration="{d:g}" '
                     f'data-track-index="1" data-track-kind="graphics" data-width="1080" data-height="1920" style="z-index:2"></div>')
        t = round(t + d, 2)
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
    <div id="root" data-composition-id="main" data-start="0" data-duration="{t:g}" data-width="1080" data-height="1920">
{FUNDAL}
{chr(10).join(gazde)}
    </div>
    <script>
      (function () {{
        const tl = gsap.timeline({{ paused: true }});
        tl.fromTo("#bg-glow", {{ x: 0, y: 0 }}, {{ x: 260, y: -220, duration: {t:g}, ease: "sine.inOut" }}, 0);
        window.__timelines["main"] = tl;
      }})();
    </script>
  </body>
</html>
""", encoding="utf-8")
    for nume in ("hyperframes.json", "meta.json", "package.json"):
        shutil.copy(AICI / "sablon" / nume, tinta / nume)


def carusel(ep: dict, tinta: Path) -> None:
    def pagina(continut: str, albastru: bool = False) -> str:
        fundal = f'<div style="position:absolute;inset:0;background:{ALBASTRU}"></div>' if albastru else FUNDAL
        return (f'<section class="s{" a" if albastru else ""}">{fundal}<div class="chip">{E(DATE["serie"])}</div>{continut}'
                f'<div class="brand"><img src="assets/logo.png" alt=""><b>VITIM</b><span>vitim.ro</span></div></section>')
    cipuri = "".join(f"<span>{E(c)}</span>" for c in ep["inainte"]["cipuri"])
    pasi = "".join(f'<li><i class="{"plin" if i == len(ep["flux"]["pasi"]) - 1 else ""}"></i>{E(p)}</li>' for i, p in enumerate(ep["flux"]["pasi"]))
    pagini = [pagina(f'<div class="col"><div class="pas">{E(ep["eticheta"])}</div><h1>{E(ep["hook"][0])}<br><mark>{E(ep["hook"][1])}</mark></h1><p class="sub">Glisează →</p></div>'),
              pagina(f'<div class="col"><div class="pas rosu">Înainte</div><div class="cipuri">{cipuri}</div><p class="txt">{E(ep["inainte"]["text"])}</p></div>')]
    if ep.get("captura"):
        pagini.append(pagina(f'<div class="col sus"><div class="pas">Ce am construit</div><h2>{E(ep["construit"])}</h2></div>'
                             f'<img class="desk" src="assets/captura.webp" alt=""><img class="tel" src="assets/captura-m.webp" alt="">'))
    pagini.append(pagina(f'<div class="col"><div class="pas alb">{E(ep["flux"]["titlu"])}</div><ol class="flux">{pasi}</ol></div>', True))
    pagini.append(pagina(f'<div class="col"><div class="pas verde">Acum</div><h2 class="mare">{E(ep["rezultat"])}</h2></div>'))
    (tinta / "carusel.html").write_text(f"""<!doctype html><html lang="ro"><head><meta charset="utf-8"><style>{CSS_BAZA}
body{{background:#000;font-family:"Geist",sans-serif;color:#eef1f8}}
.s{{position:relative;width:1080px;height:1350px;overflow:hidden}}
.chip{{position:absolute;left:80px;top:84px;font-size:28px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#7a8398}}
.a .chip{{color:rgba(255,255,255,.75)}}
.col{{position:absolute;left:80px;right:80px;top:170px;bottom:190px;display:flex;flex-direction:column;justify-content:center}}
.col.sus{{justify-content:flex-start;top:190px}}
.pas{{font-size:36px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#4d82ec;margin-bottom:40px}}
.pas.rosu{{color:#f87171}}.pas.verde{{color:#34d399}}.pas.alb{{color:rgba(255,255,255,.85);margin-bottom:60px}}
h1{{font-size:124px;line-height:1.14;font-weight:800;letter-spacing:-.04em}}
mark{{background:#4d82ec;color:#fff;padding:0 20px 8px;margin-left:-20px;border-radius:16px;-webkit-box-decoration-break:clone;box-decoration-break:clone}}
.sub{{font-size:44px;color:#aeb6c8;font-weight:500;margin-top:60px}}
.cipuri{{display:flex;flex-wrap:wrap;gap:22px 20px}}
.cipuri span{{padding:22px 38px;border-radius:24px;font-size:58px;font-weight:700;background:#0d1220;border:3px solid rgba(255,255,255,.16)}}
.cipuri span:nth-child(odd){{transform:rotate(-4deg)}}.cipuri span:nth-child(even){{transform:rotate(3deg) translateY(10px)}}
.txt{{font-size:58px;line-height:1.26;font-weight:600;color:#c9d0df;text-wrap:balance;margin-top:70px}}
h2{{font-size:76px;line-height:1.1;font-weight:800;letter-spacing:-.03em;text-wrap:balance}}
h2.mare{{font-size:104px;line-height:1.07;letter-spacing:-.035em}}
.desk{{position:absolute;left:60px;top:610px;width:860px;border-radius:22px;border:3px solid rgba(255,255,255,.2);box-shadow:0 50px 100px -30px rgba(30,60,160,.75);transform:rotate(-2deg)}}
.tel{{position:absolute;right:60px;top:700px;width:280px;border-radius:38px;border:9px solid #0d1220;outline:3px solid rgba(255,255,255,.25);box-shadow:0 40px 90px -20px rgba(0,0,0,.85);transform:rotate(4deg)}}
.flux{{list-style:none;position:relative}}
.flux:before{{content:"";position:absolute;left:30px;top:36px;bottom:150px;width:10px;border-radius:5px;background:rgba(255,255,255,.9)}}
.flux li{{position:relative;display:flex;gap:40px;align-items:flex-start;min-height:180px;font-size:64px;line-height:1.12;font-weight:800;letter-spacing:-.025em;color:#fff;text-wrap:balance}}
.flux i{{flex:none;width:70px;height:70px;border-radius:50%;background:#2f57b3;border:10px solid #fff;position:relative}}.flux i.plin{{background:#fff}}
.brand{{position:absolute;left:80px;bottom:76px;display:flex;align-items:center;gap:18px;font-size:34px}}
.brand img{{width:64px;height:64px;border-radius:15px}}.brand b{{font-weight:800}}.brand span{{color:#4d82ec;font-weight:600}}.a .brand span{{color:#fff}}
</style></head><body>{''.join(pagini)}</body></html>""", encoding="utf-8")


def main() -> None:
    lucru = Path(sys.argv[1]).resolve()
    for ep in DATE["episoade"]:
        tinta = lucru / ep["slug"]
        video(ep, tinta)
        carusel(ep, tinta)
        (tinta / "text-postare.txt").write_text(ep["text"] + "\n\n" + ep["hashtaguri"] + "\n", encoding="utf-8")
        print(ep["slug"])


if __name__ == "__main__":
    main()
