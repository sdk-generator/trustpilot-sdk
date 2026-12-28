<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTOs\BusinessUnitSummary;
use \TypedArray\TypedCollection;

final class BusinessUnitSummaryArray extends TypedCollection
{
    protected BusinessUnitSummary $type;
}
