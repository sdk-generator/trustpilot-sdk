<?php

declare(strict_types=1);

namespace TrustpilotSDK\Enums;

/**
 * Used by:
 * - PrivateReview.Status
 * - Review.Status
 * - Review_2.Status
 */
enum StatusEnum: string
{
    case Active = 'active';
    case Archived = 'archived';
}
