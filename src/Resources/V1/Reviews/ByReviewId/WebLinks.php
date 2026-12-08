<?php

declare(strict_types=1);

namespace TrustpilotSDK\Resources\V1\Reviews\ByReviewId;

final class WebLinks extends \TrustpilotSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/reviews/{reviewId}/web-links',
        'security' => [
            [
                'ApiKey' => [],
            ],
        ],
    ];

    /**
     * Get Review Web Links
     *
     * Retrieve public Trustpilot page URLs for a specific review.
     */
    public function get(string $reviewId, ?\TrustpilotSDK\Params\Query\V1\Reviews\ByReviewId\WebLinks\Get $query = null): void
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        $this->executeInputs(self::operation(self::GET), path: ['reviewId' => $reviewId], query: $query);
        return;
    }
}
