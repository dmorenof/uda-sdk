<?php

declare(strict_types=1);

namespace UdaSDK\Api\Integration\V2\Comparables\Search;

final class Basic extends \UdaSDK\PulseAPISDK
{
    /** GET /api/integration/v2/comparables/search/basic [operationId: query_basic_api_integration_v2_comparables_search_basic_get] */
    /**
     * Search comparables
     *
     * Searches comparable assets by filters, for valuation, benchmarking or market analysis.
     */
    public static function get(?\UdaSDK\GetParams\Api\Integration\V2\Comparables\Search\Basic $params = null): \UdaSDK\DTOs\ComparablesResultsBasic
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Integration\V2\Comparables\Search\Basic::class)->get($params);
    }
}
