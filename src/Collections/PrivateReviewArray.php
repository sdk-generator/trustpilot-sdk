<?php

declare(strict_types=1);

namespace TrustpilotSDK\Collections;

/** @extends \TypedArray\TypedArray<\TrustpilotSDK\DTOs\PrivateReview> */
final class PrivateReviewArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \TrustpilotSDK\DTOs\PrivateReview::class;
}
