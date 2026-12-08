<?php

declare(strict_types=1);

namespace TrustpilotSDK\Params\Query\V1\Reviews\ByReviewId\Likes;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'apikey',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'apikey' => 'apikey',
        ],
    ];

    public string $apikey;

    public function __construct(string $apikey)
    {
        $this->apikey = $apikey;
        $this->validateLevel('request');
    }
}
