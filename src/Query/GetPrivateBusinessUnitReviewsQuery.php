<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetPrivateBusinessUnitReviewsQuery extends QueryParams
{
    public int $page;

    public int $perPage;
}
