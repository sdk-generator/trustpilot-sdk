# Trustpilot SDK for PHP: operations

[All 11 operations](#operation-index) are available under `TrustpilotSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Consumer`](../src/DTOs/Review/Consumer.php) in this SDK.

```php
use \TrustpilotSDK\DTOs\Review\Consumer;
```

## Enum example

Items of [`StarsList`](../src/Collections/V1/BusinessUnits/ByBusinessUnitId/Reviews/Get/Query/Stars.php) use [`QueryStars`](../src/Enums/V1/BusinessUnits/ByBusinessUnitId/Reviews/Get/QueryStars.php). This example uses the wire value `1`.

```php
use \TrustpilotSDK\Collections\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\Query\Stars as StarsList;
use \TrustpilotSDK\Enums\V1\BusinessUnits\ByBusinessUnitId\Reviews\Get\QueryStars;

$values = new StarsList([QueryStars::N1]);
```

## Operation index

| Operation | HTTP | Path | Method under `TrustpilotSDK\Api` |
| --- | --- | --- | --- |
| Search Business Units | GET | `/v1/business-units/search` | [`V1\BusinessUnits\SearchApi::get()`](../src/Api/V1/BusinessUnits/SearchApi.php#L15) |
| Get All Business Unit Reviews | GET | `/v1/business-units/{businessUnitId}/all-reviews` | [`V1\BusinessUnits\ByBusinessUnitId\AllReviewsApi::getByBusinessUnitId()`](../src/Api/V1/BusinessUnits/ByBusinessUnitId/AllReviewsApi.php#L16) |
| Get Business Unit Categories | GET | `/v1/business-units/{businessUnitId}/categories` | [`V1\BusinessUnits\ByBusinessUnitId\CategoriesApi::getByBusinessUnitId()`](../src/Api/V1/BusinessUnits/ByBusinessUnitId/CategoriesApi.php#L16) |
| Get Business Unit Profile | GET | `/v1/business-units/{businessUnitId}/profileinfo` | [`V1\BusinessUnits\ByBusinessUnitId\ProfileinfoApi::getByBusinessUnitId()`](../src/Api/V1/BusinessUnits/ByBusinessUnitId/ProfileinfoApi.php#L16) |
| Get Business Unit Reviews | GET | `/v1/business-units/{businessUnitId}/reviews` | [`V1\BusinessUnits\ByBusinessUnitId\ReviewsApi::getByBusinessUnitId()`](../src/Api/V1/BusinessUnits/ByBusinessUnitId/ReviewsApi.php#L16) |
| Get Business Unit Web Links | GET | `/v1/business-units/{businessUnitId}/web-links` | [`V1\BusinessUnits\ByBusinessUnitId\WebLinksApi::getByBusinessUnitId()`](../src/Api/V1/BusinessUnits/ByBusinessUnitId/WebLinksApi.php#L16) |
| Get Private Business Unit Reviews | GET | `/v1/private/business-units/{businessUnitId}/reviews` | [`V1\PrivateModel\BusinessUnits\ByBusinessUnitId\ReviewsApi::getByBusinessUnitId()`](../src/Api/V1/PrivateModel/BusinessUnits/ByBusinessUnitId/ReviewsApi.php#L16) |
| Get Latest Reviews | GET | `/v1/reviews/latest` | [`V1\Reviews\LatestApi::get()`](../src/Api/V1/Reviews/LatestApi.php#L15) |
| Get Review | GET | `/v1/reviews/{reviewId}` | [`V1\ReviewsApi::getByReviewId()`](../src/Api/V1/ReviewsApi.php#L16) |
| Get Review Likes | GET | `/v1/reviews/{reviewId}/likes` | [`V1\Reviews\ByReviewId\LikesApi::getByReviewId()`](../src/Api/V1/Reviews/ByReviewId/LikesApi.php#L14) |
| Get Review Web Links | GET | `/v1/reviews/{reviewId}/web-links` | [`V1\Reviews\ByReviewId\WebLinksApi::getByReviewId()`](../src/Api/V1/Reviews/ByReviewId/WebLinksApi.php#L14) |
