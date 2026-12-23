<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;
use \TrustpilotSDK\Collections\GetBusinessUnitReviewsQueryStars;
use \TrustpilotSDK\Enums\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\QueryOrderBy;

final class GetBusinessUnitReviewsQuery extends QueryParams
{
    #[Required]
    public string $apikey;

    public string $language;

    public QueryOrderBy $orderBy;

    public int $page;

    #[Range(max: 100)]
    public int $perPage;

    public GetBusinessUnitReviewsQueryStars $stars;
}
