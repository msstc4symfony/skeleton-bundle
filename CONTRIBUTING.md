# Contributing

Thanks for taking the time. This bundle is built on top of the
[`msstc4php/skeleton-bundle`](https://github.com/msstc4php/skeleton-bundle)
template; the workflow below applies to every bundle in the family.

## Prerequisites

- PHP **>= 8.4**
- Composer 2

Install the full dev toolchain (not what Packagist consumers get):

```bash
COMPOSER=composer-ci.json composer install
```

## Before you open a PR

Run the full quality gate locally — CI runs the same checks and fails
fast on the same things:

```bash
make check     # lint + PHPStan L9 + CS-Fixer + composer audit + Rector dry-run + DEPTRAC
make test      # unit + integration suites under strict PHPUnit
```

If `make check` complains about style or Rector-fixable issues, run
`make fix` and commit the result.

## House rules

- **Strict PHPUnit.** `failOnRisky`, `failOnWarning`, output during tests
  is a failure. Don't disable the strictness flags.
- **PHPStan baseline.** New findings are fixed, not silently baselined.
  `make regenerate-baseline` is reserved for intentional acceptance and
  must be discussed in the PR.
- **No `--no-verify`, no `--amend` on shared branches.** If a pre-commit
  hook fails, fix the issue, re-stage, create a new commit.
- **PHP 8.4 features are expected**, not gratuitous: asymmetric
  visibility, typed class constants, property hooks, `#[Override]`.
- **No `--force-push` to `main`.** Open a PR.

## Branch + commit conventions

- Default branch is `main`. Open PRs from feature branches against `main`.
- Commit messages follow [Conventional Commits](https://www.conventionalcommits.org/).
  The PR title is what eventually lands in the squash-merged commit, so
  keep it tight and prefixed (`feat:`, `fix:`, `chore:`, `docs:`, …).
- Add a `CHANGELOG.md` entry under `[Unreleased]` for any user-visible
  change. Internal refactors don't need one.

## Reporting bugs / requesting features

Use the GitHub issue templates under `.github/ISSUE_TEMPLATE/`. For
security issues, see [`SECURITY.md`](SECURITY.md) instead — please don't
open public issues for vulnerabilities.
