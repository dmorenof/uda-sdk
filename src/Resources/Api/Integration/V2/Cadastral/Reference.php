<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Integration\V2\Cadastral;

final class Reference extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/integration/v2/cadastral/reference',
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
        'responseType' => '\\UdaSDK\\DTOs\\CadastralOutput',
    ];

    /**
     * Cadastral by Reference
     *
     * Detailed information about a cadastral reference.
     */
    public function get(\UdaSDK\GetParams\Api\Integration\V2\Cadastral\Reference $params): \UdaSDK\DTOs\CadastralOutput
    {
        /** @var \UdaSDK\DTOs\CadastralOutput $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
