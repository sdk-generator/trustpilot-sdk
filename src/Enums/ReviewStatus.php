<?php
declare(strict_types=1);

namespace TrustpilotSDK\Enums;

enum ReviewStatus: string
{
    case Active = 'active';
    case Archived = 'archived';
}
