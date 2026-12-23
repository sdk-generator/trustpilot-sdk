<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class GetLatestReviewsQuery extends QueryParams
{
    #[Required]
    public string $apikey;

    #[Required, Range(max: 100)]
    public int $count;

    public bool $filterUsersWithoutImages;

    #[Required]
    public string $language;

    public string $locale;
}
