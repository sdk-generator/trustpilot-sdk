<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs\V1\Reviews\Latest\Get;

use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Collections\Review2Array;

final class Response200 extends DTO
{
    public Review2Array $reviews;
}
