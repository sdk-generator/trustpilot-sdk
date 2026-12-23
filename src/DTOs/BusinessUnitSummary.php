<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\DTOs\BusinessUnitSummary\NumberOfReviews;

final class BusinessUnitSummary extends DTO
{
    public string $countryCode;

    public string $displayName;

    public string $id;

    public string $name;

    public NumberOfReviews $numberOfReviews;

    public float $stars;

    public float $trustScore;

    public string $websiteUrl;
}
