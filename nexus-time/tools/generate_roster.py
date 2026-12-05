"""Generator tag anggota NEXUS Time. Edit MEMBERS lalu jalankan:
    python tools/generate_roster.py
Hasil: assets/roster.svg"""
import math, os, random
MEMBERS = [  # (nama, github tanpa @ atau None, NIM, peran)
    ("[Nama Anggota 1]", "username1", "[NIM]", "PROJECT MANAGER"),
    ("[Nama Anggota 2]", "username2", "[NIM]", "BACK-END DEVELOPER"),
    ("[Nama Anggota 3]", None,        "[NIM]", "UI/UX DESIGNER"),
    ("[Nama Anggota 4]", "username4", "[NIM]", "QUALITY ASSURANCE"),
]
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "assets", "roster.svg")
ACC = ["#7fe3ff", "#3ddc97", "#ff7a7a", "#f2c879"]
MONO = "font-family=\"'Courier New', Consolas, monospace\" font-weight=\"bold\""
SANS = "font-family=\"'Helvetica Neue', Helvetica, Arial, sans-serif\""
def esc(t): return t.replace("&", "&amp;").replace("<", "&lt;")
def hand(cx, cy, a, L, w, c, dur):
    return (f'<g><animateTransform attributeName="transform" type="rotate" from="{a} {cx} {cy}" to="{a+360} {cx} {cy}" dur="{dur}s" repeatCount="indefinite"/>'
            f'<line x1="{cx}" y1="{cy}" x2="{cx}" y2="{cy-L}" stroke="{c}" stroke-width="{w}" stroke-linecap="round"/></g>')
def dial(cx, cy, r, c):
    s = f'<circle cx="{cx}" cy="{cy}" r="{r}" fill="#0a1220" stroke="{c}" stroke-width="3"/><circle cx="{cx}" cy="{cy}" r="{r-6}" fill="none" stroke="#2a3b57"/>'
    for i in range(60):
        a = math.radians(i*6); big = i % 5 == 0; r1 = r-(15 if big else 11)
        s += f'<line x1="{cx+r1*math.sin(a):.1f}" y1="{cy-r1*math.cos(a):.1f}" x2="{cx+(r-7)*math.sin(a):.1f}" y2="{cy-(r-7)*math.cos(a):.1f}" stroke="{c if big else "#4b6080"}" stroke-width="{2 if big else 1}"/>'
    return s + hand(cx, cy, 305, r*.42, 4, "#fff", 720) + hand(cx, cy, 60, r*.62, 3, "#fff", 60) + hand(cx, cy, 180, r*.7, 1.4, "#ff6b6b", 10) + f'<circle cx="{cx}" cy="{cy}" r="4" fill="{c}"/>'
def build():
    n = len(MEMBERS); cw, gap, H = 250, 20, 410
    W = n*cw + (n-1)*gap + 20; b = ""
    for i, (nama, gh, nim, peran) in enumerate(MEMBERS):
        c = ACC[i % 4]; x = 10 + i*(cw+gap); mx = x + cw/2; cb = ""
        cb += f'<path d="M{mx-30} 6 Q{mx} 40 {mx+30} 6" fill="none" stroke="#4b6080" stroke-width="2"/>'
        cb += f'<rect x="{x}" y="24" width="{cw}" height="{H-34}" rx="16" fill="#0f1a2e" stroke="#2a3b57" stroke-width="2"/>'
        cb += f'<rect x="{x}" y="24" width="{cw}" height="5" rx="2" fill="{c}"/><circle cx="{mx}" cy="46" r="8" fill="#0a1220" stroke="#4b6080" stroke-width="2"/>'
        cb += f'<text x="{mx}" y="78" text-anchor="middle" {MONO} font-size="10" fill="#6f86a8" letter-spacing="3">NEXUS TIME · UNIT RECORD</text>'
        cb += dial(mx, 150, 52, c)
        cb += f'<text x="{mx}" y="232" text-anchor="middle" {SANS} font-size="17" font-weight="bold" fill="#e8eef7">{esc(nama)}</text>'
        cb += f'<text x="{mx}" y="252" text-anchor="middle" {MONO} font-size="12" fill="{c}">{"@"+esc(gh) if gh else "NO USERNAME"}</text>'
        rows = [("SERIAL", f"NX-{i+1:02d}-{esc(nim)}"), ("PERAN", esc(peran))]
        for k, (a, v) in enumerate(rows):
            y = 280 + k*22
            cb += f'<text x="{x+20}" y="{y}" {MONO} font-size="10" fill="#6f86a8" letter-spacing="2">{a}</text><text x="{x+cw-20}" y="{y}" text-anchor="end" {MONO} font-size="11" fill="#e8eef7">{v}</text><line x1="{x+20}" y1="{y+6}" x2="{x+cw-20}" y2="{y+6}" stroke="#1d2b44"/>'
        cb += f'<text x="{x+20}" y="332" {MONO} font-size="10" fill="#6f86a8" letter-spacing="2">KONDISI</text>'
        for k in range(10): cb += f'<rect x="{x+82+k*11}" y="323" width="8" height="9" fill="{c}" opacity="0.9"><animate attributeName="opacity" values="0.25;1;0.25" dur="2.4s" begin="{k*0.18:.2f}s" repeatCount="indefinite"/></rect>'
        cb += f'<text x="{x+cw-20}" y="332" text-anchor="end" {MONO} font-size="10" fill="{c}">100</text>'
        random.seed(nama+nim); bx = x+34
        while bx < x+cw-34:
            w = random.choice([1, 1, 2, 3]); cb += f'<rect x="{bx}" y="352" width="{w}" height="30" fill="#8fa3bf"/>'; bx += w+random.choice([2, 3, 4])
        cb += f'<text x="{mx}" y="396" text-anchor="middle" {MONO} font-size="9" fill="#4b6080" letter-spacing="3">UNIT {i+1:02d} · VERIFIED</text>'
        cb += f'<rect y="350" width="2" height="34" fill="{c}"><animate attributeName="x" values="{x+30};{x+cw-32};{x+30}" dur="2.8s" begin="-{i*0.7:.1f}s" repeatCount="indefinite"/><animate attributeName="opacity" values="0.2;0.9;0.2" dur="2.8s" begin="-{i*0.7:.1f}s" repeatCount="indefinite"/></rect>'
        b += f'<g><animateTransform attributeName="transform" type="rotate" values="-1.6 {mx} 6;1.6 {mx} 6;-1.6 {mx} 6" dur="{4+i*0.6:.1f}s" begin="-{i*0.9:.1f}s" repeatCount="indefinite"/>{cb}</g>'
    open(OUT, "w").write(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" width="{W}" height="{H}">{b}</svg>')
    print("OK ->", os.path.abspath(OUT))
if __name__ == "__main__": build()
