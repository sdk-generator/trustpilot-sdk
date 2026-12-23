<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTO\BusinessUnitSummary;
use \TypedArray\TypedCollection;

final class BusinessUnitSearchResponseBusinesses extends TypedCollection
{
    protected BusinessUnitSummary $type;
}
