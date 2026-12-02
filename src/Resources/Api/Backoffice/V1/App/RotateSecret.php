<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\App;

final class RotateSecret extends \UdaSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/backoffice/v1/app/rotate-secret',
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
     * Rotate Key (Application)
     */
    public function post(\UdaSDK\PostParams\Api\Backoffice\V1\App\RotateSecret $params): string
    {
        /** @var string $result */
        $result = $this->executeArguments(self::operation(self::POST), parameters: $params);
        return $result;
    }
}
