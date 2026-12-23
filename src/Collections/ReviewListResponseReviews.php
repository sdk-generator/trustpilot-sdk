<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTOs\Review;
use \TypedArray\TypedCollection;

final class ReviewListResponseReviews extends TypedCollection
{
    protected Review $type;
}
