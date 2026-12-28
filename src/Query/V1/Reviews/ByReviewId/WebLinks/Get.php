<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query\V1\Reviews\ByReviewId\WebLinks;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $apikey;

    #[Required]
    public string $locale;
}
