<?php

declare(strict_types=1);

namespace TrustpilotSDK\Params\Query\V1\BusinessUnits\ByBusinessUnitId\Reviews;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'apikey',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'apikey' => 'apikey',
            'language' => 'language',
            'orderBy' => 'orderBy',
            'page' => 'page',
            'perPage' => 'perPage',
            'stars' => 'stars',
        ],
    ];

    protected const array SERIALIZATION = [
        'stars' => 'multi',
    ];

    protected const array VALIDATION = [
        'perPage' => [
            'maximum' => 100,
        ],
        'stars' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'enum' => [
                        1,
                        2,
                        3,
                        4,
                        5,
                    ],
                ],
            ],
        ],
    ];

    public string $apikey;
    public ?string $language;
    public ?\TrustpilotSDK\Enums\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\Query\OrderByEnum $orderBy;
    public ?int $page;
    public ?int $perPage {
        set {
            $this->assigning('perPage', $value);
            $this->perPage = $value;
        }
    }
    /** @var list<int>|null */
    public ?array $stars;

    /**
     * @param list<int>|null|\SDKGenerator\Runtime\Omitted $stars
     */
    public function __construct(string $apikey, string|null|\SDKGenerator\Runtime\Omitted $language = \SDKGenerator\Runtime\Omitted::Value, \TrustpilotSDK\Enums\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\Query\OrderByEnum|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $stars = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->apikey = $apikey;
        if ($language !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->language = $language;
        }
        if ($orderBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderBy = $orderBy;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($perPage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->perPage = $perPage;
        }
        if ($stars !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->stars = $stars;
        }
        $this->validateLevel('request');
    }
}
