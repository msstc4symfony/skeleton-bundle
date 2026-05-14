# Testing

## Test suites

`phpunit.xml.dist` declares two suites; both run under `make test`:

| Suite | Path | Purpose |
|-------|------|---------|
| `unit` | `tests/unit/` | Pure `TestCase`, no kernel. Fast. |
| `integration` | `tests/integration/` | Boots `TestKernel`, exercises wiring + HTTP + CLI. |

Run a single suite: `vendor/bin/phpunit --testsuite=unit` or
`--testsuite=integration`. Run a single test:
`vendor/bin/phpunit --filter testRun tests/unit/...`.

`phpunit.xml.dist` is **strict** — `failOnRisky`, `failOnWarning`,
`failOnPhpunitDeprecation`, `beStrictAboutOutputDuringTests`. Any new
warning, deprecation, or stdout/stderr write fails the suite.

## TestKernel pattern

`tests/integration/Kernel/TestKernel.php` uses Symfony's
`MicroKernelTrait`. It registers only `FrameworkBundle` + the bundle under
test, and applies the following hardening:

- **`framework.handle_all_throwables: true`** — silences a Symfony 6.4
  deprecation (default in 7.0+) that phpunit-bridge with `max[direct]=0`
  would otherwise promote to a fatal during boot.
- **`framework.php_errors.log: false`** — disables a global error handler
  that survives kernel shutdown (otherwise trips `failOnRisky`).
- **`logger` service overridden to `NullLogger`** — Symfony's default
  console logger writes to stdout/stderr and trips
  `beStrictAboutOutputDuringTests` during functional tests.

For HTTP functional tests, **override `createKernel()`** in the WebTestCase
to force `debug=false`. Debug mode activates Symfony's debug logger and
the `DebugHandlersListener`, which both interact badly with strict PHPUnit.

`tests/bootstrap.php` defines `PHPUNIT_COMPOSER_INSTALL` before loading
the autoloader. Without that constant, `Kernel::initializeContainer()`
installs a deprecation-collecting error handler that survives test
shutdown. `symfony/runtime` is installed as a dev dep so
`FrameworkBundle::boot()` skips its own `ErrorHandler::register()` call
(see `known-issues.md` for why).

## Symfony deprecation tracking

`SYMFONY_DEPRECATIONS_HELPER=max[direct]=0` is set in `phpunit.xml.dist`.
The `symfony/phpunit-bridge` deprecation handler is auto-registered when
the bridge package is installed (CI-only via `composer-ci.json`). On the
lightweight local install where the bridge isn't present, the bootstrap
is a no-op — tests still run.

On the **Symfony 6.4 LTS matrix variant** in CI, the bridge may surface
real deprecations introduced by code that uses Symfony 7/8-isms. Fix the
code or gate per-version with a documented exception; do not raise the
threshold globally.

## Roave BC check baseline

The CI `bc-check` job runs `roave/backward-compatibility-check` against
the latest git tag. On a fresh bundle without tags this is a no-op; on a
released bundle it diffs against the previous release. Currently configured
with `continue-on-error: true` — informational by default.

Local probe (mind xdebug interference — disable it):

```bash
php -d xdebug.mode=off vendor/bin/roave-backward-compatibility-check \
    --from=v<previous> --to=HEAD --format=console
```

## Mutation testing (Infection)

`infection.json5` config:
- Sources: `src/`
- Test framework: phpunit, restricted to `--testsuite=unit` (integration
  tests boot a kernel — too slow per-mutant).
- Logs: `var/infection/{infection.log,infection.json}` (gitignored via
  `/var/`).

Run: `make infection`. CI job runs **push-to-main only** with
`continue-on-error: true`. Set `--min-msi` / `--min-covered-msi`
thresholds in the Makefile target after measuring a stable baseline.

## DEPTRAC

`deptrac.yaml` declares the layer rules — see `architecture.md`. Run:
`vendor/bin/deptrac analyse --config-file=deptrac.yaml`. Integrated into
`make check`.

If a new structural dependency is needed, prefer refactoring to respect
the layer rule over loosening the rule.

## Coverage

`make test-with-coverage` produces HTML coverage in `coverage/`. CI
phpunit job uploads clover XML to Codecov on the default Symfony variant
only (one upload per CI run — flags don't differentiate matrix variants).
