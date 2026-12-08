<?php

declare(strict_types=1);

namespace TrustpilotSDK\Params\Query\V1\BusinessUnits\Search;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'apikey',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'apikey' => 'apikey',
            'country' => 'country',
            'name' => 'name',
            'page' => 'page',
            'perPage' => 'perPage',
        ],
    ];

    protected const array VALIDATION = [
        'perPage' => [
            'maximum' => 100,
        ],
    ];

    public string $apikey;
    public ?string $country;
    public ?string $name;
    public ?int $page;
    public ?int $perPage {
        set {
            $this->assigning('perPage', $value);
            $this->perPage = $value;
        }
    }

    public function __construct(string $apikey, string|null|\SDKGenerator\Runtime\Omitted $country = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->apikey = $apikey;
        if ($country !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->country = $country;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($perPage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->perPage = $perPage;
        }
        $this->validateLevel('request');
    }
}
