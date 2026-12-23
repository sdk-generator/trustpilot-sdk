<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BusinessUnitProfile extends DTO
{
    public BusinessUnitProfileContact $contact;

    public string $countryCode;

    public string $displayName;

    public string $id;

    public string $name;

    public BusinessUnitProfileNumberOfReviews $numberOfReviews;

    public float $stars;

    public float $trustScore;

    public string $websiteUrl;
}
