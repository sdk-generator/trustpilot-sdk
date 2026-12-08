<?php

declare(strict_types=1);

namespace TrustpilotSDK\Resources\V1\BusinessUnits\ByBusinessUnitId;

final class AllReviews extends \TrustpilotSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/business-units/{businessUnitId}/all-reviews',
        'security' => [
            [
                'ApiKey' => [],
            ],
        ],
        'responseType' => '\\TrustpilotSDK\\DTOs\\ReviewListResponse',
    ];

    /**
     * Get All Business Unit Reviews
     *
     * Retrieve paginated public reviews using pageToken cursor-based pagination, supporting up to 100,000 reviews.
     */
    public function get(string $businessUnitId, ?\TrustpilotSDK\Params\Query\V1\BusinessUnits\ByBusinessUnitId\AllReviews\Get $query = null): \TrustpilotSDK\DTOs\ReviewListResponse
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \TrustpilotSDK\DTOs\ReviewListResponse $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['businessUnitId' => $businessUnitId], query: $query);
        return $result;
    }
}
