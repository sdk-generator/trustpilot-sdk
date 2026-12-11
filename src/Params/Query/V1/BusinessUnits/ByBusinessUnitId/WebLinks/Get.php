<?php

declare(strict_types=1);

namespace TrustpilotSDK\Params\Query\V1\BusinessUnits\ByBusinessUnitId\WebLinks;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'apikey',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $apikey;
    public ?string $locale;

    public function __construct(string $apikey, string|null|\SDKGenerator\Runtime\Omitted $locale = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->apikey = $apikey;
        if ($locale !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->locale = $locale;
        }
        $this->validateLevel('request');
    }
}
