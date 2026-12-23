<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTO\GetLatestReviewsResponse200;
use \TrustpilotSDK\Query\GetLatestReviewsQuery;

final class V1ReviewsLatestApi extends TrustpilotSDK
{
    public static function get(
        GetLatestReviewsQuery $query,
        ?Connector $connector = null,
    ): GetLatestReviewsResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v1/reviews/latest',
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => GetLatestReviewsResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
