<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1;

final class RefreshToken extends \UdaSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/backoffice/v1/refresh-token',
        'security' => [
            [
                'ConsumerId' => [],
                'ConsumerSecret' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'errors' => [
            403 => '\\UdaSDK\\DTOs\\ErrorDetail',
        ],
        'errorResponses' => [
            403 => [
                'type' => '\\UdaSDK\\DTOs\\ErrorDetail',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\UdaSDK\\DTOs\\TokenResponse',
    ];

    /**
     * Generate Refresh Token
     *
     * Generate a new session token with original scopes.
     */
    public function post(): \UdaSDK\DTOs\TokenResponse
    {
        /** @var \UdaSDK\DTOs\TokenResponse $result */
        $result = $this->executeOperation(self::operation(self::POST));
        return $result;
    }
}
