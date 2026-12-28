<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query\V1\BusinessUnits\ByBusinessUnitId\Profileinfo;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $apikey;
}
