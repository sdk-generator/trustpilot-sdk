<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\CategoryListResponse\Categories;

final class CategoryListResponse extends DTO
{
    public Categories $categories;
}
