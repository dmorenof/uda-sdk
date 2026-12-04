<?php

declare(strict_types=1);

namespace UdaSDK\GetParams\Api\Integration\V2\Cadastral;

final class Reference extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'reference',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'reference' => 'reference',
        ],
        'header' => [],
    ];

    public string $reference;
}
