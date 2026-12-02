<?php

declare(strict_types=1);

namespace UdaSDK\Api\Integration\V1\Comparables\Search;

final class Transactions extends \UdaSDK\PulseAPISDK
{
    /** GET /api/integration/v1/comparables/search/transactions [operationId: query_transactions_api_integration_v1_comparables_search_transactions_get] */
    /**
     * Search comparables (Transactions)
     *
     * Searches closed transactions as comparables. The documentation also declares an optional JSON body on this GET, left out here.
     */
    public static function get(?\UdaSDK\GetParams\Api\Integration\V1\Comparables\Search\Transactions $params = null): \UdaSDK\DTOs\ComparablesResultsBasic
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Integration\V1\Comparables\Search\Transactions::class)->get($params);
    }
}
