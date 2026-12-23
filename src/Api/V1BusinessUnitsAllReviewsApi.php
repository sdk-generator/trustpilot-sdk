<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\ReviewListResponse;
use \TrustpilotSDK\Query\GetAllBusinessUnitReviewsQuery;

final class V1BusinessUnitsAllReviewsApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        GetAllBusinessUnitReviewsQuery $query,
        ?Connector $connector = null,
    ): ReviewListResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v1/business-units/{businessUnitId}/all-reviews',
            path: new UriParams(['businessUnitId' => $businessUnitId]),
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => ReviewListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
