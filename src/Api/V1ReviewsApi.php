<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\Review2;
use \TrustpilotSDK\Query\ApikeyQuery;

final class V1ReviewsApi extends TrustpilotSDK
{
    public static function getByReviewId(
        string $reviewId,
        ApikeyQuery $query,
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
