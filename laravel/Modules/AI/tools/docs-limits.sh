#!/usr/bin/env bash
# Regola Marco 2026-12-26: ogni docs/ max 10 sottocartelle (ricorsive) e max 100 file .md (ricorsivi).
# Uso: docs-limits.sh [docs-dir ...]  (default: ./docs)
set -u
fail=0
for d in "${@:-docs}"; do
  if [ ! -d "$d" ]; then echo "MISSING $d"; fail=1; continue; fi
  subdirs=$(find "$d" -mindepth 1 -type d | wc -l)
  md=$(find "$d" -type f -name '*.md' | wc -l)
  status=OK
  [ "$subdirs" -gt 10 ] && status=FAIL
  [ "$md" -gt 100 ] && status=FAIL
  [ "$status" = FAIL ] && fail=1
  echo "$status $d sottocartelle=$subdirs/10 md=$md/100"
done
exit $fail
