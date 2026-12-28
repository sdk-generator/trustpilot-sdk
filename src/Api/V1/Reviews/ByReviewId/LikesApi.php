<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1\Reviews\ByReviewId;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\Query\V1\Reviews\ByReviewId\Likes\Get;

final class LikesApi extends TrustpilotSDK
{
    public static function getByReviewId(
        string $reviewId,
        Get $query,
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
