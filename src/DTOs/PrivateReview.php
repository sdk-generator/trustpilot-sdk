<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTOs;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\DTOs\PrivateReview\{BusinessUnit, Consumer};
use \TrustpilotSDK\Enums\PrivateReviewStatus;

final class PrivateReview extends DTO
{
    public BusinessUnit $businessUnit;

    public Consumer $consumer;

    public string $createdAt;

    public string $id;

    public string $language;

    #[Range(min: 1, max: 5)]
    public int $stars;

    public PrivateReviewStatus $status;

    public string $text;

    public string $title;

    public string $updatedAt;

    public string $verificationLevel;

    public string $orderId;
}
