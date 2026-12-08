<?php

declare(strict_types=1);

namespace TrustpilotSDK\Resources\V1\Reviews\ByReviewId;

final class Likes extends \TrustpilotSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/reviews/{reviewId}/likes',
        'security' => [
            [
                'ApiKey' => [],
            ],
        ],
    ];

    /**
     * Get Review Likes
     *
     * Gets the list of consumers who have liked the review.
     */
    public function get(string $reviewId, ?\TrustpilotSDK\Params\Query\V1\Reviews\ByReviewId\Likes\Get $query = null): void
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        $this->executeInputs(self::operation(self::GET), path: ['reviewId' => $reviewId], query: $query);
        return;
    }
}
