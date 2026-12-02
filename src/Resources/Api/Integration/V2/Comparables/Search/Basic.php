<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Integration\V2\Comparables\Search;

final class Basic extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/integration/v2/comparables/search/basic',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'errors' => [
            404 => '\\UdaSDK\\DTOs\\ErrorDetail',
            422 => '\\UdaSDK\\DTOs\\HTTPValidationError',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
            422 => [
                'type' => '\\UdaSDK\\DTOs\\HTTPValidationError',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\DTOs\\ComparablesResultsBasic',
    ];

    /**
     * Search comparables
     *
     * Searches comparable assets by filters, for valuation, benchmarking or market analysis.
     */
    public function get(?\UdaSDK\GetParams\Api\Integration\V2\Comparables\Search\Basic $params = null): \UdaSDK\DTOs\ComparablesResultsBasic
    {
        /** @var \UdaSDK\DTOs\ComparablesResultsBasic $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
