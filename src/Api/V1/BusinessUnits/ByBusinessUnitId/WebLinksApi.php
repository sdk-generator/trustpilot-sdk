<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1\BusinessUnits\ByBusinessUnitId;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\Query\V1\BusinessUnits\ByBusinessUnitId\WebLinks\Get;

final class WebLinksApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        Get $query,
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
