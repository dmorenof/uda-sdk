<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Integration\V1\Comparables\Search;

final class Transactions extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/integration/v1/comparables/search/transactions',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'errors' => [
            422 => '\\UdaSDK\\DTOs\\HTTPValidationError',
        ],
        'errorResponses' => [
            422 => [
                'type' => '\\UdaSDK\\DTOs\\HTTPValidationError',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\DTOs\\ComparablesResultsBasic',
    ];

    /**
     * Search comparables (Transactions)
     *
     * Searches closed transactions as comparables. The documentation also declares an optional JSON body on this GET, left out here.
     */
    public function get(?\UdaSDK\GetParams\Api\Integration\V1\Comparables\Search\Transactions $params = null): \UdaSDK\DTOs\ComparablesResultsBasic
    {
        /** @var \UdaSDK\DTOs\ComparablesResultsBasic $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
