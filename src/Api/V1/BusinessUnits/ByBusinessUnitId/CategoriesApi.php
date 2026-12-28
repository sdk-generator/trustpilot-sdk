<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1\BusinessUnits\ByBusinessUnitId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\CategoryListResponse;
use \TrustpilotSDK\Query\V1\BusinessUnits\ByBusinessUnitId\Categories\Get;

final class CategoriesApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        Get $query,
        ?Connector $connector = null,
    ): CategoryListResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v1/business-units/{businessUnitId}/categories',
            path: new UriParams(['businessUnitId' => $businessUnitId]),
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => CategoryListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
