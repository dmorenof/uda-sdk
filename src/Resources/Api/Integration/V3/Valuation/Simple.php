<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Integration\V3\Valuation;

final class Simple extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/integration/v3/valuation/simple',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'errors' => [
            400 => '\\UdaSDK\\DTOs\\ErrorDetail',
            422 => '\\UdaSDK\\DTOs\\ErrorDetail',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
            422 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\DTOs\\ValuationResult',
    ];

    /**
     * Valuation
     *
     * Assesses the value of a property. The valuation aggregates two models:
     * ECO (comparables of the zone) and ML (machine learning on the asset's
     * features). Each model is rated from 1 (low reliability) to 4 (high
     * reliability).
     */
    public function get(?\UdaSDK\GetParams\Api\Integration\V3\Valuation\Simple $params = null): \UdaSDK\DTOs\ValuationResult
    {
        /** @var \UdaSDK\DTOs\ValuationResult $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
