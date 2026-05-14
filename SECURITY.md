# Security Policy

## Supported Versions

Update this table when the bundle has actual releases. Default policy:
security fixes apply to the latest minor on each supported major.

| Version | Supported          |
| ------- | ------------------ |
| 1.x     | :white_check_mark: |
| < 1.0   | :x:                |

Runtime requirements are tracked in `composer.json`:

- PHP >= 8.4 (no support for earlier minors)
- Symfony 6.4 LTS, 7.x, 8.x

If you are running an older PHP or Symfony version, upgrade before reporting.

## Reporting a Vulnerability

Please **do not** open public GitHub issues, pull requests, or discussions
for security problems.

Use one of the following private channels:

1. **GitHub Security Advisory** (preferred):
   `https://github.com/<owner>/<repo>/security/advisories/new`
2. **Email**: TODO replace with maintainer email

Include, where possible:

- Affected bundle version and PHP/Symfony versions
- A reproducer (failing test, curl command, or minimal app config)
- Impact and exploitation scenario
- Suggested remediation, if any

You will receive an acknowledgement within **7 days**. Once the report is
triaged, you'll get a timeline for a fix. Coordinated disclosure is
appreciated: please give the maintainer a reasonable window (typically
30–90 days, depending on severity) before publishing details.

## Threat Model

TODO: replace this section with bundle-specific concerns. Generic
prompts to consider:

- **Information disclosure** — Does the bundle expose any HTTP endpoints?
  Do error messages reveal internal types, connection strings, or stack
  traces?
- **Resource exhaustion** — Can a public caller cause expensive I/O? Are
  there timeouts / caching?
- **SSRF / injection** — Does the bundle make outbound calls based on
  configuration? Where does that config come from?
- **Logging** — Does the bundle log inputs that may contain credentials
  or PII?
- **Auth surface** — Does the bundle add routes / commands that should
  be access-restricted?

## Dependency & Static-Analysis Hygiene

The project's quality gate (`make check`) enforces several
security-relevant controls:

- `composer audit` runs on every CI build; advisories from
  `roave/security-advisories` block dependency installation.
- PHPStan level 9 with `spaze/phpstan-disallowed-calls`,
  `phpstan-strict-rules`, `phpstan-symfony`.
- Rector applies the PHP 8.4 quality and dead-code rulesets.
- PHPUnit runs in strict mode (`failOnRisky`, `failOnWarning`,
  `failOnPhpunitDeprecation`).

When contributing, do not bypass `make check` (e.g., via `--no-verify`).
New findings are not auto-baselined.

## Credits

Thank you to anyone who responsibly discloses a vulnerability. Reporters
are acknowledged in release notes unless they request otherwise.
