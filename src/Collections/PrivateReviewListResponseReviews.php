<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTOs\PrivateReview;
use \TypedArray\TypedCollection;

final class PrivateReviewListResponseReviews extends TypedCollection
{
    protected PrivateReview $type;
}
