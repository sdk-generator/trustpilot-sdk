<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\GetLatestReviewsResponse200Reviews;

final class GetLatestReviewsResponse200 extends DTO
{
    public GetLatestReviewsResponse200Reviews $reviews;
}
