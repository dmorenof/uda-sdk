<?php

declare(strict_types=1);

namespace UdaSDK\Resources\Api\Backoffice\V1\App;

final class ListResource extends \UdaSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/backoffice/v1/app/list',
        'security' => [
            [
                'BearerToken' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
        ],
        'responseType' => '\\UdaSDK\\Collections\\Api\\Backoffice\\V1\\App\\ListResource\\Get\\AppListResourceCollection',
    ];

    /**
     * List (Application)
     */
    public function get(): \UdaSDK\Collections\Api\Backoffice\V1\App\ListResource\Get\AppListResourceCollection
    {
        /** @var \UdaSDK\Collections\Api\Backoffice\V1\App\ListResource\Get\AppListResourceCollection $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }
}
