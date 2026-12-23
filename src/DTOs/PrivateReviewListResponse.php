<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\PrivateReviewListResponseReviews;

final class PrivateReviewListResponse extends DTO
{
    public PrivateReviewListResponseReviews $reviews;

    public int $totalNumberOfReviews;
}
