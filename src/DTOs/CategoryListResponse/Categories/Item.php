<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs\CategoryListResponse\Categories;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $id;

    public string $name;
}
