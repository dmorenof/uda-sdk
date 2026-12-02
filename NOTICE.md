# Third-party API and trademark notices

This is an **independent, unofficial** client library. It is not affiliated with, endorsed by, or supported by uDA Real Estate Data, S.L.

- uDA and its service names belong to their owners; the MIT license grants no rights to them and does not sublicense the uDA API or its terms. This package is unrelated to the older, hand-written `urbandataanalytics` library.
- The contract in `contract/uda-pulse-api.json` was **rebuilt** on 2026-12-02 from the per-endpoint OpenAPI fragments published at <https://docs.urbandataanalytics.com> (Pulse API, Apidog), because uDA does not publish one document for this API. What was added or changed while rebuilding, and is therefore not the provider's word:
  - Security schemes (`BearerToken`, `APIKeyHeader`, `ConsumerId` / `ConsumerSecret`) come from the Getting Started guide; the fragments declare none. The token endpoints take the consumer id and secret as credentials instead of plain headers. Accepting the master key on the token endpoints is a reading of that guide, not verified.
  - Answers documented as a free object or a string with an example (indicators, mortgage pre-approval, usage, applications, tokens) are typed from those examples. Schemas whose description says "Inferred" are of this kind.
  - The optional JSON body that the documentation declares on `GET .../comparables/search/transactions` is left out.
  - Example values and Apidog extensions (`x-apidog-*`) are dropped; descriptions are shortened.
- The older `https://api.urbandataanalytics.com/openapi.json` ("Pulse-API (PRO)" 0.0.1), used by version 0.1.x of this SDK, still answers, but it marks every operation deprecated and declares no models.
- Using the API requires an API key from uDA and compliance with its terms.
- Provided without warranty.
