<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1\Reviews\ByReviewId;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\Query\V1\Reviews\ByReviewId\WebLinks\Get;

final class WebLinksApi extends TrustpilotSDK
{
    public static function getByReviewId(
        string $reviewId,
        Get $query,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::GET,
            uri: '/v1/reviews/{reviewId}/web-links',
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
