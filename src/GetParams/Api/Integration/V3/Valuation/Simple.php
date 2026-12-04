<?php

declare(strict_types=1);

namespace UdaSDK\GetParams\Api\Integration\V3\Valuation;

final class Simple extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'address' => 'address',
            'area' => 'area',
            'build_status' => 'build_status',
            'construction_type' => 'construction_type',
            'country' => 'country',
            'floor' => 'floor',
            'has_air_conditioner' => 'has_air_conditioner',
            'has_elevator' => 'has_elevator',
            'has_garage' => 'has_garage',
            'has_pool' => 'has_pool',
            'has_storage' => 'has_storage',
            'has_terrace' => 'has_terrace',
            'is_exterior' => 'is_exterior',
            'lat' => 'lat',
            'lon' => 'lon',
            'nbaths' => 'nbaths',
            'operation' => 'operation',
            'price_basis' => 'price_basis',
            'property_type' => 'property_type',
            'reference' => 'reference',
            'rooms' => 'rooms',
            'typology_type' => 'typology_type',
        ],
        'header' => [],
    ];

    public ?string $address;
    public ?float $area;
    public ?int $build_status;
    public ?int $construction_type;
    public ?string $country;
    public ?float $floor;
    public ?int $has_air_conditioner;
    public ?int $has_elevator;
    public ?int $has_garage;
    public ?int $has_pool;
    public ?int $has_storage;
    public ?int $has_terrace;
    public ?int $is_exterior;
    public ?float $lat;
    public ?float $lon;
    public ?int $nbaths;
    public ?int $operation;
    public ?\UdaSDK\Enums\Api\Integration\V3\Valuation\Simple\Get\Query\PriceBasisEnum $price_basis;
    public ?int $property_type;
    public ?string $reference;
    public ?int $rooms;
    public ?int $typology_type;
}
