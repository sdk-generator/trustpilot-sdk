<?php

declare(strict_types=1);

namespace TrustpilotSDK\Collections;

/** @extends \TypedArray\TypedArray<\TrustpilotSDK\DTOs\Review> */
final class ReviewArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \TrustpilotSDK\DTOs\Review::class;
}
