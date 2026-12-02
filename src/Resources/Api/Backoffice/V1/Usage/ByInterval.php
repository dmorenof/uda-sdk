<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\Usage;

final class ByInterval extends \UdaSDK\Client
{
    private const array GET_BY_ENTITY = [
        'method' => 'GET',
        'path' => '/api/backoffice/v1/usage/{interval}/{entity}',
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
        'responseType' => '\\UdaSDK\\Collections\\Api\\Backoffice\\V1\\Usage\\ByInterval\\ByEntity\\Get\\ByIntervalByEntityCollection',
    ];

    /**
     * Check usage
     *
     * Returns aggregated usage statistics for a given time interval and entity type.
     */
    public function getByEntity(\UdaSDK\PathParams\Api\Backoffice\V1\Usage\ByInterval\ByEntity $identifier, ?\UdaSDK\GetParams\Api\Backoffice\V1\Usage\ByInterval\ByEntity $params = null): \UdaSDK\Collections\Api\Backoffice\V1\Usage\ByInterval\ByEntity\Get\ByIntervalByEntityCollection
    {
        /** @var \UdaSDK\Collections\Api\Backoffice\V1\Usage\ByInterval\ByEntity\Get\ByIntervalByEntityCollection $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ENTITY), path: $identifier, parameters: $params);
        return $result;
    }
}
