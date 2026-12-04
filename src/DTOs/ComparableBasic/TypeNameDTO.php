<?php

declare(strict_types=1);

namespace UdaSDK\DTOs\ComparableBasic;

final class TypeNameDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\UdaSDK\DTOs\NameDTOVariant1DTO::class, 'string', 'null'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
