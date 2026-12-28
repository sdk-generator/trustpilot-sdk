<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query\V1\BusinessUnits\ByBusinessUnitId\AllReviews;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $apikey;

    public string $pageToken;

    #[Range(max: 100)]
    public int $perPage;
}
