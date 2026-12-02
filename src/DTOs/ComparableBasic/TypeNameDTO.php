<?php

declare(strict_types=1);

namespace UdaSDK\DTOs\ComparableBasic;

final class TypeNameDTO extends \Dmorenof\SdkRuntime\AnyOf
{
    protected const array TYPES = [\UdaSDK\DTOs\NameDTOVariant1DTO::class, 'string', 'null'];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'object',
        ],
        [
            'kind' => 'string',
        ],
        [
            'kind' => 'null',
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [];
}
