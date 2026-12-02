<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\App;

final class Revoke extends \UdaSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/backoffice/v1/app/revoke',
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
        'responseType' => 'string',
    ];

    /**
     * Revoke Key (Application)
     */
    public function post(\UdaSDK\PostParams\Api\Backoffice\V1\App\Revoke $params): string
    {
        /** @var string $result */
        $result = $this->executeArguments(self::operation(self::POST), parameters: $params);
        return $result;
    }
}
