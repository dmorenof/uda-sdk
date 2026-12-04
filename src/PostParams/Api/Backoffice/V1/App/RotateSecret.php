<?php

declare(strict_types=1);

namespace UdaSDK\PostParams\Api\Backoffice\V1\App;

final class RotateSecret extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'consumer_id',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'consumer_id' => 'consumer_id',
        ],
        'header' => [],
    ];

    public string $consumer_id;
}
