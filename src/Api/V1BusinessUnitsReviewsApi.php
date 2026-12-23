<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\ReviewListResponse;
use \TrustpilotSDK\Query\GetBusinessUnitReviewsQuery;

final class V1BusinessUnitsReviewsApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        GetBusinessUnitReviewsQuery $query,
        ?Connector $connector = null,
    ): ReviewListResponse {
        /** @var ReviewListResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/business-units/{businessUnitId}/reviews',
            path: new UriParams(['businessUnitId' => $businessUnitId]),
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => ReviewListResponse::class, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
