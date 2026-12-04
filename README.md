# msstc4symfony/skeleton-bundle

![Build Status](https://github.com/msstc4symfony/skeleton-bundle/actions/workflows/checks.yml/badge.svg?branch=main)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

Starter template for msstc4symfony Symfony bundles

<!-- init:start -->
## Using this template

This block, `bin/init` and its test disappear when the template is initialised.

1. On GitHub: **Use this template → Create a new repository** named `msstc4symfony/<name>-bundle`, then clone it.
2. `php bin/init OutboxInbox "Transactional outbox and inbox for Messenger"` — PascalCase name without
   the `Bundle` suffix. It renames the namespace, package, config alias and description, resets the
   changelog, refreshes `composer-ci.lock` and fails if anything named after the template is left.
3. The Infection thresholds in `checks.yml` are the template's: re-measure them (`make infection`) for the new bundle.
   A `vendor/` installed before `bin/init` has the old namespace: rerun `COMPOSER=composer-ci.json composer install`.
   Then replace the `Greet` example with real code, review `git diff`, then `git add -A && git commit -m "init commit"`.
4. Green CI, then release `v1.0.0` as usual and submit the repository on [Packagist](https://packagist.org/packages/submit)
   (the vendor `msstc4symfony` is already there; Packagist adds the update webhook itself). Other packages of the
   family install from Packagist, so `composer.json` needs no `repositories`.
<!-- init:end -->

## Compatibility

| Bundle | PHP  | Symfony  |
|--------|------|----------|
| 1.x    | 8.2+ | 7.4, 8.x |

Symfony 8.x needs PHP 8.4; on PHP 8.2 and 8.3 Composer installs Symfony 7.4.

## Installation

```sh
composer require msstc4symfony/skeleton-bundle
```

Symfony Flex registers the bundle automatically; without Flex add it to `config/bundles.php`:

```php
Msstc4Symfony\SkeletonBundle\SkeletonBundle::class => ['all' => true],
```

## Configuration

```yaml
msstc4symfony_skeleton:
    greeting: Hello   # non-empty string
```

## Usage

```php
use Msstc4Symfony\SkeletonBundle\Application\Greeting\Greet\Action;
use Msstc4Symfony\SkeletonBundle\Application\Greeting\Greet\Input;

final readonly class Welcome
{
    public function __construct(private Action $greet)
    {
    }

    public function __invoke(): string
    {
        return ($this->greet)(new Input('Ada'))->message; // "Hello, Ada!"
    }
}
```

## Layers

`src/` follows the canonical layout of [bundle-standard](https://github.com/msstc4symfony/bundle-standard)
(`templates/deptrac.yaml`). The list is closed — `verify-standard` rejects any other directory:

- `Domain/` — data in `Entity/`, `Document/`, `ValueObject/`, `Enum/`, `Event/`, `Repository/`, `DocumentRepository/`;
  operations in `Service/`, `Helper/`, `Specification/`;
- `Application/`, `Infrastructure/`, `Presentation/`, `Framework/`;
- `DependencyInjection/` (compiler passes in `CompilerPass/`);
- `Resources/` (configuration only, no classes) and the bundle class `<Name>Bundle.php`.

Empty layers need no directory. `deptrac.yaml` starts with the full canonical ruleset; narrow it as the bundle's
layers settle, never widen it.

## Quality gate

CI (`.github/workflows/checks.yml`) calls the reusable workflow of
[bundle-standard](https://github.com/msstc4symfony/bundle-standard) on every push, pull request and weekly:

- standard compliance (`verify-standard`: tool configs byte-identical to the standard, canonical layers);
- `php -l`, PHPStan level 10 with strict rules, the Symfony extension and
  [`msstc4php/phpstan-rules`](https://github.com/msstc4php/phpstan-rules) (layer-aware disallowed calls, no domain
  mutators from Presentation), PHP-CS-Fixer, Rector, deptrac;
- `composer validate --strict` and `composer audit`;
- PHPUnit on PHP 8.2–8.5 × Symfony 7.4 / 8.x, lowest dependencies, and a run without optional libraries;
- Roave BC check against the last tag, Infection with MSI thresholds.

Dependabot proposes Composer and GitHub Actions updates weekly.

## Local development

```sh
make install-ci                        # composer-ci.json profile with every CI tool
COMPOSER=composer-ci.json make check   # lint, PHPStan, CS, composer validate/audit, Rector, deptrac
make test                              # unit + integration
```

To develop against sibling checkouts, keep a git-ignored `composer-local.json` with `path` repositories
(`"url": "../metrics-bundle"`) and run `COMPOSER=composer-local.json composer install`; never commit it.

## License

MIT — see [LICENSE](LICENSE).
