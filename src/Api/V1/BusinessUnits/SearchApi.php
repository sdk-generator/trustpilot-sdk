<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1\BusinessUnits;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\BusinessUnitSearchResponse;
use \TrustpilotSDK\Query\V1\BusinessUnits\Search\Get;

final class SearchApi extends TrustpilotSDK
{
    public static function get(
        Get $query,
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
