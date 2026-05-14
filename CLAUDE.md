# CLAUDE.md

Guidance for Claude Code working in this repository. Deep references live
under `.claude/docs/`; this file stays lean.

## What this is

A **skeleton template** for new Symfony bundles by `msstc4php/skeleton-bundle`.
Targets PHP >= 8.4 and Symfony 6.4 / 7.x / 8.x. The `MSSTC4PHP` PHP
vendor prefix and `msstc4php/` Composer vendor are **fixed across every
generated bundle**; only the bundle-specific part (`SkeletonBundle` →
e.g. `WidgetBundle`, `skeleton-bundle` → `widget-bundle`) changes.

After cloning the template:

1. Replace `SkeletonBundle` with your real bundle name everywhere
   (PHP namespace tail, class names, `MSSTC4PHP\SkeletonBundle\…`
   occurrences). Do **not** touch the `MSSTC4PHP` prefix.
2. Replace `skeleton-bundle` with your real Packagist suffix in
   `composer.json` and `composer-ci.json` `name`. Vendor stays
   `msstc4php/`.
3. Rename `src/SkeletonBundle.php`, `DependencyInjection/SkeletonExtension.php`
   and update the `SkeletonExtension::ALIAS` constant.
4. Replace `MSSTC4PHP\SkeletonBundle` namespace tail in
   `tests/integration/Kernel/TestKernel.php` and `composer*.json`
   `autoload`/`autoload-dev` blocks (`MSSTC4PHP\` stays).
5. Replace `msstc4php-skeleton-test` (sys_get_temp_dir prefix) in
   `tests/integration/Kernel/TestKernel.php` — only the
   `-skeleton-test` suffix moves; the `msstc4php-` prefix stays.
6. Replace the example `Service\Greeter` + its tests with your real code.
7. Regenerate `phpstan-baseline.neon` once: run `make regenerate-baseline`
   on a freshly-installed vendor. Commit the baseline.
8. Update this `CLAUDE.md`, `README.md`, and `SECURITY.md` for the new bundle.

See `README.md` for the canonical setup recipe.

PHP 8.4 is mandatory: assume asymmetric visibility, typed class constants,
property hooks, and `#[Override]` everywhere. Do not propose backports.

## Common commands

All in `Makefile`:

- `COMPOSER=composer-ci.json composer install` — install the full dev
  toolchain. Plain `composer install` only pulls the published runtime
  deps and won't bring in PHPStan / Rector / Infection / etc.
- `make check` — full quality gate (lint, PHPStan level 9, php-cs-fixer,
  `composer validate --strict`, `composer audit`, Rector dry-run, DEPTRAC).
- `make fix` — apply `php-cs-fixer fix` then `rector process` writes.
- `make test` — `vendor/bin/phpunit` (unit + integration suites).
- `make test-with-coverage` — HTML coverage to `coverage/`.
- `make infection` — mutation testing (not in `make check` — too slow).
- `make regenerate-baseline` — regenerate `phpstan-baseline.neon` (only when
  intentionally accepting new findings).

Run a single test: `vendor/bin/phpunit --filter Greeter tests/unit`.
Run a single suite: `vendor/bin/phpunit --testsuite=unit` (or `integration`).

## Quality gate notes

- `phpunit.xml.dist` is **strict**: `failOnRisky`, `failOnWarning`,
  `failOnPhpunitDeprecation`, `beStrictAboutOutputDuringTests`. Any new
  warning, deprecation, or stdout/stderr write fails the suite.
- PHPStan baseline entries are **not** added automatically. `make check`
  fails on new findings; use `make regenerate-baseline` only deliberately.
- Two composer manifests: `composer.json` (published, minimal) and
  `composer-ci.json` (full dev-tooling, used in CI via
  `COMPOSER=composer-ci.json`).
- `make fix` is idempotent — cs-fixer and Rector both run, in that order.

## Pointers to deep references

Read these when the task touches the area:

- [`.claude/docs/architecture.md`](.claude/docs/architecture.md) — layer
  rules, where new code goes.
- [`.claude/docs/conventions.md`](.claude/docs/conventions.md) — PHP 8.4
  idioms, naming, file headers, test conventions, comment policy.
- [`.claude/docs/testing.md`](.claude/docs/testing.md) — unit vs
  integration suite split, TestKernel pattern, Infection scope.
- [`.claude/docs/tooling.md`](.claude/docs/tooling.md) — quality gate
  breakdown, baselines policy, DEPTRAC rules, Roave BC, two-manifest
  setup.
- [`.claude/docs/ci.md`](.claude/docs/ci.md) — workflow structure, matrix
  jobs, caches, action-version policy.
- [`.claude/docs/known-issues.md`](.claude/docs/known-issues.md) —
  gotchas, deferred work. **Check this before chasing a "weird"
  failure.** These workarounds were discovered the hard way; they're
  reusable across bundles built from this skeleton.
- [`.claude/agents/php-bundle-reviewer.md`](.claude/agents/php-bundle-reviewer.md)
  — project-specific reviewer subagent. Use it for PR / branch /
  pre-commit reviews; it knows the baseline policy, DEPTRAC rules, and
  skeleton conventions.

## Top-level metadata files

These are referenced by GitHub, Packagist, and contributors. Keep them
in sync with code changes — CI does **not** police them:

- [`CHANGELOG.md`](CHANGELOG.md) — Keep a Changelog. Update `[Unreleased]`
  for any user-visible change.
- [`UPGRADE.md`](UPGRADE.md) — per-major migration notes.
- [`CONTRIBUTING.md`](CONTRIBUTING.md), [`SECURITY.md`](SECURITY.md),
  [`LICENSE`](LICENSE) — contributor / security / legal.
- `.gitattributes` — `export-ignore` rules. Adding a new top-level
  dev-only file (tooling config, docs) usually means adding it here too,
  or it will leak into Packagist tarballs.
