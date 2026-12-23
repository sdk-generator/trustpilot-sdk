<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTO\CategoryListResponseCategoriesItem;
use \TypedArray\TypedCollection;

final class CategoryListResponseCategories extends TypedCollection
{
    protected CategoryListResponseCategoriesItem $type;
}
