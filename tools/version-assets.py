"""Give every local CSS and JS file a version in its URL (styles.css?v=1a2b3c4d), so browsers fetch a changed file
at once instead of keeping their cached copy for up to 7 days (Hostinger sends Cache-Control: max-age=604800).

The version is a fingerprint of the file's content: it changes only when the file changes, so unchanged files stay
cached. The HTML pages themselves are not cached, so a new version reaches every visitor on their next visit.

Run it before every upload to Hostinger (then upload the PHP pages and inc/plantilla.php along with the changed files):

  python tools/version-assets.py
"""

import hashlib
import re
from pathlib import Path

REPO = Path(__file__).resolve().parent.parent
# Files that reference stylesheets and scripts (root-relative: /styles.css?v=…)
PAGES = ["inc/plantilla.php", "index.php", "publicaciones.php", "publicacion.php"]


def fingerprint(path: Path) -> str:
    return hashlib.sha1(path.read_bytes()).hexdigest()[:8]


def main() -> None:
    changed = []

    # 1. The script contenido.js loads by itself (FEDe Semáforo's front end): its version goes into contenido.js,
    #    so this happens first and contenido.js's own fingerprint includes it.
    sem = "/vendor/fede-semaforo/semaforo.js"
    js = REPO / "contenido.js"
    text = js.read_text(encoding="utf-8")
    new = re.sub(r"(const SEM_SCRIPT\s*=\s*')" + re.escape(sem) + r"(\?v=[0-9a-f]*)?(';)",
                 lambda m: f"{m.group(1)}{sem}?v={fingerprint(REPO / sem.lstrip('/'))}{m.group(3)}", text)
    if new != text:
        js.write_text(new, encoding="utf-8")
        changed.append("contenido.js (semaforo.js)")

    # 2. Every local stylesheet and script referenced by the pages and the shared head/footer.
    ref = re.compile(r'((?:href|src)=")(?!https?:|//)([^"?#]+\.(?:css|js))(\?v=[0-9a-f]*)?(")')
    for page in PAGES:
        path = REPO / page
        text = path.read_text(encoding="utf-8")

        def versioned(m):
            target = REPO / m.group(2).lstrip('/')
            if not target.exists():
                print(f"  ! {page}: {m.group(2)} not found, left as is")
                return m.group(0)
            return f"{m.group(1)}{m.group(2)}?v={fingerprint(target)}{m.group(4)}"

        new = ref.sub(versioned, text)
        if new != text:
            path.write_text(new, encoding="utf-8")
            changed.append(page)

    print("Updated: " + ", ".join(changed) if changed else "Nothing to update: every version is current.")


if __name__ == "__main__":
    main()
