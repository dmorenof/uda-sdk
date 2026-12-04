<?php

declare(strict_types=1);

namespace UdaSDK\PathParams\Api\Backoffice\V1\Usage\ByInterval;

final class ByEntity extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'entity',
        'interval',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'entity' => 'entity',
            'interval' => 'interval',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $entity;
    public \UdaSDK\Enums\Api\Backoffice\V1\Usage\ByInterval\ByEntity\Get\Path\PathIntervalEnum $interval;
}
