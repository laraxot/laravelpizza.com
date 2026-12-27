#!/usr/bin/env bash
# commit-msg: ogni commit di un AGENTE AI deve riportare la GitHub issue di riferimento (regola di Marco).
# I commit delle persone non si toccano: il controllo scatta solo se il messaggio ha una firma di agente
# (Co-Authored-By: Claude/Codex/Cursor/Kilo/Gemini..., Claude-Session:) o se AGENT_COMMIT=1.
#
# Accettati, ovunque nel messaggio:
#   #123                                       issue dello stesso repo
#   owner/repo#123                             issue di un altro repo (es. il repo root del progetto)
#   https://github.com/owner/repo/issues/123   anche /pull/123 e /discussions/123
# Esclusi: commit di merge ("Merge ...") e fixup!/squash! (finiscono in un commit che la issue ce l'ha).
#
# Uso come hook: guard-commit-issue.sh "$1"   (il file del messaggio che git passa al commit-msg)

set -euo pipefail

msg_file="${1:?serve il file del messaggio di commit}"
# Le righe di commento (#...) non contano: git le toglie dal messaggio finale.
msg="$(grep -v '^#' "$msg_file" || true)"
first="$(printf '%s\n' "$msg" | sed -n '1p')"

case "$first" in
    Merge\ *|fixup!\ *|squash!\ *|amend!\ *) exit 0 ;;
esac

# Commit di una persona: nessun controllo.
if [ "${AGENT_COMMIT:-0}" != "1" ] \
    && ! printf '%s\n' "$msg" | grep -Eiq '^(Co-Authored-By:.*(claude|codex|cursor|kilo|gemini|copilot|opencode|anthropic)|Claude-Session:)'; then
    exit 0
fi

if printf '%s\n' "$msg" | grep -Eq '(^|[^&A-Za-z0-9_])([A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+)?#[0-9]+\b|github\.com/[^/[:space:]]+/[^/[:space:]]+/(issues|pull|discussions)/[0-9]+'; then
    exit 0
fi

cat >&2 <<'MSG'
Commit di un agente rifiutato: manca la GitHub issue di riferimento.
Aggiungi al messaggio, per esempio in fondo:
  Refs #12                                  (issue di questo repo)
  Refs laraxot/base_trade_fila5#5           (issue di un altro repo)
  Refs https://github.com/owner/repo/issues/12
Se la issue non esiste ancora, aprila prima (gh api repos/<owner>/<repo>/issues -f title=...).
MSG
exit 1
