<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\Query\ApikeyQuery;

final class V1ReviewsLikesApi extends TrustpilotSDK
{
    public static function getByReviewId(
        string $reviewId,
        ApikeyQuery $query,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::GET,
            uri: '/v1/reviews/{reviewId}/likes',
            path: new UriParams(['reviewId' => $reviewId]),
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => null],
            connector: self::connection($connector),
        );
    }
}
