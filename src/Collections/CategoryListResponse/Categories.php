<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections\CategoryListResponse;

use \TrustpilotSDK\DTOs\CategoryListResponse\Categories\Item;
use \TypedArray\TypedCollection;

final class Categories extends TypedCollection
{
    protected Item $type;
}
