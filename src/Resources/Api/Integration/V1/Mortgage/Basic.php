<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Integration\V1\Mortgage;

final class Basic extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/integration/v1/mortgage/basic',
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
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\DTOs\\MortgagePreApproval',
    ];

    /**
     * Pre-approval
     *
     * KPIs and property data for a cadastral reference, to evaluate whether
     * the asset meets the criteria for preliminary mortgage approval.
     */
    public function get(?\UdaSDK\GetParams\Api\Integration\V1\Mortgage\Basic $params = null): \UdaSDK\DTOs\MortgagePreApproval
    {
        /** @var \UdaSDK\DTOs\MortgagePreApproval $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
