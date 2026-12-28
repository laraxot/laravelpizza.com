#!/usr/bin/env python3
"""Controlla le convenzioni delle cartelle di documentazione (issue #608).

Regole, sui file tracciati da git in docs/, laravel/Modules/*/docs, laravel/Themes/*/docs e _bmad-output:
  1. nomi .md minuscolo-con-trattini (a-z, 0-9, '-'; suffisso '.story' ammesso per le story BMAD),
     eccezioni: README.md, changelog.md e _template.md (modello dei contratti, letto per nome da
     Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php); estensione sempre '.md' minuscola;
  2. nessuna data (AAAA-MM-GG, AAAAMMGG, AAAA_MM_GG) nei nomi di file o cartelle: la data va nel frontmatter;
  3. al massimo 100 file .md in ogni singola cartella (le sottocartelle contano a parte);
  4. nessuna coppia di nomi che differiscono solo per le maiuscole (es. README.md e readme.md).
I file nascosti (stato degli strumenti, es. .memlog.md di BMAD) e i link simbolici sono ignorati.

Uso: python3 .github/scripts/check-docs-conventions.py [radice-del-repo]   (exit 1 se ci sono violazioni)
"""
import collections
import os
import re
import subprocess
import sys

ROOT = os.path.abspath(sys.argv[1] if len(sys.argv) > 1 else '.')
MAX_MD = 100
ROOTS = re.compile(r'^(docs/|_bmad-output/|laravel/Modules/[^/]+/docs/|laravel/Themes/[^/]+/docs/)')
NAME = re.compile(r'^[a-z0-9]+(-[a-z0-9]+)*(\.story)?\.md$')
ALLOWED = {'README.md', 'changelog.md', '_template.md'}
DATE = re.compile(r'(19|20)\d{2}[-_]?(0[1-9]|1[0-2])[-_]?(0[1-9]|[12]\d|3[01])(?!\d)')

out = subprocess.run(['git', '-C', ROOT, 'ls-files', '-z'], capture_output=True, check=True).stdout
files = [f for f in out.decode('utf-8', 'surrogateescape').split('\0') if f and ROOTS.match(f)]
files = [f for f in files if not os.path.islink(os.path.join(ROOT, f))]

errors = collections.defaultdict(list)
per_dir = collections.Counter()
lower = collections.defaultdict(set)

for f in files:
    d, base = os.path.split(f)
    lower[f.lower()].add(f)
    if any(part.startswith('.') for part in f.split('/')):
        continue
    for part in d.split('/'):
        if DATE.search(part):
            errors['data nel nome della cartella'].append(f)
            break
    if not base.lower().endswith('.md'):
        continue
    per_dir[d] += 1
    if not base.endswith('.md'):
        errors['estensione .md non minuscola'].append(f)
    elif base not in ALLOWED and not NAME.match(base):
        errors['nome non minuscolo-con-trattini'].append(f)
    if DATE.search(base):
        errors['data nel nome del file'].append(f)

for d, n in sorted(per_dir.items()):
    if n > MAX_MD:
        errors[f'più di {MAX_MD} file .md nella cartella'].append(f'{d} ({n})')
for group in lower.values():
    if len(group) > 1:
        errors['nomi che differiscono solo per le maiuscole'].append(' / '.join(sorted(group)))

print(f'File controllati: {len(files)} in {len(per_dir)} cartelle con .md; cartella più piena: '
      + (f'{max(per_dir, key=per_dir.get)} ({max(per_dir.values())})' if per_dir else '-'))
if not errors:
    print('Convenzioni delle docs rispettate.')
    sys.exit(0)
for kind, items in errors.items():
    print(f'\n{kind}: {len(items)}')
    for i in sorted(set(items))[:200]:
        print(f'  - {i}')
print('\nRegole: docs/README.md (sezione "Regole di questa cartella").')
sys.exit(1)
