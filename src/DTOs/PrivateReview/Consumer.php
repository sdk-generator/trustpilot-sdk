<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs\PrivateReview;

use \SDKRuntime\Models\DTO;

final class Consumer extends DTO
{
    public string $displayName;

    public string $id;

    public string $email;
}
