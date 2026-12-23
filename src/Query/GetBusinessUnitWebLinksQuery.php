<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetBusinessUnitWebLinksQuery extends QueryParams
{
    #[Required]
    public string $apikey;

    public string $locale;
}
