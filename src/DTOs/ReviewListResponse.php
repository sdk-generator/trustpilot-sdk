<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\ReviewArray;

final class ReviewListResponse extends DTO
{
    public string $nextPageToken;

    public ReviewArray $reviews;

    public int $totalNumberOfReviews;
}
