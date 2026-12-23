<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ApikeyQuery extends QueryParams
{
    #[Required]
    public string $apikey;
}
