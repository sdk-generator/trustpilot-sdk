<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BusinessUnitSummary extends DTO
{
    public string $countryCode;

    public string $displayName;

    public string $id;

    public string $name;

    public BusinessUnitSummaryNumberOfReviews $numberOfReviews;

    public float $stars;

    public float $trustScore;

    public string $websiteUrl;
}
