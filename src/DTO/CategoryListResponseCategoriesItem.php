<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CategoryListResponseCategoriesItem extends DTO
{
    public string $id;

    public string $name;
}
