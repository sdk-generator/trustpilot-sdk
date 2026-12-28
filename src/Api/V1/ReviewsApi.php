<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\Review2;
use \TrustpilotSDK\Query\V1\Reviews\ByReviewId\Get;

final class ReviewsApi extends TrustpilotSDK
{
    public static function getByReviewId(
        string $reviewId,
        Get $query,
        ?Connector $connector = null,
    ): Review2 {
        /** @var Review2 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/reviews/{reviewId}',
            path: new UriParams(['reviewId' => $reviewId]),
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => Review2::class, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
