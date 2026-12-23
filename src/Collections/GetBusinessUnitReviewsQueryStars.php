<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\Enums\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\QueryStars;
use \TypedArray\TypedCollection;

final class GetBusinessUnitReviewsQueryStars extends TypedCollection
{
    protected QueryStars $type;
}
