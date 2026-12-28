# Contributing

Thank you for helping **LaravelPizza**! Issues and pull requests are welcome in English or Italian.

1. Read the [Code of Conduct](CODE_OF_CONDUCT.md).
2. Follow the full guide: [docs/contributing.md](docs/contributing.md). The site runs on SQLite with one command, `composer setup`.
3. Pick an issue labelled [`good first issue`](https://github.com/laraxot/laravelpizza.com/labels/good%20first%20issue) or [`help wanted`](https://github.com/laraxot/laravelpizza.com/labels/help%20wanted).
4. Report vulnerabilities privately, as described in [SECURITY.md](SECURITY.md).

## Checklist for your first pull request

- [ ] Fork the repository and create a branch from `dev` (`docs/...`, `fix/...` or `feature/...`).
- [ ] If you changed PHP files, run `vendor/bin/pint` and PHPStan level 10 on them (see [Code standards](docs/contributing.md#code-standards)).
- [ ] Fill in the [pull request template](.github/pull_request_template.md) and link the issue (`Closes #...`).
- [ ] Open the pull request from your fork towards `dev`.

## AI agent contributions

- Do not rewrite history (`reset`, force-push) on shared branches.
- Commits written by an agent carry a `Co-Authored-By:` trailer; use a bot identity only for a real bot account.
- The person who opens the pull request is its author: they understand it, test it and answer the review.
