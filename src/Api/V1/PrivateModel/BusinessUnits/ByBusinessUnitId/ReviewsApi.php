<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1\PrivateModel\BusinessUnits\ByBusinessUnitId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\PrivateReviewListResponse;
use \TrustpilotSDK\Query\V1\PrivateModel\BusinessUnits\ByBusinessUnitId\Reviews\Get;

final class ReviewsApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): PrivateReviewListResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v1/private/business-units/{businessUnitId}/reviews',
            path: new UriParams(['businessUnitId' => $businessUnitId]),
            query: $query,
            requirements: [
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => PrivateReviewListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
