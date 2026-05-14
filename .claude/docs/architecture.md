# Architecture

## Layers

The codebase is laid out as a single layer under `src/` to start. DEPTRAC
(`deptrac.yaml`) enforces a baseline rule: code under `src/DependencyInjection/`
may reference the rest of `src/`, but not the other way around. The bundle
root class (`SkeletonBundle`) composes both.

As the bundle grows, split `src/` into named layers (e.g. `Application/`,
`Presentation/`, `Domain/`) and update `deptrac.yaml`'s `layers:` +
`ruleset:` accordingly. Add a deny rule whenever an inverse edge would be a
mistake — DEPTRAC is most useful when its rules are tight.

## Bundle entry points

- `src/SkeletonBundle.php` — extends `Symfony\Component\HttpKernel\Bundle\Bundle`.
  Returns the bundle's `Extension` via `getContainerExtension()`. Compiler
  passes go in `build()` when you have them.
- `src/DependencyInjection/SkeletonExtension.php` — loads
  `Resources/config/services.yaml` and processes user config (when you add
  a `Configuration` class).
- `src/Resources/config/services.yaml` — PSR-4 loads `src/` with
  `DependencyInjection/` excluded (Symfony loads that itself).

## Services

Default wiring is `autowire: true, autoconfigure: true`. Add an
`exclude:` entry to `services.yaml` for any directory you intend to
register via a compiler pass or factory, to prevent double-registration.

For tag-based discovery patterns (e.g. "every implementor of MyInterface
gets tagged automatically"), put `#[AutoconfigureTag('your.tag')]` on the
interface. Compiler passes can then read `findTaggedServiceIds('your.tag')`
in `process()`.

## Tests

Two PHPUnit testsuites are declared in `phpunit.xml.dist`:

- `unit` — pure `TestCase`, no kernel, fast.
- `integration` — boots `TestKernel` (microkernel pattern), exercises real
  container compilation + service resolution.

`tests/integration/Kernel/TestKernel.php` is the source of truth for how
the bundle boots under test conditions. See `testing.md` for the kernel's
quirks (handle_all_throwables, NullLogger override, etc.) and the rationale
behind each.

## Where to add things

| You're adding... | Path |
|------------------|------|
| Domain logic | `src/<Layer>/` (introduce layer if needed) |
| HTTP controller | `src/Controller/`, then enable `configureRoutes()` in `TestKernel` |
| Console command | `src/Command/` — Symfony autoconfigure handles `#[AsCommand]` |
| Event listener / subscriber | `src/EventListener/` or `src/EventSubscriber/` |
| Compiler pass | `src/DependencyInjection/<Name>Pass.php`; register in `SkeletonBundle::build()` |
| Config option | extend `src/DependencyInjection/Configuration.php` (create when needed); processed in `SkeletonExtension::load()` |
| New service | `src/Service/` (or a more specific layer); autowired by `services.yaml` |
| Public constant / interface | top-level under `src/` or under a layer; document in this file |
