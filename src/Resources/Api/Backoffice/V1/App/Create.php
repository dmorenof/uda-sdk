<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\App;

final class Create extends \UdaSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/backoffice/v1/app/create',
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
        'responseType' => '\\UdaSDK\\DTOs\\ApplicationCreated',
        'requestBody' => [
            'type' => '\\UdaSDK\\DTOs\\ApplicationCreate',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Register Application
     *
     * Creates an application (consumer). A verification e-mail is sent; the consumer secret is shown once when the link is followed.
     */
    public function post(?\UdaSDK\DTOs\ApplicationCreate $payload = null): \UdaSDK\DTOs\ApplicationCreated
    {
        /** @var \UdaSDK\DTOs\ApplicationCreated $result */
        $result = func_num_args() > 0 ? $this->executeBody(self::operation(self::POST), $payload) : $this->executeArguments(self::operation(self::POST));
        return $result;
    }
}
