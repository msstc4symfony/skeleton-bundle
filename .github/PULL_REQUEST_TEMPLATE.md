<!--
Thanks for opening a PR. Fill in the sections below; remove what's
genuinely irrelevant (don't pad with "N/A" everywhere).
-->

## What

<!-- One or two sentences. What does this PR change? -->

## Why

<!-- Motivation. Link the issue if there is one (`Fixes #123`). -->

## How

<!-- Implementation notes worth calling out: tradeoffs, alternatives
considered, anything reviewers would otherwise have to reverse-engineer
from the diff. Skip if the diff speaks for itself. -->

## Checklist

- [ ] `make check` passes locally
- [ ] `make test` passes locally
- [ ] `CHANGELOG.md` entry added under `[Unreleased]` (if user-visible)
- [ ] No new PHPStan baseline entries (or the reason is explained above)
- [ ] No new Rector skips / `@phpstan-ignore-line` comments (or the
      reason is explained above)
- [ ] Public API changes are called out as `BC break:` if applicable
