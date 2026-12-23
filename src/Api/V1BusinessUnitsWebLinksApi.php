<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\Query\GetBusinessUnitWebLinksQuery;

final class V1BusinessUnitsWebLinksApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        GetBusinessUnitWebLinksQuery $query,
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/v1/business-units/{businessUnitId}/web-links',
            path: new UriParams(['businessUnitId' => $businessUnitId]),
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
