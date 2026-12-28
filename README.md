# Trustpilot SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/trustpilot-sdk.svg)](https://packagist.org/packages/sdk-generator/trustpilot-sdk)

**Typed access to Trustpilot business profiles and reviews from PHP 8.4.**

Look up a company on Trustpilot, read its profile, categories and web links, and page through its public and private reviews with models that PHPStan understands, instead of decoding JSON arrays by hand.

> Unofficial. Not affiliated with, endorsed by or supported by Trustpilot. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/trustpilot-sdk:^0.5.0"
```

## Quick start

Find business units by name. The contract requires the same key as a parameter and a security scheme. Use one value for both and avoid logging the query string. Set `TRUSTPILOT_API_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;
use \TrustpilotSDK\Api\V1\BusinessUnits\SearchApi;
use \TrustpilotSDK\Query\V1\BusinessUnits\Search\Get as SearchQuery;

$key = getenv('TRUSTPILOT_API_KEY') ?: throw new RuntimeException('Set TRUSTPILOT_API_KEY.');
$connector = new Connector(
    SearchApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['ApiKey' => ApiKey::query('apikey', $key)]),
);

$query = new SearchQuery(['apikey' => $key, 'name' => 'example']);
$page = SearchApi::get($query, connector: $connector);
echo $page->totalNumberOfBusinesses, " matching businesses\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 11 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/trustpilot-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `TrustpilotSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\TrustpilotSDK\TrustpilotSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

11 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `business-units` | 6 |
| `reviews` | 4 |
| `private` | 1 |

## Good to know

- The contract is a transcription of Trustpilot's documentation published at apis.io (see NOTICE.md); Trustpilot itself publishes no OpenAPI file.
- The connector and typed query share one API key. Both declarations are required by the saved contract.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://developers.trustpilot.com/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
