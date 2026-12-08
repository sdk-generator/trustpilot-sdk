<?php

declare(strict_types=1);

namespace TrustpilotSDK\Params\Query\V1\BusinessUnits\ByBusinessUnitId\AllReviews;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'apikey',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'apikey' => 'apikey',
            'pageToken' => 'pageToken',
            'perPage' => 'perPage',
        ],
    ];

    protected const array VALIDATION = [
        'perPage' => [
            'maximum' => 100,
        ],
    ];

    public string $apikey;
    public ?string $pageToken;
    public ?int $perPage {
        set {
            $this->assigning('perPage', $value);
            $this->perPage = $value;
        }
    }

    public function __construct(string $apikey, string|null|\SDKGenerator\Runtime\Omitted $pageToken = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->apikey = $apikey;
        if ($pageToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageToken = $pageToken;
        }
        if ($perPage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->perPage = $perPage;
        }
        $this->validateLevel('request');
    }
}
