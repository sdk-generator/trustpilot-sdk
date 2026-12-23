<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTO\PrivateReview;
use \TypedArray\TypedCollection;

final class PrivateReviewListResponseReviews extends TypedCollection
{
    protected PrivateReview $type;
}
