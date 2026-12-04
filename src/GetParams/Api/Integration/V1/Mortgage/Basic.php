<?php

declare(strict_types=1);

namespace UdaSDK\GetParams\Api\Integration\V1\Mortgage;

final class Basic extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'reference' => 'reference',
        ],
        'header' => [],
    ];

    public ?string $reference;
}
