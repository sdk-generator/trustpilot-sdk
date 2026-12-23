<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\ReviewListResponseReviews;

final class ReviewListResponse extends DTO
{
    public string $nextPageToken;

    public ReviewListResponseReviews $reviews;

    public int $totalNumberOfReviews;
}
