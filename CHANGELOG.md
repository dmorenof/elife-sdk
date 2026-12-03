# Changelog

## [0.1.1] — 2026-12-03

New package name: `sdk-generator/elife-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/elife-sdk`. The package declares `replace: dmorenof/elife-sdk`, and `dmorenof/elife-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.0] — 2026-12-03

First version, generated with sdk-generator (commit `b529879`, the work that adds RAML input for real APIs) on sdk-runtime ^1.14.1. Generated from eLife's published RAML with one correction (see `contract/SOURCE.md`). Checked by strict static analysis (PHPStan at the maximum level) and against the live service: 123 of 125 real calls answered as the description says before the correction, which covers the other 2.
