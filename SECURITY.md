# Security Policy

## Supported Versions

| Version | Supported |
| ------- | --------- |
| `dev` (default branch) and the latest tag | :white_check_mark: |
| older tags | :x: |

## Reporting a Vulnerability

Do **not** open a public GitHub issue for security problems.

Email **marco.sottana@gmail.com** with:

- a short description of the issue
- steps to reproduce (if safe)
- impact assessment (what an attacker could do)
- your preferred disclosure timeline

We aim to acknowledge reports within **72 hours** and to share a remediation
plan or fix status within **14 days** when feasible.

Please give us reasonable time to patch before public disclosure: we ask for up to
90 days, less when a fix is already released. We credit reporters who want it.

## Automated checks

Every push runs CodeQL (JavaScript and workflows), PHPStan level 10 and OpenSSF
Scorecard; pull requests also run a dependency review. Details:
[docs/quality/supply-chain-security.md](docs/quality/supply-chain-security.md).
