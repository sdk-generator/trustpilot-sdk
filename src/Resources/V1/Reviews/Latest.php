<?php

declare(strict_types=1);

namespace TrustpilotSDK\Resources\V1\Reviews;

final class Latest extends \TrustpilotSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/reviews/latest',
        'security' => [
            [
                'ApiKey' => [],
            ],
        ],
        'responseType' => '\\TrustpilotSDK\\Responses\\V1\\Reviews\\Latest\\Get',
    ];

    /**
     * Get Latest Reviews
     *
     * Gets the latest reviews written in a specific language.
     */
    public function get(?\TrustpilotSDK\Params\Query\V1\Reviews\Latest\Get $query = null): \TrustpilotSDK\Responses\V1\Reviews\Latest\Get
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \TrustpilotSDK\Responses\V1\Reviews\Latest\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
