<?php
declare(strict_types=1);

namespace TrustpilotSDK\Query\V1\PrivateModel\BusinessUnits\ByBusinessUnitId\Reviews;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $page;

    public int $perPage;
}
