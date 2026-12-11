<?php

declare(strict_types=1);

namespace TrustpilotSDK\Enums;

/**
 * Used by:
 * - V1.BusinessUnits.ByBusinessUnitId.Reviews.Get.Query.OrderBy
 */
enum OrderByEnum: string
{
    case Createdatasc = 'createdat.asc';
    case Createdatdesc = 'createdat.desc';
}
