<?php

declare(strict_types=1);

namespace TrustpilotSDK\Collections\CategoryListResponse;

/** @extends \TypedArray\TypedArray<\TrustpilotSDK\DTOs\CategoryListResponse\CategoriesDTO> */
final class CategoriesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \TrustpilotSDK\DTOs\CategoryListResponse\CategoriesDTO::class;
}
