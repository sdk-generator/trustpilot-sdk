<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\PrivateReviewListResponse;
use \TrustpilotSDK\Query\GetPrivateBusinessUnitReviewsQuery;

final class V1PrivateBusinessUnitsReviewsApi extends TrustpilotSDK
{
    public static function getByBusinessUnitId(
        string $businessUnitId,
        ?GetPrivateBusinessUnitReviewsQuery $query = null,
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
