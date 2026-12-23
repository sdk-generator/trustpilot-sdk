<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs\V1\Reviews\Latest\Get;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\GetLatestReviewsResponse200Reviews;

final class Response200 extends DTO
{
    public GetLatestReviewsResponse200Reviews $reviews;
}
