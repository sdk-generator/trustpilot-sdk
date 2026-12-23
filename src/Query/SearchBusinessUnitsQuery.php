<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class SearchBusinessUnitsQuery extends QueryParams
{
    #[Required]
    public string $apikey;

    public string $country;

    public string $name;

    public int $page;

    #[Range(max: 100)]
    public int $perPage;
}
