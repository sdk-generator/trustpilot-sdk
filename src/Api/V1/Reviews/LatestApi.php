<?php
declare(strict_types=1);

namespace TrustpilotSDK\Api\V1\Reviews;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \TrustpilotSDK\TrustpilotSDK;
use \TrustpilotSDK\DTOs\V1\Reviews\Latest\Get\Response200;
use \TrustpilotSDK\Query\V1\Reviews\Latest\Get;

final class LatestApi extends TrustpilotSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v1/reviews/latest',
            query: $query,
            requirements: [
                [
                    'ApiKey' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
