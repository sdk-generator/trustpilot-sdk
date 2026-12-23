<?php
declare(strict_types=1);

namespace TrustpilotSDK\Enums;

enum OrderBy: string
{
    case CreatedatAsc = 'createdat.asc';
    case CreatedatDesc = 'createdat.desc';
}
