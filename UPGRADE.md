# Upgrade Guide

Notes for upgrading between **major** versions of this bundle. Minor
and patch releases are documented in [`CHANGELOG.md`](CHANGELOG.md) and
should not require code changes on the consumer side.

Each section lists:

- **Removed / renamed** — what no longer exists. Search-and-replace
  instructions go here.
- **Behavioural changes** — same API, different runtime behaviour.
- **Config changes** — keys under the bundle's DI root that moved,
  changed type, or got new defaults.
- **Dependency bumps** — minimum PHP / Symfony versions, dropped
  Symfony branches.

## Upgrading from 0.x to 1.0

_Nothing yet — the first stable release will populate this section._

<!--
Template for a future major bump, paste-as-is:

## Upgrading from N-1.x to N.0

### Removed / renamed

- `Some\Class::oldMethod()` → use `Some\Class::newMethod()` instead.
- Service `vendor.old_service_id` → `vendor.new_service_id`.

### Behavioural changes

- _none_

### Config changes

- `vendor.foo.timeout` → `vendor.foo.timeout_seconds` (now required).

### Dependency bumps

- PHP >= X.Y
- Symfony X.Y dropped.
-->
