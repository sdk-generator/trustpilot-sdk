<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTOs\CategoryListResponse\Categories\Item;
use \TypedArray\TypedCollection;

final class CategoryListResponseCategories extends TypedCollection
{
    protected Item $type;
}
