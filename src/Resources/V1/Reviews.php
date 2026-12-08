<?php

declare(strict_types=1);

namespace TrustpilotSDK\Resources\V1;

final class Reviews extends \TrustpilotSDK\Client
{
    private const array GET_BY_REVIEW_ID = [
        'method' => 'GET',
        'path' => '/v1/reviews/{reviewId}',
        'security' => [
            [
                'ApiKey' => [],
            ],
        ],
        'errors' => [
            404 => null,
        ],
        'errorResponses' => [
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\TrustpilotSDK\\DTOs\\Review2',
    ];

    /**
     * Get Review
     *
     * Fetch public review information by review ID.
     */
    public function getByReviewId(string $reviewId, ?\TrustpilotSDK\Params\Query\V1\Reviews\ByReviewId\Get $query = null): \TrustpilotSDK\DTOs\Review2
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \TrustpilotSDK\DTOs\Review2 $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_REVIEW_ID), path: ['reviewId' => $reviewId], query: $query);
        return $result;
    }
}
