<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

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
