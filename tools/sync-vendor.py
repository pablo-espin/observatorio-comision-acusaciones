"""Refresh the vendored WordPress styles and FEDe Semáforo front end used by publicacion.html.

The boletín body comes from fedecolombia.org already rendered as block HTML, so this site needs the
same CSS (and the plugin's index/popover script) that WordPress loads on a Semáforo page:

  vendor/fede-semaforo/semaforo.css, semaforo.js   copied verbatim from the FEDe Semáforo plugin source
  vendor/wordpress/wp-blocks.css                    core block styles from the live site's wp-includes,
                                                    plus the site's global styles (presets, layout,
                                                    typography), with page-level rules (body, h1-h6, a)
                                                    re-scoped to the boletín body (.fede-sem)

Run it after every FEDe Semáforo release, or when the site's global styles change:

  python tools/sync-vendor.py ["<path to fede-semaforo plugin folder>"]
"""

import json
import re
import shutil
import subprocess
import sys
from datetime import date
from pathlib import Path

REPO = Path(__file__).resolve().parent.parent
# Default: the plugin source next to this project, ../../Semáforo del Estado de Derecho/wordpress/fede-semaforo
PLUGIN = Path(sys.argv[1]) if len(sys.argv) > 1 else (
    REPO.parent.parent / "Semáforo del Estado de Derecho" / "wordpress" / "fede-semaforo")
SITE = "https://fedecolombia.org"

# Core blocks an editor can reasonably put in a boletín. Missing ones only lose their WordPress styling.
BLOCKS = ["paragraph", "heading", "list", "quote", "pullquote", "table", "image", "gallery", "group",
          "columns", "spacer", "separator", "footnotes", "buttons", "button", "details", "embed", "file",
          "media-text", "code", "preformatted", "verse", "cover", "video", "audio"]

# Global-style rules that would restyle the whole Observatorio page, and what they become instead.
SCOPE = ":where(.fede-sem)"


def get(url):
    # curl uses the operating system's certificate store, which stays current; Python's may not.
    r = subprocess.run(["curl", "-sSfL", "--max-time", "30", "-A", "observatorio-sync-vendor", url],
                       capture_output=True, check=True)
    return r.stdout.decode("utf-8")


def split_rules(css):
    """Top-level rules as (prelude, body) pairs; @-blocks keep their raw body."""
    out, i, n = [], 0, len(css)
    while i < n:
        start = css.find("{", i)
        if start < 0:
            break
        depth, j = 1, start + 1
        while j < n and depth:
            depth += {"{": 1, "}": -1}.get(css[j], 0)
            j += 1
        out.append((css[i:start].strip(), css[start + 1:j - 1]))
        i = j
    return out


ELEMENTS = re.compile(r"[a-z][a-z0-9]*(\s*,\s*[a-z][a-z0-9]*)*")


def scope_global(css, theme=False):
    """Keep block/preset rules as they are; re-scope page-level element rules to the boletín body.
    :is() keeps each rule's original specificity, so the cascade matches fedecolombia.org."""
    keep = []
    for prelude, body in split_rules(css):
        p = re.sub(r"/\*.*?\*/", "", prelude, flags=re.S).strip()
        if not p or p.startswith(".postid-") or p.startswith(".badge") or "wp-site-blocks" in p \
                or p == ":where(body)" or "wp-block-navigation" in p or p == ".more-link":
            continue
        if p == "body":
            body = re.sub(r"background-color:[^;]*;", "", body)  # the page keeps its own background
            keep.append(f"{SCOPE}{{{body}}}")
        elif ELEMENTS.fullmatch(p):
            keep.append(f"{SCOPE} :is({p}){{{body}}}")
        elif p.startswith("a:where") or p.startswith(":root :where(a:"):
            inner = p.replace(":root :where(", "", 1)[:-1] if p.startswith(":root") else p
            keep.append(f"{SCOPE} {inner}{{{body}}}")
        elif theme and p.startswith(":where("):
            keep.append(f"{SCOPE} {p}{{{body}}}")
        else:
            keep.append(f"{prelude}{{{body}}}")
    return "\n".join(keep)


def any_variation(css):
    """WordPress numbers block style variation classes per request (is-style-text-subtitle--3), and the REST
    output is numbered differently from the page these rules came from. Match any number instead."""
    rules = re.sub(r"\.(is-style-[a-z0-9-]+?)--\d+", r'[class*="\1--"]', css)
    seen, out = set(), []
    for prelude, body in split_rules(rules):
        if (prelude, body) not in seen:
            seen.add((prelude, body))
            out.append(f"{prelude}{{{body}}}")
    return "\n".join(out)


def main():
    stamp = date.today().isoformat()

    # 1. Plugin front end, verbatim
    version = re.search(r"Version:\s*([\d.]+)", (PLUGIN / "fede-semaforo.php").read_text("utf-8")).group(1)
    dest = REPO / "vendor" / "fede-semaforo"
    dest.mkdir(parents=True, exist_ok=True)
    for name in ("semaforo.css", "semaforo.js"):
        shutil.copyfile(PLUGIN / "assets" / name, dest / name)
    # semaforo.css points at img/ (the traffic-light graphics of the "Semáforo y posición" block)
    shutil.copytree(PLUGIN / "assets" / "img", dest / "img", dirs_exist_ok=True)
    (dest / "VERSION").write_text(f"FEDe Semáforo {version}, copied {stamp}\n", "utf-8")

    # 2. Core block styles + global styles from a live Semáforo page
    docs = json.loads(get(f"{SITE}/wp-json/wp/v2/doc?categories=6&per_page=1&_fields=link"))
    page = get(docs[0]["link"])
    glob = re.search(r'<style[^>]*id="global-styles-inline-css"[^>]*>(.*?)</style>', page, re.S).group(1)
    variations = re.search(r'<style[^>]*id="block-style-variation-styles-inline-css"[^>]*>(.*?)</style>', page, re.S)
    theme = re.search(r'<style[^>]*id="twentytwentyfive-style-inline-css"[^>]*>(.*?)</style>', page, re.S)

    parts = [f"/* Generated by tools/sync-vendor.py on {stamp} from {SITE}. Do not edit by hand. */",
             "/* ---- block-library common ---- */",
             get(f"{SITE}/wp-includes/css/dist/block-library/common.min.css")]
    for b in BLOCKS:
        try:
            parts += [f"/* ---- core/{b} ---- */", get(f"{SITE}/wp-includes/blocks/{b}/style.min.css")]
        except Exception as e:  # noqa: BLE001
            print(f"skip core/{b}: {e}")
    parts += ["/* ---- global styles (page-level rules scoped to .fede-sem) ---- */", scope_global(glob)]
    if variations:
        parts += ["/* ---- block style variations (any number) ---- */", any_variation(variations.group(1))]
    if theme:
        parts += ["/* ---- Twenty Twenty-Five theme (scoped to .fede-sem) ---- */",
                  scope_global(re.sub(r"/\*.*?\*/", "", theme.group(1), flags=re.S), theme=True)]
    out = REPO / "vendor" / "wordpress" / "wp-blocks.css"
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text("\n".join(re.sub(r"/\*# sourceURL=.*?\*/", "", p) for p in parts) + "\n", "utf-8")
    print(f"FEDe Semáforo {version} copied; {out.relative_to(REPO)} written")


if __name__ == "__main__":
    main()
