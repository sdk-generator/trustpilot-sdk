<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BusinessUnitProfileContact extends DTO
{
    public string $email;

    public string $phone;
}
