<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\BusinessUnitSearchResponse;
use \TrustpilotSDK\Query\SearchBusinessUnitsQuery;

final class V1BusinessUnitsSearchApi extends TrustpilotSDK
{
    public static function get(
        SearchBusinessUnitsQuery $query,
        ?Connector $connector = null,
    ): BusinessUnitSearchResponse {
        /** @var BusinessUnitSearchResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/business-units/search',
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => BusinessUnitSearchResponse::class, 400 => null, 401 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
