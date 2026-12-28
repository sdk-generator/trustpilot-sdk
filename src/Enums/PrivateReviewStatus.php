<?php
declare(strict_types=1);

namespace TrustpilotSDK\Enums;

enum PrivateReviewStatus: string
{
    case Active = 'active';
    case Archived = 'archived';
}
