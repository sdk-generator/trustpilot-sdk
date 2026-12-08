<?php

declare(strict_types=1);

namespace TrustpilotSDK\Params\Query\V1\Reviews\Latest;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'apikey',
        'count',
        'language',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'apikey' => 'apikey',
            'count' => 'count',
            'filterUsersWithoutImages' => 'filterUsersWithoutImages',
            'language' => 'language',
            'locale' => 'locale',
        ],
    ];

    protected const array VALIDATION = [
        'count' => [
            'maximum' => 100,
        ],
    ];

    public string $apikey;
    public int $count {
        set {
            $this->assigning('count', $value);
            $this->count = $value;
        }
    }
    public ?bool $filterUsersWithoutImages;
    public string $language;
    public ?string $locale;

    public function __construct(string $apikey, int $count, string $language, bool|null|\SDKGenerator\Runtime\Omitted $filterUsersWithoutImages = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $locale = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->apikey = $apikey;
        $this->count = $count;
        if ($filterUsersWithoutImages !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterUsersWithoutImages = $filterUsersWithoutImages;
        }
        $this->language = $language;
        if ($locale !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->locale = $locale;
        }
        $this->validateLevel('request');
    }
}
