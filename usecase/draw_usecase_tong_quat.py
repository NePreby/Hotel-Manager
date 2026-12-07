#!/usr/bin/env python3
"""Vẽ sơ đồ Use Case tổng quát — Hotel Manager — theo đúng bố cục file mẫu
(StarUML: actor người que, oval xanh, 2 cột UC, Đăng nhập + CSDL ở giữa).

Vẽ tay bằng SVG (đo chữ thật bằng PIL/DejaVu) để bố cục khớp mẫu 100%,
không phụ thuộc auto-layout của PlantUML.
Chạy: python3 draw_usecase_tong_quat.py  -> usecase-tong-quat.svg
Render PNG: chrome headless screenshot (xem hàm main).
"""
import math
from pathlib import Path
from PIL import ImageFont

FONT = "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"
FONT_SIZE = 14
OVAL_H = 38
PITCH = 78
TOP_Y = 100

LEFT_COL_X = 385
RIGHT_COL_X = 865
CENTER_X = 625
KH_X, KH_Y = 95, 465
LT_X, LT_Y = 1185, 420
AD_X, AD_Y = 1185, 570
LOGIN_Y = 465
CSDL_Y = 600

LEFT_UCS = [
    "Đăng ký", "Tìm kiếm", "Lọc phòng", "Xem chi tiết phòng", "Đặt phòng",
    "Xác minh CCCD", "Thanh toán VNPay", "Đánh giá sau lưu trú",
    "Theo dõi đơn đặt phòng", "Xem lịch sử đặt phòng",
]
RIGHT_UCS = [
    "Quản lý người dùng", "Quản lý phòng", "Quản lý loại phòng",
    "Quản lý khách sạn", "Quản lý đơn đặt phòng", "Quản lý Check-in/out",
    "Quản lý thanh toán", "Duyệt hồ sơ CCCD", "Kiểm duyệt đánh giá",
    "Báo cáo doanh thu",
]
# index trong RIGHT_UCS mà Lễ tân được làm (Quản trị viên làm tất cả 10)
LT_IDX = {1, 4, 5, 7}

W, H = 1280, 920
RECT = (200, 30, 840, 800)  # x, y, w, h
OVAL_FILL = "#A9DCDF"
OVAL_STROKE = "#1F6F7A"


def text_w(s: str) -> float:
    f = ImageFont.truetype(FONT, FONT_SIZE)
    return f.getlength(s)


def oval_rx(label: str) -> float:
    return max(75, text_w(label) / 2 + 22)


def ellipse_point(cx, cy, rx, ry, px, py):
    """Điểm trên biên ellipse theo hướng từ tâm tới điểm (px, py)."""
    dx, dy = px - cx, py - cy
    if dx == 0 and dy == 0:
        return cx, cy
    t = 1.0 / math.sqrt((dx / rx) ** 2 + (dy / ry) ** 2)
    return cx + dx * t, cy + dy * t


def arrow_marker():
    return (
        '<defs><marker id="arr" markerWidth="9" markerHeight="9" '
        'refX="7" refY="4.5" orient="auto" markerUnits="strokeWidth">'
        '<path d="M0,0 L8,4.5 L0,9 Z" fill="#222"/></marker>'
        '<marker id="gen" markerWidth="14" markerHeight="14" '
        'refX="10" refY="7" orient="auto" markerUnits="strokeWidth">'
        '<path d="M1,1 L12,7 L1,13 Z" fill="white" stroke="#222" stroke-width="1.2"/>'
        "</marker></defs>"
    )


def line(x1, y1, x2, y2, arrow=True):
    m = ' marker-end="url(#arr)"' if arrow else ""
    return (f'<line x1="{x1:.1f}" y1="{y1:.1f}" x2="{x2:.1f}" y2="{y2:.1f}" '
            f'stroke="#222" stroke-width="1.2"{m}/>')


def stick_figure(cx, top_y, label, label_dy=72):
    """Người que: đầu tròn r=9, thân 28, tay ngang, chân chéo. Nhãn dưới chân."""
    s = []
    s.append(f'<circle cx="{cx}" cy="{top_y + 9}" r="9" fill="white" stroke="#222" stroke-width="1.4"/>')
    s.append(f'<line x1="{cx}" y1="{top_y + 18}" x2="{cx}" y2="{top_y + 44}" stroke="#222" stroke-width="1.4"/>')
    s.append(f'<line x1="{cx - 13}" y1="{top_y + 28}" x2="{cx + 13}" y2="{top_y + 28}" stroke="#222" stroke-width="1.4"/>')
    s.append(f'<line x1="{cx}" y1="{top_y + 44}" x2="{cx - 11}" y2="{top_y + 62}" stroke="#222" stroke-width="1.4"/>')
    s.append(f'<line x1="{cx}" y1="{top_y + 44}" x2="{cx + 11}" y2="{top_y + 62}" stroke="#222" stroke-width="1.4"/>')
    s.append(f'<text x="{cx}" y="{top_y + label_dy}" text-anchor="middle" '
            f'font-family="DejaVu Sans" font-size="14" fill="#000">{label}</text>')
    return "".join(s)


def oval(cx, cy, label):
    rx = oval_rx(label)
    ry = OVAL_H / 2
    tw = text_w(label)
    # nếu chữ quá dài thì xuống 2 dòng
    if tw > 2 * rx - 30:
        words = label.split(" ")
        mid = len(words) // 2
        l1, l2 = " ".join(words[:mid]), " ".join(words[mid:])
        rx = max(oval_rx(l1), oval_rx(l2))
        return (f'<ellipse cx="{cx}" cy="{cy}" rx="{rx:.0f}" ry="{ry}" fill="{OVAL_FILL}" '
                f'stroke="{OVAL_STROKE}" stroke-width="1.2"/>'
                f'<text x="{cx}" y="{cy - 2}" text-anchor="middle" font-family="DejaVu Sans" '
                f'font-size="{FONT_SIZE}" fill="#000">{l1}</text>'
                f'<text x="{cx}" y="{cy + 13}" text-anchor="middle" font-family="DejaVu Sans" '
                f'font-size="{FONT_SIZE}" fill="#000">{l2}</text>'), rx
    return (f'<ellipse cx="{cx}" cy="{cy}" rx="{rx:.0f}" ry="{ry}" fill="{OVAL_FILL}" '
            f'stroke="{OVAL_STROKE}" stroke-width="1.2"/>'
            f'<text x="{cx}" y="{cy + 5}" text-anchor="middle" font-family="DejaVu Sans" '
            f'font-size="{FONT_SIZE}" fill="#000">{label}</text>'), rx


def build() -> str:
    p = []
    p.append(f'<svg xmlns="http://www.w3.org/2000/svg" width="{W}" height="{H}" viewBox="0 0 {W} {H}">')
    p.append(arrow_marker())
    p.append(f'<rect x="0" y="0" width="{W}" height="{H}" fill="white"/>')
    # khung hệ thống
    x, y, w, h = RECT
    p.append(f'<rect x="{x}" y="{y}" width="{w}" height="{h}" fill="none" stroke="#000" stroke-width="1.5"/>')
    p.append(f'<text x="{CENTER_X}" y="{y + 28}" text-anchor="middle" font-family="DejaVu Sans" '
            f'font-size="16" font-weight="bold" fill="#000">HỆ THỐNG HOTEL MANAGER</text>')

    left_pos, right_pos = [], []
    for i, label in enumerate(LEFT_UCS):
        cy = TOP_Y + i * PITCH
        s, rx = oval(LEFT_COL_X, cy, label)
        p.append(s)
        left_pos.append((LEFT_COL_X, cy, rx, OVAL_H / 2))
    for i, label in enumerate(RIGHT_UCS):
        cy = TOP_Y + i * PITCH
        s, rx = oval(RIGHT_COL_X, cy, label)
        p.append(s)
        right_pos.append((RIGHT_COL_X, cy, rx, OVAL_H / 2))

    # Đăng nhập (giữa) + CSDL (dưới Đăng nhập)
    login_label = "Đăng nhập"
    login_rx = oval_rx(login_label)
    login_ry = OVAL_H / 2
    s, _ = oval(CENTER_X, LOGIN_Y, login_label)
    p.append(s)

    # --- mũi tên ---
    # Khách hàng -> từng UC trái + Đăng nhập
    for (cx, cy, rx, ry) in left_pos:
        ex, ey = ellipse_point(cx, cy, rx, ry, KH_X, KH_Y)
        p.append(line(KH_X, KH_Y, ex, ey))
    ex, ey = ellipse_point(CENTER_X, LOGIN_Y, login_rx, login_ry, KH_X, KH_Y)
    p.append(line(KH_X, KH_Y, ex, ey))
    # Lễ tân -> 4 UC của mình; Quản trị viên -> tất cả 10 UC phải
    for i, (cx, cy, rx, ry) in enumerate(right_pos):
        if i in LT_IDX:
            ex, ey = ellipse_point(cx, cy, rx, ry, LT_X, LT_Y)
            p.append(line(LT_X, LT_Y, ex, ey))
        ex, ey = ellipse_point(cx, cy, rx, ry, AD_X, AD_Y)
        p.append(line(AD_X, AD_Y, ex, ey))
    # Lễ tân + Admin -> Đăng nhập
    for ax, ay in ((LT_X, LT_Y), (AD_X, AD_Y)):
        ex, ey = ellipse_point(CENTER_X, LOGIN_Y, login_rx, login_ry, ax, ay)
        p.append(line(ax, ay, ex, ey))
    # Đăng nhập -> CSDL (đường dọc xuống)
    p.append(line(CENTER_X, LOGIN_Y + login_ry, CENTER_X, CSDL_Y - 12))

    # --- actor (vẽ sau để nằm trên đầu mũi tên) ---
    p.append(stick_figure(KH_X - 0, KH_Y - 18, "Khách hàng"))
    p.append(stick_figure(LT_X - 0, LT_Y - 18, "Lễ tân"))
    p.append(stick_figure(AD_X - 0, AD_Y - 18, "Quản trị viên"))
    p.append(stick_figure(CENTER_X, CSDL_Y - 12, "CSDL"))
    p.append("</svg>")
    return "\n".join(p)


if __name__ == "__main__":
    out = Path(__file__).with_name("usecase-tong-quat.svg")
    out.write_text(build(), encoding="utf-8")
    print(f"Wrote {out} ({out.stat().st_size} bytes)")
