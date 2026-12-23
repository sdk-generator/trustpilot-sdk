<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ReviewConsumer extends DTO
{
    public string $displayName;

    public string $id;
}
