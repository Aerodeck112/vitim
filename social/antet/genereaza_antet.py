#!/usr/bin/env python3
"""Antetul VITIM pentru contracte: un document Word (A4) cu antet și subsol pe fiecare pagină.

Folosire:  python3 genereaza_antet.py <fisier.docx>
Datele legale se completează în DATE, mai jos. Ce nu e completat rămâne între paranteze drepte, evidențiat cu galben.
"""
import sys
from pathlib import Path

from docx import Document
from docx.enum.table import WD_ALIGN_VERTICAL, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_COLOR_INDEX
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor

RADACINA = Path(__file__).resolve().parent.parent.parent
ALBASTRU = RGBColor(0x3F, 0x6F, 0xD6)
GRI = RGBColor(0x5B, 0x64, 0x70)
NEGRU = RGBColor(0x0B, 0x10, 0x20)

# Datele firmei. Cele dintre paranteze drepte trebuie completate cu datele reale, din certificatul de înregistrare.
DATE = {
    "denumire": "VITIM SRL",
    "sediu": "[adresa sediului social], Târgu Mureș, jud. Mureș",
    "reg_com": "[J26/…/…]",
    "cui": "[CUI]",
    "capital": "[capital social] lei",
    "iban": "[IBAN]",
    "banca": "[banca]",
    "telefon": "0744 599 333",
    "email": "office@vitim.ro",
    "site": "vitim.ro",
}


def fara_borduri(tabel) -> None:
    props = tabel._tbl.tblPr
    borduri = OxmlElement("w:tblBorders")
    for nume in ("top", "left", "bottom", "right", "insideH", "insideV"):
        el = OxmlElement(f"w:{nume}")
        el.set(qn("w:val"), "nil")
        borduri.append(el)
    props.append(borduri)


def linie(paragraf, unde: str, culoare: str = "3F6FD6", grosime: int = 12) -> None:
    ppr = paragraf._p.get_or_add_pPr()
    borduri = OxmlElement("w:pBdr")
    el = OxmlElement(f"w:{unde}")
    el.set(qn("w:val"), "single")
    el.set(qn("w:sz"), str(grosime))
    el.set(qn("w:space"), "6")
    el.set(qn("w:color"), culoare)
    borduri.append(el)
    ppr.append(borduri)


def text(paragraf, continut: str, marime: float, culoare=NEGRU, bold: bool = False):
    """Scrie textul; bucățile dintre [ ] ies evidențiate, ca să nu rămână necompletate din greșeală."""
    bucati, rest = [], continut
    while "[" in rest and "]" in rest[rest.index("["):]:
        a, b = rest.index("["), rest.index("]", rest.index("["))
        bucati += [(rest[:a], False), (rest[a:b + 1], True)]
        rest = rest[b + 1:]
    bucati.append((rest, False))
    for bucata, de_completat in bucati:
        if bucata == "":
            continue
        r = paragraf.add_run(bucata)
        r.font.name = "Arial"
        r._element.rPr.rFonts.set(qn("w:eastAsia"), "Arial")
        r.font.size = Pt(marime)
        r.font.bold = bold
        r.font.color.rgb = culoare
        if de_completat:
            r.font.highlight_color = WD_COLOR_INDEX.YELLOW


def camp(paragraf, instructiune: str, marime: float = 8) -> None:
    """Un câmp Word (numărul paginii, numărul total de pagini)."""
    for tip, continut in (("begin", None), (None, instructiune), ("end", None)):
        r = paragraf.add_run()
        r.font.name = "Arial"
        r.font.size = Pt(marime)
        r.font.color.rgb = GRI
        if tip:
            el = OxmlElement("w:fldChar")
            el.set(qn("w:fldCharType"), tip)
        else:
            el = OxmlElement("w:instrText")
            el.set(qn("xml:space"), "preserve")
            el.text = continut
        r._element.append(el)


def spatiu(paragraf, inainte: float = 0, dupa: float = 0) -> None:
    paragraf.paragraph_format.space_before = Pt(inainte)
    paragraf.paragraph_format.space_after = Pt(dupa)


def main() -> None:
    doc = Document()
    s = doc.sections[0]
    s.page_width, s.page_height = Cm(21), Cm(29.7)
    s.left_margin = s.right_margin = Cm(2.2)
    s.top_margin, s.bottom_margin = Cm(4.1), Cm(3.0)
    s.header_distance, s.footer_distance = Cm(1.1), Cm(0.9)

    # --- antet: sigla și numele la stânga, contactul la dreapta, o linie albastră dedesubt
    antet = s.header
    antet.is_linked_to_previous = False
    t = antet.add_table(rows=1, cols=3, width=Cm(16.6))
    t.alignment = WD_TABLE_ALIGNMENT.CENTER
    fara_borduri(t)
    t.autofit = False
    sigla, nume, dr = t.rows[0].cells
    for i, (celula, latime) in enumerate(((sigla, 2.1), (nume, 9.0), (dr, 5.5))):
        t.columns[i].width = Cm(latime)
        celula.width = Cm(latime)
        celula.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
    sigla.paragraphs[0].add_run().add_picture(str(RADACINA / "assets/img/logo.png"), width=Cm(1.4))
    spatiu(sigla.paragraphs[0])
    p = nume.paragraphs[0]
    text(p, "VITIM", 22, NEGRU, True)
    spatiu(p, 0, 0)
    p2 = nume.add_paragraph()
    text(p2, "Departamentul extern de IT & AI al firmei tale", 8.5, GRI)
    spatiu(p2, 1, 0)
    for i, rand in enumerate([DATE["telefon"], DATE["email"], DATE["site"]]):
        pr = dr.paragraphs[0] if i == 0 else dr.add_paragraph()
        pr.alignment = WD_ALIGN_PARAGRAPH.RIGHT
        text(pr, rand, 9, ALBASTRU if rand == DATE["site"] else NEGRU, rand == DATE["site"])
        spatiu(pr, 0, 1.5)
    # paragraful gol dinaintea tabelului se scoate; linia albastră vine după tabel
    primul = antet.paragraphs[0]
    primul._p.getparent().remove(primul._p)
    sub = antet.add_paragraph()
    linie(sub, "top")
    spatiu(sub, 5, 0)
    sub.paragraph_format.line_spacing = Pt(2)

    # --- subsol: datele legale pe două rânduri și numărul paginii
    subsol = s.footer
    subsol.is_linked_to_previous = False
    f1 = subsol.paragraphs[0]
    linie(f1, "top", "C9D0DF", 6)
    f1.alignment = WD_ALIGN_PARAGRAPH.CENTER
    text(f1, f"{DATE['denumire']} · Sediul social: {DATE['sediu']}", 7.5, GRI)
    spatiu(f1, 0, 2)
    f2 = subsol.add_paragraph()
    f2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    text(f2, f"Nr. Reg. Com. {DATE['reg_com']} · CUI {DATE['cui']} · Capital social: {DATE['capital']} · Cont: {DATE['iban']}, {DATE['banca']}", 7.5, GRI)
    spatiu(f2, 0, 4)
    f3 = subsol.add_paragraph()
    f3.alignment = WD_ALIGN_PARAGRAPH.CENTER
    text(f3, "Pagina ", 8, GRI)
    camp(f3, "PAGE")
    text(f3, " din ", 8, GRI)
    camp(f3, "NUMPAGES")

    # --- corpul: un început de contract, ca model de așezare (se șterge și se înlocuiește cu textul contractului)
    stil = doc.styles["Normal"]
    stil.font.name = "Arial"
    stil.element.rPr.rFonts.set(qn("w:eastAsia"), "Arial")
    stil.font.size = Pt(10.5)
    stil.paragraph_format.space_after = Pt(6)
    stil.paragraph_format.line_spacing = 1.25
    titlu = doc.add_paragraph()
    titlu.alignment = WD_ALIGN_PARAGRAPH.CENTER
    text(titlu, "CONTRACT DE PRESTĂRI SERVICII", 14, NEGRU, True)
    spatiu(titlu, 6, 2)
    nr = doc.add_paragraph()
    nr.alignment = WD_ALIGN_PARAGRAPH.CENTER
    text(nr, "nr. [număr] din [data]", 10.5, GRI)
    spatiu(nr, 0, 16)
    doc.add_paragraph("Textul contractului începe aici. Șterge titlul de mai sus dacă nu ți se potrivește și lipește contractul; antetul și subsolul rămân pe fiecare pagină.")
    doc.save(sys.argv[1])
    print(sys.argv[1])


if __name__ == "__main__":
    main()
