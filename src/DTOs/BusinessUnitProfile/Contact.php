<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs\BusinessUnitProfile;

use \SDKRuntime\Models\DTO;

final class Contact extends DTO
{
    public string $email;

    public string $phone;
}
