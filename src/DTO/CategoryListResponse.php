<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\CategoryListResponseCategories;

final class CategoryListResponse extends DTO
{
    public CategoryListResponseCategories $categories;
}
