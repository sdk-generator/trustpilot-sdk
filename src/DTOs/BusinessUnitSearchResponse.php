<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\BusinessUnitSummaryArray;

final class BusinessUnitSearchResponse extends DTO
{
    public BusinessUnitSummaryArray $businesses;

    public int $currentPage;

    public int $perPage;

    public int $totalNumberOfBusinesses;
}
