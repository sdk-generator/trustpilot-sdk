<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs\Review;

use \SDKRuntime\Models\DTO;

final class Consumer extends DTO
{
    public string $displayName;

    public string $id;
}
