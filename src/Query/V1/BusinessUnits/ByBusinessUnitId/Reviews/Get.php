<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query\V1\BusinessUnits\ByBusinessUnitId\Reviews;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;
use \TrustpilotSDK\Collections\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\Query\Stars;
use \TrustpilotSDK\Enums\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\QueryOrderBy;

final class Get extends QueryParams
{
    #[Required]
    public string $apikey;

    public string $language;

    public QueryOrderBy $orderBy;

    public int $page;

    #[Range(max: 100)]
    public int $perPage;

    public Stars $stars;
}
