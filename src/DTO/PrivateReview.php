<?php
declare(strict_types=1);

namespace TrustpilotSDK\DTO;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;
use \TrustpilotSDK\Enums\Status;

final class PrivateReview extends DTO
{
    public PrivateReviewBusinessUnit $businessUnit;

    public PrivateReviewConsumer $consumer;

    public string $createdAt;

    public string $id;

    public string $language;

    #[Range(min: 1, max: 5)]
    public int $stars;

    public Status $status;

    public string $text;

    public string $title;

    public string $updatedAt;

    public string $verificationLevel;

    public string $orderId;
}
