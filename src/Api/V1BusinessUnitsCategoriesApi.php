<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\CategoryListResponse;
use \TrustpilotSDK\Query\ApikeyQuery;

final class V1BusinessUnitsCategoriesApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        ApikeyQuery $query,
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
