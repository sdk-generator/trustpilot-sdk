<?php
declare(strict_types=1);

namespace TrustpilotSDK\Collections;

use \TrustpilotSDK\DTO\Review2;
use \TypedArray\TypedCollection;

final class GetLatestReviewsResponse200Reviews extends TypedCollection
{
    protected Review2 $type;
}
