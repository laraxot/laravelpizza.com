#!/usr/bin/env bash
# Misura, in sola lettura, le soglie del programma Claude for Open Source con gli stessi esclusi del regolamento:
# niente bot, niente membri dell'organizzazione, una persona contata una volta sola.
# Uso: bash .github/scripts/claude-oss-eligibility-check.sh [owner/repo] [login GitHub del candidato]
# Doc: docs/claude-for-open-source-eligibility.md
set -euo pipefail

REPO="${1:-laraxot/laravelpizza.com}"
LOGIN="${2:-}"
OWNER="${REPO%%/*}"
SINCE="$(date -u -d '12 months ago' +%Y-%m-%d 2>/dev/null || date -u -v-12m +%Y-%m-%d)"
SINCE_90="$(date -u -d '90 days ago' +%Y-%m-%dT%H:%M:%SZ 2>/dev/null || date -u -v-90d +%Y-%m-%dT%H:%M:%SZ)"

for tool in gh jq; do
  command -v "$tool" >/dev/null 2>&1 || { echo "Serve $tool" >&2; exit 1; }
done

echo "Repository: ${REPO} (dal ${SINCE}, 12 mesi)"
gh api "repos/${REPO}" --jq '"  visibilità \(.visibility), licenza \(.license.spdx_id // "nessuna"), \(.stargazers_count) stelle, \(.forks_count) fork"'
echo "  commit negli ultimi 90 giorni (max 100): $(gh api "repos/${REPO}/commits?since=${SINCE_90}&per_page=100" --jq 'length')"

# Tutte le PR chiuse, pagina per pagina: la ricerca di GitHub non dice il tipo di account.
merged='[]'
page=1
while :; do
  batch="$(gh api "repos/${REPO}/pulls?state=closed&per_page=100&page=${page}")"
  merged="$(jq -c --argjson old "$merged" --arg since "$SINCE" \
    '$old + [.[] | select(.merged_at != null and .merged_at >= $since) | {login: .user.login, type: .user.type, role: .author_association}]' <<<"$batch")"
  [ "$(jq length <<<"$batch")" -eq 100 ] || break
  page=$((page + 1))
done

external="$(jq -c '[.[] | select(.type == "User" and (.role | IN("OWNER", "MEMBER", "COLLABORATOR") | not)) | .login] | unique' <<<"$merged")"
echo
echo "Community builder: $(jq length <<<"$external") contributor esterni unici con PR unita (soglia 20)"
jq -r '.[] | "  - " + .' <<<"$external"
echo "  esclusi: $(jq -r '[.[] | select(.type != "User" or (.role | IN("OWNER", "MEMBER", "COLLABORATOR"))) | .login] | unique | join(", ") | if . == "" then "nessuno" else . end' <<<"$merged")"

if [ -n "$LOGIN" ]; then
  echo
  echo "Active contributor per ${LOGIN} (soglia 100 PR unite in repository non propri):"
  echo "  account creato: $(gh api "users/${LOGIN}" --jq '.created_at' 2>/dev/null || echo 'non leggibile con questo token')"
  for scope in "is:public" "is:private"; do
    count="$(gh api -X GET search/issues -f q="is:pr is:merged ${scope} author:${LOGIN} -user:${LOGIN} -org:${OWNER} merged:>=${SINCE}" --jq '.total_count')"
    echo "  ${scope#is:}: ${count}"
  done
  echo "  Contano solo le pubbliche, e solo se l'organizzazione non è tua."
fi

echo
echo "Dipendenti, download e criticità: vedi la tabella in docs/claude-for-open-source-eligibility.md"
echo "Candidatura: https://claude.com/contact-sales/claude-for-oss"
