<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BusinessUnitProfileNumberOfReviews extends DTO
{
    public int $fiveStars;

    public int $fourStars;

    public int $oneStar;

    public int $threeStars;

    public int $total;

    public int $twoStars;
}
