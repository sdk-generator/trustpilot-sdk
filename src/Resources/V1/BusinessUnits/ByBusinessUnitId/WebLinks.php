<?php

declare(strict_types=1);

namespace TrustpilotSDK\Resources\V1\BusinessUnits\ByBusinessUnitId;

final class WebLinks extends \TrustpilotSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/business-units/{businessUnitId}/web-links',
        'security' => [
            [
                'ApiKey' => [],
            ],
        ],
        'responseType' => '\\stdClass',
    ];

    /**
     * Get Business Unit Web Links
     *
     * Obtain links to the business unit's public profile page on Trustpilot.
     */
    public function get(string $businessUnitId, ?\TrustpilotSDK\Params\Query\V1\BusinessUnits\ByBusinessUnitId\WebLinks\Get $query = null): \stdClass
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['businessUnitId' => $businessUnitId], query: $query);
        return $result;
    }
}
