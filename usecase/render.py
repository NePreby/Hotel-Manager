#!/usr/bin/env python3
"""Render .puml files to PNG via the public PlantUML server.

Usage: python3 render.py [file1.puml file2.puml ...]  (default: all *.puml here)
Output: same basename with .png next to the source.
No Java needed. Requires network access to www.plantuml.com.
"""
import sys, zlib, urllib.request
from pathlib import Path

ALPHABET = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz-_"

def plantuml_encode(text: str) -> str:
    comp = zlib.compressobj(9, zlib.DEFLATED, -15)
    data = comp.compress(text.encode("utf-8")) + comp.flush()
    out = []
    for i in range(0, len(data), 3):
        chunk = data[i:i + 3]
        b = chunk + b"\x00" * (3 - len(chunk))
        n = (b[0] << 16) | (b[1] << 8) | b[2]
        chars = [ALPHABET[(n >> 18) & 63], ALPHABET[(n >> 12) & 63],
                 ALPHABET[(n >> 6) & 63], ALPHABET[n & 63]]
        out.extend(chars[:len(chunk) + 1])
    return "".join(out)

def render(puml_path: Path) -> Path:
    code = plantuml_encode(puml_path.read_text(encoding="utf-8"))
    url = f"https://www.plantuml.com/plantuml/png/{code}"
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
    out_path = puml_path.with_suffix(".png")
    last_exc = None
    for attempt in (1, 2, 3):
        try:
            with urllib.request.urlopen(req, timeout=180) as r:
                data = r.read()
            break
        except Exception as e:
            last_exc = e
            print(f"  retry {attempt}/3 after {type(e).__name__}: {e}", file=sys.stderr)
    else:
        raise RuntimeError(f"{puml_path.name}: server unreachable after 3 tries: {last_exc}")
    if not data.startswith(b"\x89PNG"):
        raise RuntimeError(f"{puml_path.name}: server did not return a PNG ({len(data)} bytes)")
    out_path.write_bytes(data)
    return out_path

if __name__ == "__main__":
    files = [Path(a) for a in sys.argv[1:]] or sorted(Path(__file__).parent.glob("*.puml"))
    for f in files:
        out = render(f)
        print(f"OK {f.name} -> {out.name} ({out.stat().st_size} bytes)")
