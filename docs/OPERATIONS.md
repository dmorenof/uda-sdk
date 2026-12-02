# uDA Pulse SDK for PHP: operations

17 operations. Each is a static method of a facade class (`UdaSDK\...`); configure the SDK once with `PulseAPISDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(ResourceClass::class)`.

| Area | Operation | HTTP | Path | Call |
| --- | --- | --- | --- | --- |
| Authentication | Generate Access Token | POST | `/api/backoffice/v1/create-token` | `Api\Backoffice\V1\CreateToken::post()` |
| Authentication | Generate Refresh Token | POST | `/api/backoffice/v1/refresh-token` | `Api\Backoffice\V1\RefreshToken::post()` |
| Authorization | Rotate Key (User) | POST | `/api/backoffice/v1/users/rotate-key` | `Api\Backoffice\V1\Users\RotateKey::post()` |
| Authorization | Register Application | POST | `/api/backoffice/v1/app/create` | `Api\Backoffice\V1\App\Create::post()` |
| Authorization | List (Application) | GET | `/api/backoffice/v1/app/list` | `Api\Backoffice\V1\App\ListResource::get()` |
| Authorization | Rotate Key (Application) | POST | `/api/backoffice/v1/app/rotate-secret` | `Api\Backoffice\V1\App\RotateSecret::post()` |
| Authorization | Revoke Key (Application) | POST | `/api/backoffice/v1/app/revoke` | `Api\Backoffice\V1\App\Revoke::post()` |
| Authorization | Activate Key (Application) | POST | `/api/backoffice/v1/app/activate` | `Api\Backoffice\V1\App\Activate::post()` |
| Usage | Check limits | GET | `/api/backoffice/v1/usage/limits` | `Api\Backoffice\V1\Usage\Limits::get()` |
| Usage | Check usage | GET | `/api/backoffice/v1/usage/{interval}/{entity}` | `Api\Backoffice\V1\Usage\ByInterval::getByEntity()` |
| Valuation | Valuation | GET | `/api/integration/v3/valuation/simple` | `Api\Integration\V3\Valuation\Simple::get()` |
| Indicators | Indicators | GET | `/api/integration/v2/indicators/basic` | `Api\Integration\V2\Indicators\Basic::get()` |
| Mortgage | Pre-approval | GET | `/api/integration/v1/mortgage/basic` | `Api\Integration\V1\Mortgage\Basic::get()` |
| Cadastral | Cadastral by Reference | GET | `/api/integration/v2/cadastral/reference` | `Api\Integration\V2\Cadastral\Reference::get()` |
| Cadastral | Advanced cadastral search | GET | `/api/integration/v2/cadastral/advanced` | `Api\Integration\V2\Cadastral\Advanced::get()` |
| Comparables | Search comparables | GET | `/api/integration/v2/comparables/search/basic` | `Api\Integration\V2\Comparables\Search\Basic::get()` |
| Comparables | Search comparables (Transactions) | GET | `/api/integration/v1/comparables/search/transactions` | `Api\Integration\V1\Comparables\Search\Transactions::get()` |
