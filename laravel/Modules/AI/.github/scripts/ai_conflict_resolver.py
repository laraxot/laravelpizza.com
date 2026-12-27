#!/usr/bin/env python3
"""Risolve i marcatori di conflitto (<<<<<<< ======= >>>>>>>) committati nei file tracciati.

Sorgente unica: bashscripts/templates/github/ai_conflict_resolver.py
Copiato in ogni repo da: bashscripts/templates/sync-github-conflict-fix.sh
Usato da:  .github/workflows/conflict-markers-fix.yml
Regole:    bashscripts/ai/wiki/rules/git-conflicts-merge.md
Doc:       bashscripts/docs/git-conflict-markers-ai-fix.md

Tre passaggi, dal piu' sicuro al meno sicuro, per ogni blocco in conflitto:
  1. regole deterministiche (lati identici, un lato contiene l'altro, base diff3, [ ] vs [x]);
  2. modello AI via OpenRouter (modelli gratuiti, scelti tra quelli disponibili ora);
  3. ripiego per file: ultimo blob pulito in storia che e' sottosequenza del file conflittato.
Un file viene riscritto solo se alla fine non ha marcatori e supera la validazione
(php -l per .php, json per .json). Altrimenti resta com'e' e finisce tra i non risolti.

Uso: ai_conflict_resolver.py [--dry-run] [--no-ai] [file ...]
Env: OPENROUTER_API_KEY, OPENROUTER_MODELS (lista separata da virgole),
     OPENROUTER_BASE_URL, CF_MAX_REQUESTS, CF_REPORT (json), GITHUB_STEP_SUMMARY.
"""
from __future__ import annotations

import json
import os
import re
import shutil
import subprocess
import sys
import tempfile
import time
import urllib.error
import urllib.request
from dataclasses import dataclass, field

START = re.compile(r"^<{7,}(?: |$)")
BASE = re.compile(r"^\|{7,}(?: |$)")
MID = re.compile(r"^={7,}\s*$")
END = re.compile(r"^>{7,}(?: |$)")
MARKER = re.compile(r"^(?:<{7,}|>{7,})(?: |$)", re.M)

DEFAULT_MODELS = (
    "nvidia/nemotron-3-ultra-550b-a55b:free,"
    "google/gemma-4-31b-it:free,"
    "openrouter/free"
)
BASE_URL = os.environ.get("OPENROUTER_BASE_URL", "https://openrouter.ai/api/v1").rstrip("/")
API_KEY = os.environ.get("OPENROUTER_API_KEY", "").strip()
MAX_REQUESTS = int(os.environ.get("CF_MAX_REQUESTS", "40"))
BATCH_CHARS = 24_000
CONTEXT_LINES = 25
SKIP_FILES = re.compile(r"(^|/)(composer\.lock|package-lock\.json|yarn\.lock|pnpm-lock\.yaml)$")

SYSTEM_PROMPT = """Sei un esperto di risoluzione dei conflitti git in progetti Laravel 12 / Filament \
modulari (nwidart/laravel-modules, moduli laraxot). Ricevi blocchi in conflitto di un file:
per ognuno il lato OURS, eventualmente BASE (antenato comune), il lato THEIRS e il contesto.

Comportamento atteso: per ogni blocco produci il testo finale che sostituisce l'intero blocco
(marcatori compresi), preservando le intenzioni di entrambi i lati.

Regole operative:
- Restituisci SOLO i blocchi risolti nel formato <resolved id="N">testo</resolved>, uno per id,
  senza spiegazioni, senza ``` e senza marcatori di conflitto.
- Se i lati sono uguali a meno di spazi: tienine uno. Se uno contiene l'altro: tieni il piu' completo.
- Con BASE: se un lato e' uguale alla BASE, vince l'altro lato (e' l'unico che ha cambiato).
- Codice (PHP, JS, YAML, JSON): il risultato deve essere sintatticamente valido; unisci import,
  use, metodi e chiavi di entrambi i lati senza duplicati; non inventare codice nuovo.
- Markdown: tieni il frontmatter YAML se un solo lato lo ha; [x] vince su [ ]; non duplicare
  sezioni; mantieni la lingua del documento.
- Un lato che nomina un altro progetto o contiene "<nome progetto>" perde contro quello neutro.
- Se un lato e' vuoto e l'altro no, e non c'e' BASE che chiarisca, tieni il lato con contenuto.
- Rispetta indentazione e fine riga del file."""


# ---------------------------------------------------------------- parsing


@dataclass
class Hunk:
    ours: list[str]
    theirs: list[str]
    base: list[str] | None = None
    resolved: str | None = None
    how: str = ""


@dataclass
class Parsed:
    segments: list = field(default_factory=list)  # str (riga normale) | Hunk
    nested: bool = False
    malformed: bool = False

    @property
    def hunks(self) -> list[Hunk]:
        return [s for s in self.segments if isinstance(s, Hunk)]


def parse(text: str) -> Parsed:
    p = Parsed()
    state = None  # None | ours | base | theirs
    cur: Hunk | None = None
    for line in text.splitlines(keepends=True):
        bare = line.rstrip("\r\n")
        if START.match(bare):
            if state is not None:
                p.nested = True
                return p
            cur, state = Hunk([], []), "ours"
        elif state in ("ours", "base") and BASE.match(bare):
            cur.base, state = [], "base"
        elif state in ("ours", "base") and MID.match(bare):
            state = "theirs"
        elif state == "theirs" and END.match(bare):
            p.segments.append(cur)
            cur, state = None, None
        elif state is None:
            if END.match(bare):
                p.malformed = True
                return p
            p.segments.append(line)
        else:
            {"ours": cur.ours, "base": cur.base, "theirs": cur.theirs}[state].append(line)
    if state is not None:
        p.malformed = True
    return p


def render(p: Parsed) -> str | None:
    out = []
    for s in p.segments:
        if isinstance(s, Hunk):
            if s.resolved is None:
                return None
            out.append(s.resolved)
        else:
            out.append(s)
    return "".join(out)


# ---------------------------------------------------------------- passo 1: regole


def _norm(lines: list[str]) -> list[str]:
    return [" ".join(l.split()) for l in lines if l.strip()]


def _is_subseq(small: list[str], big: list[str]) -> bool:
    it = iter(big)
    return all(any(x == y for y in it) for x in small)


def _checkbox_key(lines: list[str]) -> str:
    return re.sub(r"\[[ xX]\]", "[]", "".join(lines))


def deterministic(h: Hunk) -> str | None:
    o, t = _norm(h.ours), _norm(h.theirs)
    if not o and not t:
        return ""
    if o == t:
        return "".join(h.ours)
    if h.base is not None:
        b = _norm(h.base)
        if o == b:
            return "".join(h.theirs)
        if t == b:
            return "".join(h.ours)
    if not o or not t:  # un lato vuoto: cancellazione o aggiunta? decide l'AI
        return None
    if _is_subseq(t, o):
        return "".join(h.ours)
    if _is_subseq(o, t):
        return "".join(h.theirs)
    if _checkbox_key(h.ours) == _checkbox_key(h.theirs):
        ox = "".join(h.ours).lower().count("[x]")
        tx = "".join(h.theirs).lower().count("[x]")
        return "".join(h.ours if ox >= tx else h.theirs)
    return None


# ---------------------------------------------------------------- passo 2: AI


class AI:
    def __init__(self) -> None:
        self.requests = 0
        self.models: list[str] = []
        self.disabled_reason = "" if API_KEY else "OPENROUTER_API_KEY non impostata"

    def pick_models(self) -> None:
        wanted = [m.strip() for m in (os.environ.get("OPENROUTER_MODELS") or DEFAULT_MODELS).split(",") if m.strip()]
        try:
            with urllib.request.urlopen(f"{BASE_URL}/models", timeout=30) as r:
                available = {m["id"] for m in json.load(r)["data"]}
            self.models = [m for m in wanted if m in available] or ["openrouter/free"]
        except Exception as e:  # elenco non raggiungibile: si prova comunque con la lista voluta
            print(f"  ! elenco modelli non disponibile ({e}); uso la lista configurata", file=sys.stderr)
            self.models = wanted
        print(f"  modelli: {', '.join(self.models)}")

    def chat(self, user: str) -> str | None:
        if self.disabled_reason:
            return None
        if self.requests >= MAX_REQUESTS:
            self.disabled_reason = f"limite di {MAX_REQUESTS} richieste per esecuzione raggiunto"
            return None
        if not self.models:
            self.pick_models()
        body = json.dumps({
            "models": self.models,
            "messages": [{"role": "system", "content": SYSTEM_PROMPT}, {"role": "user", "content": user}],
            "temperature": 0,
        }).encode()
        headers = {
            "Authorization": f"Bearer {API_KEY}",
            "Content-Type": "application/json",
            "HTTP-Referer": f"https://github.com/{os.environ.get('GITHUB_REPOSITORY', 'laraxot/fila5')}",
            "X-Title": "fila5 conflict-markers-fix",
        }
        for attempt in range(4):
            self.requests += 1
            req = urllib.request.Request(f"{BASE_URL}/chat/completions", data=body, headers=headers)
            try:
                with urllib.request.urlopen(req, timeout=180) as r:
                    data = json.load(r)
                msg = data["choices"][0]["message"].get("content") or ""
                print(f"  AI: risposta da {data.get('model', '?')}")
                return re.sub(r"<think>.*?</think>", "", msg, flags=re.S)
            except urllib.error.HTTPError as e:
                detail = e.read().decode(errors="replace")[:300]
                if e.code in (401, 402, 403):
                    self.disabled_reason = f"OpenRouter HTTP {e.code}: {detail}"
                    return None
                if e.code == 429 and "per-day" in detail.lower():
                    self.disabled_reason = "quota giornaliera dei modelli gratuiti esaurita"
                    return None
                wait = int(e.headers.get("Retry-After") or 0) or 10 * (attempt + 1)
                print(f"  ! OpenRouter HTTP {e.code}, riprovo tra {wait}s: {detail}", file=sys.stderr)
            except (urllib.error.URLError, TimeoutError, KeyError, ValueError) as e:
                wait = 10 * (attempt + 1)
                print(f"  ! OpenRouter errore {e!r}, riprovo tra {wait}s", file=sys.stderr)
            if self.requests >= MAX_REQUESTS:
                break
            time.sleep(min(wait, 60))
        return None


def _block(h: Hunk, idx: int, before: list[str], after: list[str]) -> str:
    parts = [f'<conflict id="{idx}">', "--- CONTESTO PRIMA ---", "".join(before).rstrip("\n"),
             "--- OURS ---", "".join(h.ours).rstrip("\n")]
    if h.base is not None:
        parts += ["--- BASE ---", "".join(h.base).rstrip("\n")]
    parts += ["--- THEIRS ---", "".join(h.theirs).rstrip("\n"),
              "--- CONTESTO DOPO ---", "".join(after).rstrip("\n"), "</conflict>"]
    return "\n".join(parts)


def _context(p: Parsed, pos: int, direction: int) -> list[str]:
    lines: list[str] = []
    i = pos + direction
    while 0 <= i < len(p.segments) and len(lines) < CONTEXT_LINES:
        s = p.segments[i]
        if isinstance(s, Hunk):
            chunk = [s.resolved] if s.resolved is not None else []
        else:
            chunk = [s]
        lines = chunk + lines if direction < 0 else lines + chunk
        i += direction
    return lines[-CONTEXT_LINES:] if direction < 0 else lines[:CONTEXT_LINES]


def ai_resolve(path: str, p: Parsed, ai: AI) -> None:
    pending = [(i, s) for i, s in enumerate(p.segments) if isinstance(s, Hunk) and s.resolved is None]
    batch: list[tuple[int, Hunk, str]] = []

    def flush() -> None:
        if not batch:
            return
        prompt = (f"File: {path}\nRisolvi questi {len(batch)} blocchi.\n\n"
                  + "\n\n".join(b for _, _, b in batch))
        answer = ai.chat(prompt) or ""
        found = dict(re.findall(r'<resolved id="(\d+)">\n?(.*?)</resolved>', answer, flags=re.S))
        for n, h, _ in batch:
            txt = found.get(str(n))
            if txt is None or MARKER.search(txt):
                continue
            txt = re.sub(r"^```[\w-]*\n|\n?```\s*$", "", txt)
            if txt and not txt.endswith("\n") and (h.ours or h.theirs)[-1].endswith("\n"):
                txt += "\n"
            h.resolved, h.how = txt, "ai"
        batch.clear()

    size = 0
    for n, (pos, h) in enumerate(pending, 1):
        blk = _block(h, n, _context(p, pos, -1), _context(p, pos, 1))
        if batch and size + len(blk) > BATCH_CHARS:
            flush()
            size = 0
        batch.append((n, h, blk))
        size += len(blk)
    flush()


# ---------------------------------------------------------------- passo 3: antenato pulito


def git(*args: str) -> str:
    return subprocess.run(["git", *args], capture_output=True, text=True).stdout


def clean_ancestor(path: str, text: str) -> str | None:
    stripped = [l for l in text.splitlines() if not (START.match(l) or BASE.match(l) or MID.match(l) or END.match(l))]
    for sha in git("log", "--all", "-n", "80", "--format=%H", "--", path).split():
        blob = git("show", f"{sha}:{path}")
        if not blob or MARKER.search(blob):
            continue
        if _is_subseq(blob.splitlines(), stripped):
            return blob
    return None


# ---------------------------------------------------------------- validazione


def validate(path: str, text: str) -> str | None:
    if MARKER.search(text):
        return "marcatori ancora presenti"
    suffix = os.path.splitext(path)[1].lower()
    # Un blob "antenato" con le newline perse (es. d24d597f8b) passa php -l e il test di
    # sottosequenza, ma e' illeggibile: lo si scarta, non lo si scrive.
    if suffix in (".php", ".md", ".sh", ".yml", ".yaml") and len(text) > 300 and text.count("\n") < 2:
        return "file su una sola riga (newline perse): ricostruzione sospetta"
    if suffix == ".json":
        try:
            json.loads(text)
        except ValueError as e:
            return f"JSON non valido: {e}"
    if suffix == ".php" and shutil.which("php"):
        with tempfile.NamedTemporaryFile("w", suffix=".php", delete=False) as f:
            f.write(text)
        try:
            r = subprocess.run(["php", "-l", f.name], capture_output=True, text=True)
        finally:
            os.unlink(f.name)
        if r.returncode != 0:
            return "php -l: " + (r.stdout + r.stderr).strip().splitlines()[0][:200]
    return None


# ---------------------------------------------------------------- main


def files_with_markers() -> list[str]:
    out = subprocess.run(["git", "grep", "-lIE", r"^(<{7,}|>{7,})( |$)", "--", "."],
                         capture_output=True, text=True).stdout
    return [f for f in out.splitlines() if f]


def main(argv: list[str]) -> int:
    dry = "--dry-run" in argv
    ai = AI()
    if "--no-ai" in argv:
        ai.disabled_reason = "--no-ai"
    files = [a for a in argv if not a.startswith("--")] or files_with_markers()
    print(f"File con marcatori: {len(files)}")
    report = []
    for path in files:
        row = {"file": path, "hunks": 0, "deterministic": 0, "ai": 0, "ancestor": False, "ok": False, "reason": ""}
        report.append(row)
        if SKIP_FILES.search(path):
            row["reason"] = "lockfile: va rigenerato, non risolto"
            continue
        if subprocess.run(["git", "diff", "--quiet", "HEAD", "--", path]).returncode != 0:
            row["reason"] = "modifiche locali non committate: non tocco il lavoro in corso"
            continue
        try:
            text = open(path, encoding="utf-8").read()
        except (OSError, UnicodeDecodeError) as e:
            row["reason"] = f"illeggibile: {e}"
            continue
        p = parse(text)
        result = None
        if not (p.nested or p.malformed):
            row["hunks"] = len(p.hunks)
            for h in p.hunks:
                r = deterministic(h)
                if r is not None:
                    h.resolved, h.how = r, "det"
            if any(h.resolved is None for h in p.hunks):
                print(f"- {path}: {sum(h.resolved is None for h in p.hunks)} blocchi all'AI")
                ai_resolve(path, p, ai)
            row["deterministic"] = sum(h.how == "det" for h in p.hunks)
            row["ai"] = sum(h.how == "ai" for h in p.hunks)
            result = render(p)
        if result is None or validate(path, result):
            anc = clean_ancestor(path, text)
            if anc is not None and not validate(path, anc):
                result, row["ancestor"] = anc, True
                row["deterministic"] = row["ai"] = 0
        problem = "marcatori annidati o malformati" if result is None and (p.nested or p.malformed) else None
        if result is None:
            row["reason"] = problem or ai.disabled_reason or "blocchi non risolti"
            continue
        err = validate(path, result)
        if err:
            row["reason"] = err
            continue
        row["ok"] = True
        if not dry:
            with open(path, "w", encoding="utf-8", newline="") as f:
                f.write(result)
        print(f"  ✓ {path} (det {row['deterministic']}, ai {row['ai']}, antenato {row['ancestor']})")

    ok = [r for r in report if r["ok"]]
    ko = [r for r in report if not r["ok"]]
    print(f"\nRisolti: {len(ok)}  Non risolti: {len(ko)}  Richieste AI: {ai.requests}")
    for r in ko:
        print(f"  ✗ {r['file']}: {r['reason']}")
    if os.environ.get("CF_REPORT"):
        json.dump({"resolved": ok, "unresolved": ko, "ai_requests": ai.requests, "models": ai.models},
                  open(os.environ["CF_REPORT"], "w"), indent=2)
    if os.environ.get("GITHUB_STEP_SUMMARY"):
        with open(os.environ["GITHUB_STEP_SUMMARY"], "a") as s:
            s.write(f"## Marcatori di conflitto\n\nRisolti **{len(ok)}**, non risolti **{len(ko)}**, "
                    f"richieste AI {ai.requests} ({', '.join(ai.models) or 'nessun modello'}).\n\n")
            s.write("| File | Blocchi | Regole | AI | Antenato | Esito |\n|---|---|---|---|---|---|\n")
            for r in report:
                s.write(f"| `{r['file']}` | {r['hunks']} | {r['deterministic']} | {r['ai']} | "
                        f"{'sì' if r['ancestor'] else ''} | {'✅' if r['ok'] else '❌ ' + r['reason']} |\n")
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
