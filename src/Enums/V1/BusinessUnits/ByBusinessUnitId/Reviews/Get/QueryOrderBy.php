<?php
declare(strict_types=1);

namespace TrustpilotSDK\Enums\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get;

enum QueryOrderBy: string
{
    case CreatedatAsc = 'createdat.asc';
    case CreatedatDesc = 'createdat.desc';
}
