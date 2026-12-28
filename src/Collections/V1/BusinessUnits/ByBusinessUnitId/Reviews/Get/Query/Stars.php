<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\Query;

use \TrustpilotSDK\Enums\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\QueryStars;
use \TypedArray\TypedCollection;

final class Stars extends TypedCollection
{
    protected QueryStars $type;
}
