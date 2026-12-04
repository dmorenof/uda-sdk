<?php

declare(strict_types=1);

namespace UdaSDK\GetParams\Api\Backoffice\V1\Usage;

final class Limits extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'window' => 'window',
        ],
        'header' => [],
    ];

    public ?string $window;
}
