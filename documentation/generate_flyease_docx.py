# -*- coding: utf-8 -*-
"""Generate FlyEase academic project documentation matching the university template."""
import os
from datetime import datetime

import matplotlib.pyplot as plt
import matplotlib.patches as mpatches
from matplotlib.patches import FancyBboxPatch, FancyArrowPatch, Circle, Rectangle
from docx import Document
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_LINE_SPACING
from docx.oxml import OxmlElement
from docx.oxml.ns import qn, nsmap
from docx.shared import Inches, Pt, Cm, RGBColor, Emu

OUT_DIR = os.path.dirname(os.path.abspath(__file__))
IMG_DIR = os.path.join(OUT_DIR, "_diagrams")
os.makedirs(IMG_DIR, exist_ok=True)

NAVY = RGBColor(0x0B, 0x2C, 0x4A)
GOLD = RGBColor(0xC4, 0xA2, 0x27)
DARK = RGBColor(0x1A, 0x1A, 0x1A)
TEAL = "#0d7377"


def set_run_font(run, name="Times New Roman", size=12, bold=False, italic=False, color=None):
    run.font.name = name
    run._element.rPr.rFonts.set(qn("w:eastAsia"), name)
    run.font.size = Pt(size)
    run.bold = bold
    run.italic = italic
    if color is not None:
        run.font.color.rgb = color


def shade_cell(cell, hex_color):
    tc = cell._tePr if hasattr(cell, "_tePr") else cell._tc
    tcPr = tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:fill"), hex_color)
    shd.set(qn("w:val"), "clear")
    tcPr.append(shd)


def set_cell_border(cell, **kwargs):
    tc = cell._tc
    tcPr = tc.get_or_add_tcPr()
    tcBorders = OxmlElement("w:tcBorders")
    for edge in ("top", "left", "bottom", "right"):
        if edge in kwargs:
            element = OxmlElement(f"w:{edge}")
            element.set(qn("w:val"), kwargs[edge].get("val", "single"))
            element.set(qn("w:sz"), kwargs[edge].get("sz", "8"))
            element.set(qn("w:color"), kwargs[edge].get("color", "0B2C4A"))
            tcBorders.append(element)
    tcPr.append(tcBorders)


def para_fmt(p, after=6, before=0, line=1.15, align=WD_ALIGN_PARAGRAPH.JUSTIFY):
    p.alignment = align
    pf = p.paragraph_format
    pf.space_after = Pt(after)
    pf.space_before = Pt(before)
    pf.line_spacing = line


def add_heading_styled(doc, text, level=1):
    p = doc.add_paragraph()
    if level == 1:
        para_fmt(p, after=10, before=18, align=WD_ALIGN_PARAGRAPH.LEFT)
        run = p.add_run(text.upper())
        set_run_font(run, size=16, bold=True, color=NAVY)
        # underline bar
        pPr = p._p.get_or_add_pPr()
        pBdr = OxmlElement("w:pBdr")
        bottom = OxmlElement("w:bottom")
        bottom.set(qn("w:val"), "single")
        bottom.set(qn("w:sz"), "12")
        bottom.set(qn("w:space"), "1")
        bottom.set(qn("w:color"), "C4A227")
        pBdr.append(bottom)
        pPr.append(pBdr)
    elif level == 2:
        para_fmt(p, after=8, before=14, align=WD_ALIGN_PARAGRAPH.LEFT)
        run = p.add_run(text)
        set_run_font(run, size=14, bold=True, color=NAVY)
    else:
        para_fmt(p, after=6, before=10, align=WD_ALIGN_PARAGRAPH.LEFT)
        run = p.add_run(text)
        set_run_font(run, size=12, bold=True, color=NAVY)
    return p


def add_body(doc, text):
    p = doc.add_paragraph()
    para_fmt(p, after=8)
    run = p.add_run(text)
    set_run_font(run, size=12, color=DARK)
    return p


def add_bullet(doc, text, bold_prefix=None):
    p = doc.add_paragraph()
    p.style = doc.styles["List Bullet"]
    para_fmt(p, after=4, align=WD_ALIGN_PARAGRAPH.LEFT)
    if bold_prefix:
        r1 = p.add_run(bold_prefix)
        set_run_font(r1, size=12, bold=True, color=DARK)
        r2 = p.add_run(text)
        set_run_font(r2, size=12, color=DARK)
    else:
        r = p.add_run(text)
        set_run_font(r, size=12, color=DARK)
    return p


def add_caption(doc, text):
    p = doc.add_paragraph()
    para_fmt(p, after=12, before=4, align=WD_ALIGN_PARAGRAPH.CENTER)
    run = p.add_run(text)
    set_run_font(run, size=11, italic=True, color=NAVY)
    return p


def add_image_centered(doc, path, width=6.2):
    p = doc.add_paragraph()
    para_fmt(p, after=2, align=WD_ALIGN_PARAGRAPH.CENTER)
    run = p.add_run()
    run.add_picture(path, width=Inches(width))
    return p


def make_table(doc, headers, rows, col_widths=None):
    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.style = "Table Grid"
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    for i, h in enumerate(headers):
        cell = table.rows[0].cells[i]
        cell.text = ""
        p = cell.paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        run = p.add_run(h)
        set_run_font(run, size=10, bold=True, color=RGBColor(255, 255, 255))
        shade_cell(cell, "0B2C4A")
    for r_i, row in enumerate(rows):
        for c_i, val in enumerate(row):
            cell = table.rows[r_i + 1].cells[c_i]
            cell.text = ""
            p = cell.paragraphs[0]
            run = p.add_run(str(val))
            set_run_font(run, size=10, color=DARK)
            if r_i % 2 == 1:
                shade_cell(cell, "F4F7FA")
    doc.add_paragraph()
    return table


def set_page(doc):
    section = doc.sections[0]
    section.page_width = Inches(8.27)
    section.page_height = Inches(11.69)
    section.top_margin = Cm(2.2)
    section.bottom_margin = Cm(2.2)
    section.left_margin = Cm(2.5)
    section.right_margin = Cm(2.2)

    header = section.header
    header.is_linked_to_previous = False
    hp = header.paragraphs[0]
    hp.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    run = hp.add_run("FlyEase  |  Project Documentation  |  MCA (Integrated)")
    set_run_font(run, size=9, italic=True, color=NAVY)

    footer = section.footer
    fp = footer.paragraphs[0]
    fp.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = fp.add_run("Department of Computer Applications  •  Academic Year 2025–2026  •  Page ")
    set_run_font(run, size=9, color=NAVY)
    # PAGE field
    fldChar1 = OxmlElement("w:fldChar")
    fldChar1.set(qn("w:fldCharType"), "begin")
    instr = OxmlElement("w:instrText")
    instr.set(qn("xml:space"), "preserve")
    instr.text = " PAGE "
    fldChar2 = OxmlElement("w:fldChar")
    fldChar2.set(qn("w:fldCharType"), "end")
    r2 = fp.add_run()
    r2._r.append(fldChar1)
    r2._r.append(instr)
    r2._r.append(fldChar2)
    set_run_font(r2, size=9, color=NAVY)


# ---------------------------------------------------------------------------
# Diagrams
# ---------------------------------------------------------------------------
def draw_box(ax, x, y, w, h, text, fc="#0B2C4A", ec="#C4A227", tc="white", fs=8):
    box = FancyBboxPatch((x, y), w, h, boxstyle="round,pad=0.02,rounding_size=0.08",
                         facecolor=fc, edgecolor=ec, linewidth=1.4, zorder=2)
    ax.add_patch(box)
    ax.text(x + w / 2, y + h / 2, text, ha="center", va="center", color=tc,
            fontsize=fs, fontweight="bold", zorder=3, wrap=True)


def save_fig(fig, name):
    path = os.path.join(IMG_DIR, name)
    fig.savefig(path, dpi=180, bbox_inches="tight", facecolor="white")
    plt.close(fig)
    return path


def diagram_existing():
    fig, ax = plt.subplots(figsize=(10, 5.2))
    ax.set_xlim(0, 10)
    ax.set_ylim(0, 5.4)
    ax.axis("off")
    ax.set_title("Figure 1.1  Existing (Manual / Siloed) Aviation Workflow", fontsize=11, fontweight="bold", color="#0B2C4A")
    draw_box(ax, 0.3, 3.8, 2.6, 0.9, "Paper / Excel\nMaintenance Logs", "#5c6b73")
    draw_box(ax, 3.7, 3.8, 2.6, 0.9, "Standalone Ticket\nCounters", "#5c6b73")
    draw_box(ax, 7.1, 3.8, 2.6, 0.9, "Offline Gate &\nPA Announcements", "#5c6b73")
    draw_box(ax, 3.4, 2.0, 3.2, 1.0, "Operations Hub\n(delayed, incomplete data)", "#8B1E3F", "#C4A227")
    draw_box(ax, 3.4, 0.3, 3.2, 0.9, "Inefficient Scheduling\n& Passenger Complaints", "#1a1a1a")
    for x in (1.6, 5.0, 8.4):
        ax.annotate("", xy=(5.0, 3.05), xytext=(x, 3.8),
                    arrowprops=dict(arrowstyle="->", color="#0B2C4A", lw=1.4))
    ax.annotate("", xy=(5.0, 1.2), xytext=(5.0, 2.0),
                arrowprops=dict(arrowstyle="->", color="#8B1E3F", lw=1.6))
    return save_fig(fig, "existing_system.png")


def diagram_gantt():
    tasks = [
        ("Requirement gathering", 0, 3),
        ("SRS & documentation draft", 3, 2.5),
        ("Database & ER design", 5, 2.5),
        ("Use-case / class diagrams", 7, 2),
        ("Auth, roles & middleware", 8.5, 3),
        ("Admin fleet & airport CRUD", 10, 3.5),
        ("Customer search & booking", 12, 4.5),
        ("Seat map, coupons, wallet", 14, 3.5),
        ("Connecting flights & check-in", 16.5, 3),
        ("Manager ops, baggage, alerts", 18, 3.5),
        ("Testing, bug-fix & polish", 21, 3),
        ("Final report & presentation", 23.5, 2.5),
    ]
    fig, ax = plt.subplots(figsize=(10.5, 5.8))
    colors = ["#0B2C4A", "#0d7377", "#C4A227", "#8B1E3F"]
    for i, (name, start, dur) in enumerate(tasks):
        ax.barh(len(tasks) - 1 - i, dur, left=start, height=0.55,
                color=colors[i % len(colors)], edgecolor="white")
        ax.text(-0.3, len(tasks) - 1 - i, name, ha="right", va="center", fontsize=8, color="#0B2C4A")
    ax.set_xlim(0, 26)
    ax.set_ylim(-0.7, len(tasks))
    ax.set_xlabel("Project weeks (March 2026 – September 2026)", fontsize=9)
    ax.set_yticks([])
    ax.spines["top"].set_visible(False)
    ax.spines["right"].set_visible(False)
    ax.spines["left"].set_visible(False)
    ax.set_title("Figure 2.1  Proposed Project Timeline (Gantt Chart)", fontsize=11, fontweight="bold", color="#0B2C4A")
    ax.set_xticks(range(0, 27, 2))
    return save_fig(fig, "gantt.png")


def diagram_usecase():
    fig, ax = plt.subplots(figsize=(11, 7.2))
    ax.set_xlim(0, 11)
    ax.set_ylim(0, 7.4)
    ax.axis("off")
    ax.set_title("Figure 4.1  Use Case Diagram — FlyEase", fontsize=12, fontweight="bold", color="#0B2C4A")
    # system boundary
    rect = FancyBboxPatch((2.0, 0.35), 7.0, 6.6, boxstyle="round,pad=0.02,rounding_size=0.1",
                          facecolor="#F7FBFC", edgecolor="#0B2C4A", linewidth=1.6, linestyle="--")
    ax.add_patch(rect)
    ax.text(5.5, 6.7, "FlyEase System", ha="center", fontsize=10, fontweight="bold", color="#0B2C4A")

    def actor(x, y, label):
        ax.plot(x, y + 0.55, "o", markersize=10, color="#0B2C4A")
        ax.plot([x, x], [y + 0.15, y + 0.48], color="#0B2C4A", lw=2)
        ax.plot([x - 0.22, x + 0.22], [y + 0.38, y + 0.38], color="#0B2C4A", lw=2)
        ax.plot([x, x - 0.16], [y + 0.15, y - 0.05], color="#0B2C4A", lw=2)
        ax.plot([x, x + 0.16], [y + 0.15, y - 0.05], color="#0B2C4A", lw=2)
        ax.text(x, y - 0.28, label, ha="center", fontsize=8, fontweight="bold", color="#0B2C4A")

    actor(0.7, 4.6, "Customer")
    actor(0.7, 1.8, "Hub Manager")
    actor(10.3, 3.5, "Administrator")

    cases = [
        (3.3, 5.9, "Register / Login"),
        (3.3, 5.15, "Search flights"),
        (3.3, 4.4, "Select seats & book"),
        (3.3, 3.65, "Apply coupon / wallet"),
        (3.3, 2.9, "Web check-in & ticket"),
        (3.3, 2.15, "Modify / cancel booking"),
        (6.2, 5.9, "Update flight status"),
        (6.2, 5.15, "Passenger manifest"),
        (6.2, 4.4, "Baggage & coupons"),
        (6.2, 3.65, "Broadcast alerts"),
        (6.2, 2.9, "Manage fleet & airports"),
        (6.2, 2.15, "Staff, payments, audit"),
        (4.75, 1.2, "View notifications"),
    ]
    for x, y, t in cases:
        draw_box(ax, x, y, 2.35, 0.55, t, "#ffffff", "#0d7377", "#0B2C4A", 7.2)

    # lines from customer
    for y in (6.15, 5.4, 4.65, 3.9, 3.15, 2.4, 1.45):
        ax.plot([1.15, 3.3], [4.9, y], color="#888", lw=0.8)
    # manager
    for y in (6.15, 5.4, 4.65, 3.9, 1.45):
        ax.plot([1.15, 3.3 if y < 2 else 6.2], [2.1, y], color="#888", lw=0.8)
    ax.plot([1.15, 6.2], [2.1, 5.4], color="#888", lw=0.8)
    ax.plot([1.15, 6.2], [2.1, 4.65], color="#888", lw=0.8)
    ax.plot([1.15, 6.2], [2.1, 3.9], color="#888", lw=0.8)
    # admin
    for y in (3.15, 2.4, 5.4, 6.15, 1.45):
        ax.plot([9.95, 8.55], [3.8, y], color="#888", lw=0.8)
    return save_fig(fig, "usecase.png")


def diagram_class():
    fig, ax = plt.subplots(figsize=(11.2, 7.4))
    ax.set_xlim(0, 11.2)
    ax.set_ylim(0, 7.6)
    ax.axis("off")
    ax.set_title("Figure 4.2  Class Diagram — Core Domain Model", fontsize=12, fontweight="bold", color="#0B2C4A")

    classes = [
        (0.2, 5.2, "User\n─────────\nid, name, email\nuser_type, credits\npassport, hub\n─────────\nlogin()\nregister()"),
        (3.0, 5.2, "Flight\n─────────\nflight_number, price\ngate, terminal, status\ndeparture / arrival\n─────────\nsearch()\nupdateStatus()"),
        (5.8, 5.2, "Bookings\n─────────\npnr, seat, class\nprice_paid, status\nconnecting fields\n─────────\nprocess()\ncancel()"),
        (8.6, 5.2, "Aircraft\n─────────\ntail_id, model\ncapacity, seats\nstatus\n─────────\ncreate()"),
        (0.2, 2.2, "Airport\n─────────\nicao, city\nhub_type, terminals\nstatus\n─────────\n"),
        (3.0, 2.2, "Coupon\n─────────\ncode, % discount\nexpiry, limit\nis_active\n─────────\napply()"),
        (5.8, 2.2, "PaymentTxn\n─────────\ntxn_id, amount\nmethod, status\nrefund_status\n─────────\n"),
        (8.6, 2.2, "MaintenanceLog\n─────────\nissue, urgency\ntech, cost\nlog_status\n─────────\n"),
        (2.0, 0.25, "Alert\n─────────\ntype, message, priority"),
        (5.0, 0.25, "AuditLog\n─────────\nactor, category, IP"),
        (8.0, 0.25, "Notification\n─────────\ntitle, is_read"),
    ]
    for x, y, t in classes:
        w, h = 2.45, 2.15 if "─────────" in t and t.count("\n") > 4 else 1.55
        if y < 0.5:
            w, h = 2.6, 1.05
        draw_box(ax, x, y, w, h, t, "#F8FBFD", "#0B2C4A", "#0B2C4A", 6.4)

    def rel(x1, y1, x2, y2, label):
        ax.annotate("", xy=(x2, y2), xytext=(x1, y1),
                    arrowprops=dict(arrowstyle="-|>", color="#0d7377", lw=1.2))
        mx, my = (x1 + x2) / 2, (y1 + y2) / 2
        ax.text(mx, my + 0.08, label, fontsize=6.5, color="#8B1E3F", ha="center")

    rel(2.65, 6.2, 3.0, 6.2, "1  places  *")
    rel(5.45, 6.2, 5.8, 6.2, "has")
    rel(8.6, 6.0, 5.45, 6.6, "assigned")
    rel(2.65, 3.0, 3.0, 5.2, "origin/dest")
    rel(8.6, 5.2, 9.8, 3.75, "undergoes")
    rel(7.0, 5.2, 7.0, 3.75, "paid by")
    return save_fig(fig, "class.png")


def diagram_sequence():
    fig, ax = plt.subplots(figsize=(10.8, 7.0))
    ax.set_xlim(0, 10.8)
    ax.set_ylim(0, 7.2)
    ax.axis("off")
    ax.set_title("Figure 4.3  Sequence Diagram — Book a Flight", fontsize=12, fontweight="bold", color="#0B2C4A")
    actors = [("Customer", 1.1), ("Blade UI", 3.3), ("UserController", 5.7), ("MySQL / Eloquent", 8.6)]
    for name, x in actors:
        draw_box(ax, x - 0.9, 6.4, 1.8, 0.55, name, "#0B2C4A", "#C4A227", "white", 8)
        ax.plot([x, x], [0.3, 6.4], color="#999", lw=1, linestyle="--")
    steps = [
        (1.1, 3.3, 5.95, "1  Search origin / destination"),
        (3.3, 5.7, 5.55, "2  GET /flights/search"),
        (5.7, 8.6, 5.15, "3  Query flight + airports"),
        (8.6, 3.3, 4.75, "4  Render search results"),
        (1.1, 3.3, 4.35, "5  Choose flight & seats"),
        (3.3, 5.7, 3.95, "6  POST apply-coupon (optional)"),
        (1.1, 5.7, 3.55, "7  POST booking/process/{id}"),
        (5.7, 8.6, 3.15, "8  Insert bookings + PNR + payment"),
        (5.7, 8.6, 2.75, "9  Write AuditLog"),
        (5.7, 3.3, 2.35, "10 Redirect ticket / dashboard"),
        (3.3, 1.1, 1.95, "11 Confirmation & boarding pass"),
    ]
    for x1, x2, y, label in steps:
        ax.annotate("", xy=(x2, y), xytext=(x1, y),
                    arrowprops=dict(arrowstyle="->", color="#0d7377", lw=1.15))
        ax.text((x1 + x2) / 2, y + 0.12, label, fontsize=6.8, ha="center", color="#0B2C4A")
    return save_fig(fig, "sequence.png")


def diagram_activity():
    fig, ax = plt.subplots(figsize=(9.5, 8.2))
    ax.set_xlim(0, 9.5)
    ax.set_ylim(0, 8.4)
    ax.axis("off")
    ax.set_title("Figure 4.4  Activity Diagram — Customer Booking Flow", fontsize=12, fontweight="bold", color="#0B2C4A")

    def oval(x, y, t, c="#0B2C4A"):
        e = mpatches.Ellipse((x, y), 2.1, 0.55, facecolor=c, edgecolor="#C4A227")
        ax.add_patch(e)
        ax.text(x, y, t, ha="center", va="center", color="white", fontsize=8, fontweight="bold")

    def box(x, y, t, fc="#0d7377"):
        draw_box(ax, x - 1.15, y - 0.28, 2.3, 0.56, t, fc, "#C4A227", "white", 7.5)

    def diam(x, y, t):
        d = mpatches.FancyBboxPatch((x - 1.2, y - 0.32), 2.4, 0.64, boxstyle="round,pad=0.02",
                                    facecolor="#C4A227", edgecolor="#0B2C4A")
        ax.add_patch(d)
        ax.text(x, y, t, ha="center", va="center", fontsize=7.5, fontweight="bold", color="#0B2C4A")

    oval(4.75, 8.0, "Start")
    box(4.75, 7.25, "Search flights")
    diam(4.75, 6.45, "Routes found?")
    box(1.6, 6.45, "Revise search", "#8B1E3F")
    box(4.75, 5.6, "Select flight + seats")
    diam(4.75, 4.8, "Apply coupon?")
    box(7.7, 4.8, "Validate coupon")
    box(4.75, 3.95, "Compute class fare")
    box(4.75, 3.15, "Save booking + PNR")
    box(4.75, 2.35, "Log audit + notify")
    box(4.75, 1.55, "Issue e-ticket")
    oval(4.75, 0.7, "End")

    ys = [8.0, 7.25, 6.45, 5.6, 4.8, 3.95, 3.15, 2.35, 1.55, 0.7]
    for a, b in zip(ys, ys[1:]):
        if not (a == 6.45 and b == 5.6):
            pass
    ax.annotate("", xy=(4.75, 7.53), xytext=(4.75, 7.73), arrowprops=dict(arrowstyle="->", color="#0B2C4A"))
    ax.annotate("", xy=(4.75, 6.77), xytext=(4.75, 6.97), arrowprops=dict(arrowstyle="->", color="#0B2C4A"))
    ax.annotate("", xy=(2.75, 6.45), xytext=(3.55, 6.45), arrowprops=dict(arrowstyle="->", color="#8B1E3F"))
    ax.text(3.1, 6.62, "No", fontsize=7, color="#8B1E3F")
    ax.annotate("", xy=(4.75, 5.88), xytext=(4.75, 6.13), arrowprops=dict(arrowstyle="->", color="#0B2C4A"))
    ax.text(5.0, 6.2, "Yes", fontsize=7, color="#0d7377")
    ax.annotate("", xy=(4.75, 5.08), xytext=(4.75, 5.32), arrowprops=dict(arrowstyle="->", color="#0B2C4A"))
    ax.annotate("", xy=(6.55, 4.8), xytext=(5.95, 4.8), arrowprops=dict(arrowstyle="->", color="#0d7377"))
    ax.text(6.15, 4.97, "Yes", fontsize=7, color="#0d7377")
    ax.annotate("", xy=(4.75, 4.23), xytext=(4.75, 4.48), arrowprops=dict(arrowstyle="->", color="#0B2C4A"))
    ax.text(4.95, 4.5, "No", fontsize=7)
    ax.annotate("", xy=(6.55, 4.23), xytext=(7.7, 4.52), arrowprops=dict(arrowstyle="->", color="#0d7377"))
    for y1, y2 in [(3.95, 3.43), (3.15, 2.63), (2.35, 1.83), (1.55, 0.97)]:
        ax.annotate("", xy=(4.75, y2), xytext=(4.75, y1 - 0.28 if False else y1),
                    arrowprops=dict(arrowstyle="->", color="#0B2C4A"))
    return save_fig(fig, "activity.png")


def mock_screen(title, lines, filename, accent="#0d7377"):
    fig, ax = plt.subplots(figsize=(9.2, 5.4))
    ax.set_xlim(0, 10)
    ax.set_ylim(0, 6)
    ax.axis("off")
    fig.patch.set_facecolor("#071a1a")
    ax.add_patch(Rectangle((0.15, 0.2), 9.7, 5.6, facecolor="#0a2424", edgecolor="#C4A227", lw=1.5))
    ax.add_patch(Rectangle((0.15, 5.15), 9.7, 0.65, facecolor="#0B2C4A"))
    ax.text(0.4, 5.45, "FlyEase", color="#C4A227", fontsize=11, fontweight="bold", va="center")
    ax.text(9.6, 5.45, title, color="white", fontsize=9, ha="right", va="center")
    y = 4.7
    for line, kind in lines:
        if kind == "h":
            ax.text(0.5, y, line, color="#C4A227", fontsize=12, fontweight="bold")
        elif kind == "btn":
            ax.add_patch(FancyBboxPatch((0.5, y - 0.18), 2.6, 0.42, boxstyle="round,pad=0.02",
                                        facecolor=accent, edgecolor="none"))
            ax.text(1.8, y + 0.03, line, color="white", fontsize=8, ha="center", fontweight="bold")
        elif kind == "card":
            ax.add_patch(FancyBboxPatch((0.45, y - 0.35), 9.1, 0.7, boxstyle="round,pad=0.02",
                                        facecolor="#123333", edgecolor="#1f5c5c"))
            ax.text(0.7, y, line, color="white", fontsize=8.5, va="center")
        else:
            ax.text(0.5, y, line, color="#d7ecec", fontsize=9)
        y -= 0.55
    path = os.path.join(IMG_DIR, filename)
    fig.savefig(path, dpi=160, bbox_inches="tight", facecolor=fig.get_facecolor())
    plt.close(fig)
    return path


def build():
    img_existing = diagram_existing()
    img_gantt = diagram_gantt()
    img_uc = diagram_usecase()
    img_class = diagram_class()
    img_seq = diagram_sequence()
    img_act = diagram_activity()
    img_login = mock_screen("Login", [
        ("Secure Access Portal", "h"),
        ("Email  •  Password  •  Remember session", "p"),
        ("Role-based redirect after Auth::attempt()", "p"),
        ("Customer → /user-dashboard", "card"),
        ("Manager  → /manager-dashboard", "card"),
        ("Admin     → /admin-dashboard", "card"),
        ("SIGN IN", "btn"),
    ], "login.png")
    img_dash = mock_screen("Customer Dashboard", [
        ("Welcome back — manage trips in one place", "h"),
        ("Search flights  |  My tickets  |  Wallet credits", "p"),
        ("FE-202  Mumbai → Delhi   08:30   On Time", "card"),
        ("Connecting option via Ahmedabad (layover 1h 40m)", "card"),
        ("Web check-in opens 24 hours before departure", "p"),
        ("BOOK A FLIGHT", "btn"),
    ], "cust_dash.png")
    img_seat = mock_screen("Seat Map", [
        ("Interactive cabin grid  (6 seats / row)", "h"),
        ("Green = available   Red = occupied   Blue = selected", "p"),
        ("Rows 1–2 First (×5)  •  3–5 Business (×2.5)  •  6+ Economy (×1)", "p"),
        ("Selected: 12-A, 12-B     Fare updates live", "card"),
        ("Coupon FLYHIGH20 applied  (−20%)", "card"),
        ("CONTINUE TO PASSENGERS", "btn"),
    ], "seats.png")
    img_mgr = mock_screen("Manager Flight Board", [
        ("Hub operations — live flight board", "h"),
        ("Update gate, terminal, delay, boarding", "p"),
        ("FE-118  Gate G-12  T2   DELAYED  +25 min", "card"),
        ("Manifest 84/180  •  Check-in open  •  Baggage desk", "card"),
        ("Broadcast priority alert to booked passengers", "p"),
        ("DISPATCH ALERT", "btn"),
    ], "manager.png", "#8B1E3F")
    img_admin = mock_screen("Admin Command Center", [
        ("Fleet, airports, staff, payments, audit", "h"),
        ("Aircraft VT-FLX  Boeing 737-800  Active", "card"),
        ("Maintenance log: turbine inspection  HIGH  Open", "card"),
        ("Global multipliers: First 5.0  Business 2.5  Economy 1.0", "p"),
        ("Audit: Admin_AD changed SYSTEM_CONFIG from 192.168.1.55", "card"),
        ("SAVE SETTINGS", "btn"),
    ], "admin.png", "#0B2C4A")

    doc = Document()
    set_page(doc)
    style = doc.styles["Normal"]
    style.font.name = "Times New Roman"
    style.font.size = Pt(12)

    # COVER
    for _ in range(1):
        p = doc.add_paragraph()
        para_fmt(p, after=0, align=WD_ALIGN_PARAGRAPH.CENTER)
        r = p.add_run("[UNIVERSITY NAME]")
        set_run_font(r, size=14, bold=True, color=NAVY)

    p = doc.add_paragraph()
    para_fmt(p, after=4, align=WD_ALIGN_PARAGRAPH.CENTER)
    r = p.add_run("Department of Computer Applications")
    set_run_font(r, size=13, bold=True, color=NAVY)

    p = doc.add_paragraph()
    para_fmt(p, after=16, before=6, align=WD_ALIGN_PARAGRAPH.CENTER)
    r = p.add_run("PROJECT DOCUMENTATION")
    set_run_font(r, size=11, italic=True, color=GOLD)

    p = doc.add_paragraph()
    para_fmt(p, after=4, align=WD_ALIGN_PARAGRAPH.CENTER)
    r = p.add_run("FLYEASE")
    set_run_font(r, size=28, bold=True, color=NAVY)

    p = doc.add_paragraph()
    para_fmt(p, after=18, align=WD_ALIGN_PARAGRAPH.CENTER)
    r = p.add_run("Web-based Flight Management and Booking System")
    set_run_font(r, size=14, italic=True, color=DARK)

    p = doc.add_paragraph()
    para_fmt(p, after=18, align=WD_ALIGN_PARAGRAPH.CENTER)
    r = p.add_run("Submitted in partial fulfilment of the requirements for the award of the degree of")
    set_run_font(r, size=11, italic=True)

    p = doc.add_paragraph()
    para_fmt(p, after=22, align=WD_ALIGN_PARAGRAPH.CENTER)
    r = p.add_run("MASTER OF COMPUTER APPLICATIONS (INTEGRATED)")
    set_run_font(r, size=13, bold=True, color=NAVY)

    cover_meta = [
        ("GROUP MEMBERS / STUDENT", "Janvi Akbari"),
        ("DIV – ROLL NO.", "H – 01"),
        ("SUBMITTED TO", "[Faculty Name]"),
        ("INTERNAL GUIDE", "[Internal Guide Name]"),
        ("ACADEMIC YEAR", "2025 – 2026"),
        ("SUBMISSION DATE", "26 October 2026"),
    ]
    t = doc.add_table(rows=len(cover_meta), cols=2)
    t.alignment = WD_TABLE_ALIGNMENT.CENTER
    for i, (k, v) in enumerate(cover_meta):
        c0, c1 = t.rows[i].cells
        c0.text = ""
        p = c0.paragraphs[0]
        r = p.add_run(k)
        set_run_font(r, size=11, bold=True, color=RGBColor(255, 255, 255))
        shade_cell(c0, "0B2C4A")
        c1.text = ""
        p = c1.paragraphs[0]
        r = p.add_run(v)
        set_run_font(r, size=11, color=DARK)
        shade_cell(c1, "F4F7FA")

    p = doc.add_paragraph()
    para_fmt(p, before=28, align=WD_ALIGN_PARAGRAPH.CENTER)
    r = p.add_run("Platform: PHP 8.2+  •  Laravel 12  •  MySQL  •  Tailwind CSS  •  XAMPP")
    set_run_font(r, size=10, italic=True, color=NAVY)

    doc.add_page_break()

    # TOC
    add_heading_styled(doc, "Table of Contents", 1)
    toc = [
        "1. Introduction",
        "     1.1 Existing System",
        "     1.2 Need for the New System",
        "     1.3 Objective of the New System",
        "     1.4 Problem Definition",
        "     1.5 Core Components",
        "     1.6 Project Profile",
        "     1.7 Assumptions and Constraints",
        "     1.8 Advantages and Limitations",
        "2. Project Planning",
        "     2.1 Team Details and Roles",
        "     2.2 Proposed Timeline (Gantt Chart)",
        "3. Requirement Determination & Analysis",
        "     3.1 Requirement Determination",
        "     3.2 Targeted Users",
        "4. System Design",
        "     4.1 Use Case Diagram",
        "     4.2 Class Diagram",
        "     4.3 Interaction Diagram",
        "     4.4 Activity Diagram",
        "     4.5 Data Dictionary",
        "5. Development",
        "     5.1 Development Approach",
        "     5.2 Coding Standards",
        "     5.3 GitHub Repository Details",
        "     5.4 AI Tools / Libraries / APIs Used",
        "     5.5 Screenshots & Implementation Details",
        "6. Proposed Enhancements",
        "7. Conclusion",
        "8. Bibliography",
    ]
    for item in toc:
        p = doc.add_paragraph()
        para_fmt(p, after=3, align=WD_ALIGN_PARAGRAPH.LEFT)
        r = p.add_run(item)
        bold = not item.startswith(" ")
        set_run_font(r, size=12, bold=bold, color=NAVY if bold else DARK)

    doc.add_page_break()

    # 1
    add_heading_styled(doc, "1. Introduction", 1)
    add_body(doc,
        "This document describes the analysis, design, development and implementation of FlyEase, "
        "a web-based flight management and booking system prepared as an academic project for the "
        "Master of Computer Applications (Integrated) programme. It follows the prescribed departmental "
        "template: it records the business problem, requirements, UML design, data dictionary, construction "
        "approach, and proposed future work so that examiners, the internal guide and future maintainers "
        "can understand both the aviation domain and the software that was built.")
    add_body(doc,
        "Commercial aviation is an information-intensive industry. Airlines and travel desks must "
        "coordinate aircraft availability, airport slots, passenger manifests, seat inventory, fare classes, "
        "baggage rules, delays and safety maintenance in near real time. Passengers expect to search routes, "
        "choose seats, apply offers, complete web check-in and hold an electronic ticket without visiting a "
        "counter. FlyEase addresses this business by providing a single Laravel application with three "
        "workspaces: Customers book and manage trips; Hub Managers run day-of-operations (status, gates, "
        "manifests, baggage, alerts); Administrators own fleet, airports, staff, global fare multipliers, "
        "payments and audit history. Together these roles replace fragmented paper logs and siloed ticket "
        "terminals with one MySQL-backed operational picture.")

    add_heading_styled(doc, "1.1 Existing System", 2)
    add_body(doc,
        "In many training, regional or small-operator setups, flight booking and ground operations are still "
        "partly manual or split across disconnected tools. Typical processes are:")
    add_bullet(doc, "Engineering staff record airframe defects and hangar status in spreadsheets or paper job cards. Those records reach scheduling only after a delay.", "Maintenance: ")
    add_bullet(doc, "Travel desks issue tickets from a standalone counter system. Seat maps are not locked transactionally, so two agents can sell the same seat at peak load.", "Ticketing: ")
    add_bullet(doc, "Gate changes and delays are announced on local boards or public-address systems. Passengers who booked online are not notified inside the same system.", "Operations: ")
    add_bullet(doc, "Promotions, baggage allowances and class fares are calculated by staff using printed circulars rather than system settings.", "Commercial: ")
    add_body(doc,
        "The workflow below summarises how delayed, siloed inputs reach an operations hub and then produce "
        "poor scheduling and passenger inconvenience.")
    add_image_centered(doc, img_existing, 6.3)
    add_caption(doc, "Figure 1.1  Workflow of the existing manual / siloed system")

    add_heading_styled(doc, "1.2 Need for the New System", 2)
    add_body(doc,
        "The existing arrangement creates measurable business pain. Information latency means a grounded "
        "aircraft or a cancelled booking is not visible to the next process for hours. Static seat maps "
        "allow double allocation. There is no shared channel among fleet schedulers, hub operators and "
        "passengers. Pricing does not react to cabin class or administrator-defined multipliers. FlyEase "
        "is needed to centralise inventory, enforce role-based access, lock seats at booking time, apply "
        "coupons and wallet refunds consistently, and leave an IP-stamped audit trail for every sensitive action.")

    add_heading_styled(doc, "1.3 Objective of the New System", 2)
    add_body(doc, "The objectives below map directly to the challenges in Section 1.2:")
    add_bullet(doc, "Provide an interactive seat grid that marks occupied seats, supports connecting-flight seats, and prices First / Business / Economy using configurable multipliers.", "O1  Real-time seating and fares — ")
    add_bullet(doc, "Separate Customer, Manager and Admin workspaces with Laravel middleware so each role sees only authorised routes.", "O2  Role partitioning — ")
    add_bullet(doc, "Record booking, cancellation, settings and fleet changes in audit and activity logs for accountability.", "O3  Traceability — ")
    add_bullet(doc, "Allow name correction, seat swap, coupon application, cancellation with wallet credit, web check-in and e-ticket / PNR generation.", "O4  Self-service booking lifecycle — ")
    add_bullet(doc, "Give hub managers manifests, baggage registration, coupons, flight-board status, boarding and alerts; give admins fleet, airports, payments, reports and staff control.", "O5  Operations and fleet control — ")

    add_heading_styled(doc, "1.4 Problem Definition", 2)
    add_body(doc,
        "The problem is to design, implement and deploy a responsive web system whose scope covers: "
        "(1) fleet logistics — tail numbers, seat capacities by cabin, maintenance logs and grounding; "
        "(2) network and schedule — airports, flight numbers, gates, terminals, status (On Time, Delayed, Boarding); "
        "(3) commercial transactions — search (direct and connecting), seat selection, passenger KYC fields, "
        "coupons, wallet/payment records, PNR and ticket numbers; "
        "(4) airport operations — check-in, boarding, baggage issues, manifests and passenger notifications; "
        "(5) administration — manager accounts, permissions, global settings and audit. "
        "Out of scope for this release are live IATA GDS connectivity, multi-currency card acquiring, and native mobile apps.")

    add_heading_styled(doc, "1.5 Core Components", 2)
    add_body(doc, "The problem is decomposed into modules that each serve one or more objectives:")
    add_bullet(doc, "AuthController, User model, hashed passwords, session login. Serves O2.", "Authentication module — ")
    add_bullet(doc, "UserController: search, direct and connecting seat maps, passenger form, processBooking / processConnectingBooking, coupons, wallet, history, profile, check-in, tickets. Serves O1, O4.", "Customer booking module — ")
    add_bullet(doc, "ManagerController: dashboard, flight board, manifests, coupons, baggage, check-in/board, bookings, alerts, reports, profile, activity log. Serves O5.", "Hub operations module — ")
    add_bullet(doc, "AdminController: aircraft, airports, flights, maintenance, managers, customers, bookings, payments/refunds, reports export, notifications, global settings, audit. Serves O3, O5.", "Fleet & command-centre module — ")
    add_bullet(doc, "Models Bookings, Flight, Aircraft, Airport, Coupon, Alert, Baggage, PaymentTransaction, Notification, AuditLog, GlobalSettings, ManagerActivity. Serves all objectives.", "Persistence module — ")

    add_heading_styled(doc, "1.6 Project Profile", 2)
    make_table(doc,
               ["Attribute", "Details"],
               [
                   ["Project Name", "FlyEase"],
                   ["Project Type", "Web-based Flight Management and Booking System"],
                   ["Development Platform", "PHP 8.2+ / Laravel 12 Framework"],
                   ["Database", "MySQL (Eloquent ORM)"],
                   ["Team Size", "1 student (individual project)"],
                   ["Duration", "6 months (academic term)"],
                   ["Target Users", "Customers, Airport Hub Managers, System Administrators"],
                   ["Frontend Technologies", "Blade, HTML5, Tailwind CSS, Vanilla JavaScript, Vite"],
                   ["Backend Technologies", "Laravel MVC, Eloquent, middleware (auth, admin, manager)"],
                   ["Deployment", "Windows Apache (XAMPP) for development; Linux server for production"],
               ])

    add_heading_styled(doc, "1.7 Assumptions and Constraints", 2)
    add_body(doc, "Assumptions:")
    add_bullet(doc, "End-user browsers support modern CSS Grid / Flexbox required by the seat map.")
    add_bullet(doc, "Managers have network access when updating gates, terminals and boarding status.")
    add_bullet(doc, "Default cabin layout is modelled as a six-abreast grid derived from aircraft capacity.")
    add_body(doc, "Constraints:")
    add_bullet(doc, "Cancellations are allowed only for future (not departed) flights.")
    add_bullet(doc, "Class fares are bound to global multipliers (default First ×5.0, Business ×2.5, Economy ×1.0).")
    add_bullet(doc, "Refunds credit the in-app wallet rather than an external card scheme.")
    add_bullet(doc, "The application is deployed as a campus / XAMPP web app, not as a certified airline PSS.")

    add_heading_styled(doc, "1.8 Advantages and Limitations", 2)
    add_body(doc, "Advantages:")
    add_bullet(doc, "One codebase serves passenger, hub and HQ roles with clear URL prefixes and middleware.")
    add_bullet(doc, "Dynamic row-based pricing, coupons, connecting itineraries, PNR/tickets and web check-in.")
    add_bullet(doc, "Audit and manager activity logs support academic demonstration of accountability.")
    add_body(doc, "Limitations:")
    add_bullet(doc, "Wallet / simulated payment methods; no live Stripe or UPI acquiring.")
    add_bullet(doc, "Seat maps are schematic grids, not certified OEM cabin SVGs.")
    add_bullet(doc, "No independent mobile application; responsive web only.")

    # 2
    add_heading_styled(doc, "2. Project Planning", 1)
    add_heading_styled(doc, "2.1 Team Details and Roles", 2)
    add_body(doc,
        "FlyEase was designed and implemented as an individual academic project. The candidate performed "
        "all template roles (frontend, backend, database design, UI/UX, testing and documentation).")
    make_table(doc,
               ["Name of the Student", "Role of the Student", "Primary responsibilities"],
               [
                   ["Janvi Akbari", "Backend developer", "Controllers, middleware, booking engine, coupons, refunds, connecting flights"],
                   ["Janvi Akbari", "Database designer", "Migrations, Eloquent relations, seed data for airports and connecting routes"],
                   ["Janvi Akbari", "Frontend / UI-UX designer", "Blade layouts (user, manager, admin), seat map, landing page, tickets"],
                   ["Janvi Akbari", "Tester", "Route checks, role isolation, coupon/refund edge cases"],
                   ["Janvi Akbari", "Documentation lead", "This report, diagrams, data dictionary"],
               ])

    add_heading_styled(doc, "2.2 Proposed Timeline (Gantt Chart)", 2)
    add_body(doc,
        "Planning covered requirement analysis, system design, construction, testing, documentation and "
        "final presentation across a six-month window (March–September 2026). The Gantt chart shows "
        "overlapping design and development typical of an Agile academic project.")
    add_image_centered(doc, img_gantt, 6.4)
    add_caption(doc, "Figure 2.1  Proposed development timeline")
    make_table(doc,
               ["Major activity", "Planned start", "Planned end"],
               [
                   ["Requirement gathering & interviews", "01 Mar 2026", "20 Mar 2026"],
                   ["SRS / this documentation draft", "21 Mar 2026", "05 Apr 2026"],
                   ["Database design & migrations", "06 Apr 2026", "20 Apr 2026"],
                   ["UML (use case, class, sequence, activity)", "21 Apr 2026", "05 May 2026"],
                   ["Auth, roles, admin CRUD", "06 May 2026", "15 Jun 2026"],
                   ["Customer booking, seats, coupons, wallet", "16 Jun 2026", "20 Jul 2026"],
                   ["Manager ops, check-in, connecting flights", "21 Jul 2026", "10 Aug 2026"],
                   ["Testing, bug-fix, XAMPP deployment", "11 Aug 2026", "10 Sep 2026"],
                   ["Final report and presentation", "11 Sep 2026", "15 Sep 2026"],
               ])

    # 3
    add_heading_styled(doc, "3. Requirement Determination & Analysis", 1)
    add_heading_styled(doc, "3.1 Requirement Determination", 2)
    add_body(doc,
        "Requirements were gathered by combining several determination techniques rather than a single interview:")
    add_bullet(doc, "Discussed typical hub-manager needs (gate changes, manifests, delay alerts) with the internal academic scenario.", "Stakeholder discussion — ")
    add_bullet(doc, "Studied public airline booking flows (search → fare → seats → passenger → pay → ticket) and boarding rules.", "Document / website analysis — ")
    add_bullet(doc, "Walked through a paper-based check-in and baggage desk to map web check-in and baggage modules.", "Observation — ")
    add_bullet(doc, "Iterated screens with the Laravel prototype (Agile feedback on seat map and admin fleet forms).", "Prototype review — ")

    add_body(doc, "Functional requirements:")
    add_bullet(doc, "Customer registration and login; Manager and Admin accounts with user_type 2 and 3.", "FR-01 Authentication — ")
    add_bullet(doc, "Search by origin/destination; list direct and connecting options; interactive seats; passenger details (name, email, DOB, gender, nationality, passport).", "FR-02 Booking — ")
    add_bullet(doc, "Validate coupon code, expiry, usage limit; apply percentage off; wallet debit/credit; payment_transactions row.", "FR-03 Pricing — ")
    add_bullet(doc, "PNR and ticket number; view/print ticket; web check-in; cancel with fee; name change; seat swap.", "FR-04 After-sales — ")
    add_bullet(doc, "Flight board, status/gate/terminal, confirm/cancel bookings, check-in/undo/board, baggage register/issue, coupons, alerts, reports.", "FR-05 Manager ops — ")
    add_bullet(doc, "CRUD for aircraft, airports, flights, maintenance; staff and customer status; payments refund/status; reports export; settings multipliers; audit log.", "FR-06 Admin — ")
    add_bullet(doc, "In-app notifications with mark-read / mark-all-read for each role.", "FR-07 Notifications — ")

    add_body(doc, "Non-functional requirements:")
    add_bullet(doc, "Interactive pages should respond within about two seconds on the local XAMPP stack.", "NFR-01 Performance — ")
    add_bullet(doc, "Customers must not reach /admin-* or /manager-* URIs; passwords stored with Laravel hashed casts (bcrypt).", "NFR-02 Security — ")
    add_bullet(doc, "Seat assignment must not double-book the same seat on the same flight.", "NFR-03 Integrity — ")
    add_bullet(doc, "Layouts remain usable on laptop and typical mobile widths (Tailwind responsive utilities).", "NFR-04 Usability — ")
    add_bullet(doc, "MVC structure and PSR-12 style so another student can maintain the code.", "NFR-05 Maintainability — ")

    add_heading_styled(doc, "3.2 Targeted Users", 2)
    make_table(doc,
               ["User Type", "Role", "Responsibilities"],
               [
                   ["Customer (user_type = 1)", "Primary traveller", "Register, search, book direct/connecting flights, seats, coupons, wallet, tickets, profile, web check-in, notifications, cancel/modify"],
                   ["Hub Manager (user_type = 2)", "Airport / station operator", "Flight board, manifests, check-in & boarding, baggage, coupons, alerts, booking desk, reports, own profile"],
                   ["Administrator (user_type = 3)", "System / airline HQ admin", "Fleet, airports, schedules, maintenance, managers & permissions, customers, payments, reports, global settings, audit"],
               ])

    # 4
    add_heading_styled(doc, "4. System Design", 1)
    add_heading_styled(doc, "4.1 Use Case Diagram", 2)
    add_body(doc,
        "A use case diagram shows actors outside the system boundary and the valued services they invoke. "
        "FlyEase has three actors. Each use case is reachable from at least one actor and returns a result "
        "the actor cares about (a ticket, an updated gate, a new aircraft record, and so on).")
    add_image_centered(doc, img_uc, 6.4)
    add_caption(doc, "Figure 4.1  Use case diagram")

    add_heading_styled(doc, "4.2 Class Diagram", 2)
    add_body(doc,
        "The class diagram summarises Eloquent models: attributes stored in MySQL and key operations implemented "
        "on controllers. Relationships are one-to-many from User and Flight to Bookings, from Aircraft to Flight "
        "and MaintenanceLog, and from Airport to Flight (departure and arrival).")
    add_image_centered(doc, img_class, 6.4)
    add_caption(doc, "Figure 4.2  Class diagram")

    add_heading_styled(doc, "4.3 Interaction Diagram", 2)
    add_body(doc,
        "The sequence diagram traces one primary scenario: a customer searches, selects seats, optionally applies "
        "a coupon, submits passenger data, and receives a confirmed PNR. Objects are the browser/Blade view, "
        "UserController and the database. Complex work (fare × class multiplier, connecting two legs) is kept "
        "inside the controller methods processBooking and processConnectingBooking.")
    add_image_centered(doc, img_seq, 6.4)
    add_caption(doc, "Figure 4.3  Sequence diagram for booking")

    add_heading_styled(doc, "4.4 Activity Diagram", 2)
    add_body(doc,
        "The activity diagram shows control flow and decision nodes (routes found? coupon applied? cabin class) "
        "at a consistent level: business steps, not individual PHP lines.")
    add_image_centered(doc, img_act, 5.6)
    add_caption(doc, "Figure 4.4  Activity diagram for booking")

    add_heading_styled(doc, "4.5 Data Dictionary", 2)
    add_body(doc,
        "The data dictionary lists the principal tables created by Laravel migrations under database/migrations. "
        "Sizes follow Laravel string() (VARCHAR 255) and decimal() defaults unless noted.")

    add_heading_styled(doc, "Table: users", 3)
    make_table(doc, ["Column", "Data Type", "Size / Key", "Description", "Example"], [
        ["id", "BIGINT", "PK, AI", "User identifier", "7"],
        ["name", "VARCHAR", "255, NOT NULL", "Full name", "Janvi Akbari"],
        ["email", "VARCHAR", "255, UNIQUE", "Login email", "janvi@email.com"],
        ["password", "VARCHAR", "255", "Hashed password", "$2y$12$…"],
        ["contact", "VARCHAR", "255, NULL", "Mobile number", "+91 9988776655"],
        ["passport_number", "VARCHAR", "255, NULL", "Travel document", "A9876543"],
        ["dob / gender / nationality", "DATE / VARCHAR", "NULL", "Profile KYC", "2004-05-12 / F / IN"],
        ["hub", "VARCHAR", "255, NULL", "Manager operating hub", "Mumbai Hub"],
        ["user_type", "VARCHAR", "default 1", "1 Customer, 2 Manager, 3 Admin", "1"],
        ["status", "VARCHAR", "default Active", "Account flag", "Active"],
        ["permissions", "TEXT", "NULL", "Manager permission JSON/text", "bookings,checkin"],
        ["credits", "DECIMAL", "10,2", "Wallet balance", "7500.00"],
        ["refund_balance", "DECIMAL", "10,2", "Last refund amount", "2400.00"],
        ["created_at / updated_at", "TIMESTAMP", "NULL", "Audit timestamps", "2026-08-13 14:00:00"],
    ])

    add_heading_styled(doc, "Table: aircraft", 3)
    make_table(doc, ["Column", "Data Type", "Size / Key", "Description", "Example"], [
        ["id", "BIGINT", "PK", "Aircraft key", "3"],
        ["tail_id", "VARCHAR", "UNIQUE", "Registration", "VT-FLX"],
        ["airline_name", "VARCHAR", "NULL", "Operator brand", "FlyEase Logistics"],
        ["model", "VARCHAR", "NOT NULL", "Type", "Boeing 737-800"],
        ["capacity", "INT", "NOT NULL", "Total seats", "180"],
        ["economy_seats / business_seats / first_seats", "INT", "defaults 150/20/12", "Cabin split", "150 / 20 / 12"],
        ["status", "VARCHAR", "default", "Active / Maintenance / Grounded", "Active"],
    ])

    add_heading_styled(doc, "Table: airport", 3)
    make_table(doc, ["Column", "Data Type", "Size / Key", "Description", "Example"], [
        ["id", "BIGINT", "PK", "Airport key", "1"],
        ["icao_code", "VARCHAR", "UNIQUE", "ICAO code", "VABB"],
        ["name", "VARCHAR", "NOT NULL", "Airport name", "Chhatrapati Shivaji Maharaj Intl"],
        ["city / country / region", "VARCHAR", "", "Geography", "Mumbai / India / West"],
        ["hub_type", "VARCHAR", "default Regional Hub", "Hub class", "International Hub"],
        ["terminals / daily_flights", "INT", "defaults", "Infrastructure stats", "2 / 45"],
        ["timezone / status", "VARCHAR", "UTC / Active", "Ops flags", "Asia/Kolkata / Active"],
    ])

    add_heading_styled(doc, "Table: flight", 3)
    make_table(doc, ["Column", "Data Type", "Size / Key", "Description", "Example"], [
        ["id", "BIGINT", "PK", "Schedule key", "104"],
        ["flight_number", "VARCHAR", "UNIQUE", "Callsign", "FE-202"],
        ["aircraft_id", "BIGINT", "FK → aircraft", "Operating tail", "3"],
        ["departure_airport_id", "BIGINT", "FK → airport", "Origin", "1"],
        ["arrival_airport_id", "BIGINT", "FK → airport", "Destination", "2"],
        ["departure_time / arrival_time", "DATETIME", "NOT NULL", "Block times", "2026-08-16 08:30"],
        ["price", "DECIMAL", "10,2", "Base fare", "4500.00"],
        ["gate / terminal", "VARCHAR", "NULL", "Airport position", "G-12 / T2"],
        ["status", "VARCHAR", "default On Time", "On Time / Delayed / Boarding", "Delayed"],
    ])

    add_heading_styled(doc, "Table: bookings", 3)
    make_table(doc, ["Column", "Data Type", "Size / Key", "Description", "Example"], [
        ["id", "BIGINT", "PK", "Booking key", "4001"],
        ["flight_id", "BIGINT", "FK → flight", "First (or only) leg", "104"],
        ["is_connecting", "BOOLEAN", "default 0", "Two-leg itinerary", "1"],
        ["second_flight_id", "BIGINT", "NULL", "Second leg", "205"],
        ["layover_airport_id / layover_duration", "BIGINT / VARCHAR", "NULL", "Connection", "3 / 01:40"],
        ["user_id", "BIGINT", "FK → users", "Purchaser", "7"],
        ["passenger_name / email", "VARCHAR", "NOT NULL", "Traveller", "Janvi Akbari"],
        ["dob, gender, nationality, passport_number", "mixed", "NULL", "Passenger KYC", "IN / A9876543"],
        ["seat_number / second_seat_number", "VARCHAR", "", "Cabin seats", "12-A / 08-C"],
        ["price_paid, leg1_fare, leg2_fare, taxes_amount, service_fee", "DECIMAL", "10,2", "Fare breakdown", "22500.00"],
        ["pnr_code", "VARCHAR", "UNIQUE", "Record locator", "FLY-8D9A"],
        ["ticket_number", "VARCHAR", "", "Ticket id", "TK-345892"],
        ["class", "VARCHAR", "default Economy", "First / Business / Economy", "Business"],
        ["boarding_status", "VARCHAR", "default Awaiting", "Awaiting / Boarded / Cancelled", "Awaiting"],
    ])

    add_heading_styled(doc, "Table: coupons", 3)
    make_table(doc, ["Column", "Data Type", "Size / Key", "Description", "Example"], [
        ["id", "BIGINT", "PK", "Promo key", "2"],
        ["code", "VARCHAR", "UNIQUE", "Public code", "FLYHIGH20"],
        ["discount_percentage", "INT", "NOT NULL", "Percent off", "20"],
        ["expiry_date", "DATE", "NOT NULL", "Valid until", "2026-12-31"],
        ["usage_limit / used_count", "INT", "100 / 0", "Redemption cap", "100 / 34"],
        ["is_active", "TINYINT", "1", "Toggle", "1"],
    ])

    add_heading_styled(doc, "Table: payment_transactions", 3)
    make_table(doc, ["Column", "Data Type", "Size / Key", "Description", "Example"], [
        ["id", "BIGINT", "PK", "Payment key", "88"],
        ["booking_id", "BIGINT", "NULL", "Linked booking", "4001"],
        ["transaction_id", "VARCHAR", "UNIQUE", "Txn reference", "TXN-9F21"],
        ["amount", "DECIMAL", "10,2", "Charged amount", "18000.00"],
        ["payment_date", "DATETIME", "", "When paid", "2026-08-14 11:02"],
        ["payment_method", "VARCHAR", "default Wallet", "Wallet / other", "Wallet"],
        ["payment_status / refund_status", "VARCHAR", "Paid / None", "Lifecycle", "Paid / Partial"],
    ])

    add_heading_styled(doc, "Table: alerts / notifications / auditlog / globalsettings / baggage*", 3)
    make_table(doc, ["Table", "Purpose", "Important columns"], [
        ["alerts", "Manager flight-board messages", "flight_id, type, message, is_priority"],
        ["notifications", "In-app inbox", "type, title, message, is_read"],
        ["auditlog", "Admin/system audit", "actor, action_category, description, ip_address"],
        ["manager_activities", "Hub operator trail", "manager actions on bookings/flights"],
        ["globalsettings", "Key-value config", "setting_key, setting_value (e.g. multiplier_business=2.5)"],
        ["baggage / baggage_policies", "Bags & class allowances", "weights, excess_fee_per_kg, issue flags"],
        ["maintenance_logs", "Engineering", "aircraft_id, issue, urgency, cost, dates, log_status"],
    ])

    # 5
    add_heading_styled(doc, "5. Development", 1)
    add_heading_styled(doc, "5.1 Development Approach", 2)
    add_body(doc,
        "Construction followed an Agile approach with roughly two-week sprints, parallel Blade UI and "
        "controller work, and Git for version control. Daily informal stand-ups were replaced by a personal "
        "task list (database first, then auth, then booking, then operations).")
    add_bullet(doc, "Migrations and Eloquent models (users, aircraft, airport, flight, bookings, settings).")
    add_bullet(doc, "Auth, user_type redirects, admin and manager middleware.")
    add_bullet(doc, "Admin CRUD for fleet, airports, flights, maintenance.")
    add_bullet(doc, "Customer search, seat map, coupons, wallet, tickets.")
    add_bullet(doc, "Manager board, manifests, baggage, alerts, reports.")
    add_bullet(doc, "Connecting flights, profile notifications, web check-in, payments module.")
    add_bullet(doc, "Regression of role URLs, coupon limits, refund rules, documentation.")

    add_heading_styled(doc, "5.2 Coding Standards", 2)
    add_body(doc, "The project adopts Laravel / PSR conventions:")
    make_table(doc, ["Element", "Convention", "Example in FlyEase"], [
        ["Classes", "PascalCase", "UserController, Bookings, AdminController"],
        ["Methods", "camelCase (PSR-12)", "processBooking(), searchFlights(), loginProcess()"],
        ["Variables", "camelCase", "$finalPrice, $availableCoupons"],
        ["Constants / env", "UPPER_CASE", "APP_KEY, DB_DATABASE"],
        ["Tables", "Laravel default / domain names", "users, bookings, flight, aircraft"],
        ["Views", "dot / folder Blade names", "User.dashboard, Manager.manifest"],
        ["Indentation", "4 spaces", "PSR-12"],
        ["Architecture", "MVC + middleware", "routes/web.php → Controllers → Models → Blade"],
    ])
    add_bullet(doc, "Keep methods focused (single HTTP action per controller method where practical).")
    add_bullet(doc, "Reuse Layouts/user.blade.php, Layouts/manager.blade.php, Layouts/admin.blade.php.")
    add_bullet(doc, "Comment non-obvious fare and connecting-flight logic.")
    add_bullet(doc, "CSRF on POST forms; Auth and role middleware on private routes.")

    add_heading_styled(doc, "5.3 GitHub Repository Details", 2)
    add_body(doc,
        "Source code is maintained as the FlyEase Laravel project (local path C:\\xampp\\htdocs\\FlyEase). "
        "Git was used to snapshot features (bookings, admin-ops, auth, connecting flights). A typical layout is:")
    add_bullet(doc, "Stable snapshot for demonstration and this report.", "main / master — ")
    add_bullet(doc, "Isolated work for seat maps, manager check-in, connecting legs.", "feature/* branches — ")
    add_bullet(doc, "Commit messages describe why a change exists (e.g. connecting-flight fields on bookings).", "Collaboration — ")
    add_body(doc,
        "Repository name: FlyEase. If a public GitHub remote is attached, place the HTTPS URL here "
        "(https://github.com/<username>/FlyEase). The tree includes app/Http/Controllers, app/Models, "
        "resources/views, database/migrations, routes/web.php and public assets.")

    add_heading_styled(doc, "5.4 AI Tools / Libraries / APIs Used", 2)
    make_table(doc, ["Name", "Type", "Purpose in FlyEase"], [
        ["Cursor / large language models", "AI assistant", "Controller refactoring, Blade layout help, this documentation draft"],
        ["Laravel Framework 12", "PHP framework", "Routing, Eloquent, hashing, sessions, Blade"],
        ["Tailwind CSS (CDN / Vite)", "CSS library", "Responsive airline-style UI"],
        ["Bootstrap Icons", "Icon set", "Navigation and status glyphs on the marketing home page"],
        ["Faker (dev)", "Library", "Synthetic names and sample data while testing"],
        ["Composer / npm", "Package managers", "PHP and frontend dependency install"],
    ])
    add_body(doc,
        "No TensorFlow, OpenAI production API, or computer-vision service is required at runtime. "
        "AI assistance was limited to development productivity and documentation, not passenger decisioning.")

    add_heading_styled(doc, "5.5 Screenshots & Implementation Details", 2)
    add_body(doc,
        "The figures below are schematic representations of the implemented Blade screens (the live site "
        "runs under XAMPP at the FlyEase public URL). Replace them with captured browser screenshots "
        "before final hard-copy submission if the examiner requires photographs of the running system.")

    add_heading_styled(doc, "Screenshot 1: Login screen", 3)
    add_image_centered(doc, img_login, 5.8)
    add_caption(doc, "Figure 5.1  Login and role separation")
    add_body(doc,
        "Description: Users submit email and password. AuthController::loginProcess calls Auth::attempt. "
        "user_type 1, 2 or 3 redirects to /user-dashboard, /manager-dashboard or /admin-dashboard.")
    add_bullet(doc, "Password compared via hashed cast (bcrypt), not plain text.")
    add_bullet(doc, "Failed login returns to home/login with an error flash.")
    add_bullet(doc, "GET /logout invalidates the session and regenerates the CSRF token.")

    add_heading_styled(doc, "Screenshot 2: Customer dashboard", 3)
    add_image_centered(doc, img_dash, 5.8)
    add_caption(doc, "Figure 5.2  Customer workspace")
    add_body(doc,
        "Description: After login the customer sees trip shortcuts, wallet context and navigation to search, "
        "history, profile, notifications and check-in (routes named User.dashboard, user.book, user.history).")
    add_bullet(doc, "Auth middleware wraps all customer routes.")
    add_bullet(doc, "Profile update and change-password POSTs are dedicated routes.")

    add_heading_styled(doc, "Screenshot 3: Seat selection (core booking)", 3)
    add_image_centered(doc, img_seat, 5.8)
    add_caption(doc, "Figure 5.3  Dynamic seat map")
    add_body(doc,
        "Description: booking.seats and booking.connectingSeats render a grid. Occupied seats come from "
        "existing Bookings rows. Class is inferred from row index; GlobalSettings multipliers compute fare. "
        "Coupons post to user.applyCoupon.")
    add_bullet(doc, "Connecting itineraries collect a seat on each leg.")
    add_bullet(doc, "processBooking writes PNR, ticket number, price_paid and optional payment_transactions.")
    add_bullet(doc, "Form validation on passenger name, email and KYC fields.")

    add_heading_styled(doc, "Screenshot 4: Manager flight board", 3)
    add_image_centered(doc, img_mgr, 5.8)
    add_caption(doc, "Figure 5.4  Hub operations")
    add_body(doc,
        "Description: manager middleware protects operations, manifests, coupons, baggage, check-in and alerts. "
        "Managers update status, terminal, register bags, confirm/cancel bookings and broadcast messages.")
    add_bullet(doc, "CSRF-protected POSTs for status, coupons and alerts.")
    add_bullet(doc, "Check-in search by PNR/name; perform, undo and board actions.")
    add_bullet(doc, "Activity log stores operator actions.")

    add_heading_styled(doc, "Screenshot 5: Admin command centre", 3)
    add_image_centered(doc, img_admin, 5.8)
    add_caption(doc, "Figure 5.5  Administration")
    add_body(doc,
        "Description: Administrators maintain aircraft, airports, flights, maintenance, staff, customers, "
        "payments (refund/status), reports export and global multipliers. AuditLog stores actor, category, "
        "description and IP.")
    add_bullet(doc, "CRUD with validation on tail_id, ICAO, flight_number uniqueness.")
    add_bullet(doc, "Toggle manager/customer status; save manager permissions.")
    add_bullet(doc, "Admin can also run a booking terminal (admin-book/*) for assisted sales.")

    # 6
    add_heading_styled(doc, "6. Proposed Enhancements", 1)
    add_body(doc, "The following items are intentionally left for later releases:")
    add_bullet(doc, "Native Android/iOS apps wrapping the same Laravel APIs.", "Mobile application — ")
    add_bullet(doc, "SVG cabins per aircraft type instead of a generic 6-abreast CSS grid.", "Cabin layouts — ")
    add_bullet(doc, "Stripe / Razorpay / UPI acquiring instead of wallet simulation.", "Payments — ")
    add_bullet(doc, "Twilio or SMS gateway for delay and boarding messages.", "Alerts — ")
    add_bullet(doc, "Demand-based fare suggestion using historical load factors.", "AI pricing — ")
    add_bullet(doc, "Richer BI dashboards and scheduled MySQL backups.", "Analytics & DR — ")
    add_bullet(doc, "IATA/GDS or partner airline connectivity for true interline stock.", "Industry integration — ")

    # 7
    add_heading_styled(doc, "7. Conclusion", 1)
    add_body(doc,
        "FlyEase delivers a working web application that covers the passenger journey (search, seats, "
        "connecting flights, pay/wallet, PNR, ticket, check-in, modify/cancel) and the airline journey "
        "(fleet, schedule, hub board, baggage, alerts, payments, audit). Deliverables include the Laravel "
        "codebase, MySQL schema, three role-specific Blade workspaces, and this documentation.")
    add_body(doc,
        "Lessons learned include the value of Eloquent relations for airport–flight–booking joins, the need "
        "to lock seat inventory at write time, and the clarity that middleware gives compared with scattering "
        "user_type checks in every view. Challenges included connecting-itinerary data (two flights, two seats, "
        "layover metadata) and keeping fare logic consistent across coupons, class multipliers and refunds; "
        "these were solved with dedicated migrations and controller methods rather than overloading a single "
        "bookings row without extra columns.")
    add_body(doc,
        "The system already improves on the manual baseline by removing seat double-sale in the application "
        "layer, publishing delays in-app, and leaving an audit trail. Recommended next steps are live payments, "
        "SMS, and certified cabin maps as listed in Chapter 6. Overall, the project shows that a student-scale "
        "MVC stack can model a realistic slice of airline operations while remaining explainable in an MCA viva.")

    # 8
    add_heading_styled(doc, "8. Bibliography", 1)
    refs = [
        '[1] Taylor Otwell, “Laravel Documentation (v12.x)”, https://laravel.com/docs, accessed October 2026.',
        '[2] PHP Group, “PHP Manual”, https://www.php.net/docs.php, accessed October 2026.',
        '[3] Luke Welling and Laura Thomson, PHP and MySQL Web Development, Developer’s Library, 2016.',
        '[4] Robin Nixon, Learning PHP, MySQL & JavaScript, O’Reilly Media, 5th edition, 2018.',
        '[5] Tailwind Labs, “Tailwind CSS Documentation”, https://tailwindcss.com/docs, accessed October 2026.',
        '[6] ICAO, “Airport codes and documentation (ICAO Doc 7910)”, International Civil Aviation Organization.',
        '[7] IATA, “Passenger services and fare class concepts”, International Air Transport Association publications.',
        '[8]  PHP-FIG, “PSR-12: Extended Coding Style”, https://www.php-fig.org/psr/psr-12/.',
        '[9] Oracle / MySQL, “MySQL 8 Reference Manual”, https://dev.mysql.com/doc/.',
        '[10] Department of Computer Applications, Documentation Template (internal), Academic Year 2025–2026.',
    ]
    for ref in refs:
        p = doc.add_paragraph()
        para_fmt(p, after=6, align=WD_ALIGN_PARAGRAPH.LEFT)
        r = p.add_run(ref)
        set_run_font(r, size=12, color=DARK)

    desktop = os.path.join(os.path.expanduser("~"), "OneDrive", "Desktop", "FlyEase_Project_Documentation.docx")
    local = os.path.join(OUT_DIR, "FlyEase_Project_Documentation.docx")
    for path in (local, desktop):
        try:
            doc.save(path)
            print("SAVED", path)
        except Exception as e:
            print("FAIL", path, e)


if __name__ == "__main__":
    build()
