<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTOs\Review;
use \TypedArray\TypedCollection;

final class ReviewArray extends TypedCollection
{
    protected Review $type;
}
