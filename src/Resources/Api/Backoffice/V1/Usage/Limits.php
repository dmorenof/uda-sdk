<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\Usage;

final class Limits extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/backoffice/v1/usage/limits',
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
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\Collections\\Api\\Backoffice\\V1\\Usage\\Limits\\Get\\UsageLimitsCollection',
    ];

    /**
     * Check limits
     *
     * Retrieves the usage limits and quotas configured for the current account or organization.
     */
    public function get(?\UdaSDK\GetParams\Api\Backoffice\V1\Usage\Limits $params = null): \UdaSDK\Collections\Api\Backoffice\V1\Usage\Limits\Get\UsageLimitsCollection
    {
        /** @var \UdaSDK\Collections\Api\Backoffice\V1\Usage\Limits\Get\UsageLimitsCollection $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
