# Соглашения

- Use-case — каталог `src/Application/<Aggregate>/<UseCase>/` с `Action` (`final readonly`, `__invoke(Input): Output`),
  `Input` (инварианты в конструкторе) и `Output`.
- Тесты: `tests/Unit/<путь класса>`; `tests/Integration` — реальный `ContainerBuilder` через
  `TestContainer::compile($config)`, `MakeBundleServicesPublicPass` открывает сервисы бандла.
- Файлы инструментов байт-в-байт из `bundle-standard/templates`; менять их можно только в стандарте. Исключения:
  `phpstan.dist.neon` — свой `level:` (здесь 10, в шаблоне 9); `deptrac.yaml` — значение `BundleRoot` и
  комментарии (сравнивается разобранный YAML), ruleset можно сузить.
- `msstc4php/phpstan-rules` в `composer-ci.json` подключается `phpstan/extension-installer` сам; его `allowIn` считает
  каноническую раскладку слоёв. Сработавшую проверку сначала исправляют в коде; осознанное исключение — точечной
  записью в `phpstan-baseline.neon` с причиной, а не правкой файлов из шаблона.
- Пакеты семейства ставятся с Packagist; `repositories` в `composer*.json` не нужны. Соседние чекауты — только через
  git-ignored `composer-local.json` с `path`-репозиториями.
- Коммиты — одна строка на английском, ≤ 20 слов; теги `vX.Y.Z`.

- `.github/dependabot.yml` is required by bundle-standard 4.5.0. Its `family` group bundles `msstc4symfony/*` and
  `msstc4php/*` updates into one PR. Dependabot reads `composer.json` only: bump the same constraint in
  `composer-ci.json` in that PR by hand.
