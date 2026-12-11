<?php

declare(strict_types=1);

namespace TrustpilotSDK\Collections\BusinessUnit;

/** @extends \TypedArray\TypedArray<\TrustpilotSDK\DTOs\BusinessUnit\Summary> */
final class SummaryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \TrustpilotSDK\DTOs\BusinessUnit\Summary::class;
}
