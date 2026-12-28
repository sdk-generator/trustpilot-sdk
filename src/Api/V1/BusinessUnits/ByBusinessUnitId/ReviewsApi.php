<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1\BusinessUnits\ByBusinessUnitId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\ReviewListResponse;
use \TrustpilotSDK\Query\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get;

final class ReviewsApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        Get $query,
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
