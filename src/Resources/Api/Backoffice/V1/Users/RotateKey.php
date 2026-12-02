<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\Users;

final class RotateKey extends \UdaSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/backoffice/v1/users/rotate-key',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'responseType' => '\\UdaSDK\\Responses\\Api\\Backoffice\\V1\\Users\\RotateKey\\Post',
    ];

    /**
     * Rotate Key (User)
     *
     * Generates a new master API Key and invalidates the old one.
     */
    public function post(): \UdaSDK\Responses\Api\Backoffice\V1\Users\RotateKey\Post
    {
        /** @var \UdaSDK\Responses\Api\Backoffice\V1\Users\RotateKey\Post $result */
        $result = $this->executeOperation(self::operation(self::POST));
        return $result;
    }
}
