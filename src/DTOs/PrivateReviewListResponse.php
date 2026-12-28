<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\PrivateReviewArray;

final class PrivateReviewListResponse extends DTO
{
    public PrivateReviewArray $reviews;

    public int $totalNumberOfReviews;
}
