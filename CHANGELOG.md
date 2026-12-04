# Changelog

## [0.4.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`UdaSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.3.0] — 2026-12-03

Regenerated with sdk-generator 1.19.0 on `sdk-generator/sdk-runtime` `^1.16.0`: the 3 anyOf/oneOf classes say which branch a value belongs to by its marks (JSON type, required members, members with a few fixed values) instead of carrying the schemas of the models they reach. The same branches are picked as before.

## [0.2.1] — 2026-12-03

New package name: `sdk-generator/uda-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/uda-sdk`. The package declares `replace: dmorenof/uda-sdk`, and `dmorenof/uda-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.2.0] — 2026-12-02

Breaking: the SDK now follows the current Pulse API (`/api/integration/...` and `/api/backoffice/...`) documented at docs.urbandataanalytics.com, instead of the older `openapi.json`, where every operation is deprecated. The contract is `contract/uda-pulse-api.json`, rebuilt from the documentation's per-endpoint specifications (see NOTICE.md); `contract/uda-openapi.json` and the classes generated from it are removed. 17 operations: valuation v3, indicators, cadastral by reference and advanced, comparables (listings and transactions), mortgage pre-approval, tokens, applications, usage. The facade is `PulseAPISDK` (it was `PulseAPIPROSDK`). Generated with sdk-generator 1.16.0 on sdk-runtime 1.14.2. Checked offline (generation, PHP syntax, mocked requests and answers); not run against the live service.

## [0.1.1] — 2026-11-25

Regenerated with sdk-generator 1.15.4: every collection and map says what it holds in its PHPDoc, so static analysis knows the type of each item (iterating a collection no longer gives `mixed` at PHPStan max). Requires `dmorenof/sdk-runtime` `^1.14.1`. Nothing changes at run time.

## [0.1.0] — 2026-11-25

First version, generated with sdk-generator 1.15.2 on sdk-runtime 1.13.0 from the contract in `contract/`. Checked against the contract (generation, PHPStan at the maximum level, serialization of requests); not exercised against the live service.
