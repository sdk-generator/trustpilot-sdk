<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\BusinessUnitProfile;
use \TrustpilotSDK\Query\ApikeyQuery;

final class V1BusinessUnitsProfileinfoApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        ApikeyQuery $query,
        ?Connector $connector = null,
    ): BusinessUnitProfile {
        /** @var BusinessUnitProfile $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/business-units/{businessUnitId}/profileinfo',
            path: new UriParams(['businessUnitId' => $businessUnitId]),
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => BusinessUnitProfile::class, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
