<?php

declare(strict_types=1);

namespace TrustpilotSDK\Params\Query\V1\Reviews\ByReviewId\WebLinks;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'apikey',
        'locale',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'apikey' => 'apikey',
            'locale' => 'locale',
        ],
    ];

    public string $apikey;
    public string $locale;

    public function __construct(string $apikey, string $locale)
    {
        $this->apikey = $apikey;
        $this->locale = $locale;
        $this->validateLevel('request');
    }
}
