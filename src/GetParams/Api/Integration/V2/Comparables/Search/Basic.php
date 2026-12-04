<?php

declare(strict_types=1);

namespace UdaSDK\GetParams\Api\Integration\V2\Comparables\Search;

final class Basic extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'address' => 'address',
            'area' => 'area',
            'ascending' => 'ascending',
            'asset_id' => 'asset_id',
            'build_status_id' => 'build_status_id',
            'cadastral_ref' => 'cadastral_ref',
            'comparison_type' => 'comparison_type',
            'construction_year' => 'construction_year',
            'dates_range' => 'dates_range',
            'distance' => 'distance',
            'distribution_id' => 'distribution_id',
            'flag_potencial_promotion' => 'flag_potencial_promotion',
            'floor' => 'floor',
            'garage' => 'garage',
            'has_access_24h' => 'has_access_24h',
            'has_air_conditioner' => 'has_air_conditioner',
            'has_automatic_door' => 'has_automatic_door',
            'has_bathroom' => 'has_bathroom',
            'has_elevator' => 'has_elevator',
            'has_facade' => 'has_facade',
            'has_heating' => 'has_heating',
            'has_kitchen' => 'has_kitchen',
            'has_loading_dock' => 'has_loading_dock',
            'has_pool' => 'has_pool',
            'has_security' => 'has_security',
            'has_smoke_outlet' => 'has_smoke_outlet',
            'has_storage' => 'has_storage',
            'has_storefront' => 'has_storefront',
            'has_terrace' => 'has_terrace',
            'has_warehouse' => 'has_warehouse',
            'id_uda' => 'id_uda',
            'include_duplicates' => 'include_duplicates',
            'is_active' => 'is_active',
            'is_exterior' => 'is_exterior',
            'lat' => 'lat',
            'lon' => 'lon',
            'n_baths' => 'n_baths',
            'n_rooms' => 'n_rooms',
            'operation_type_id' => 'operation_type_id',
            'output' => 'output',
            'outside' => 'outside',
            'page_num' => 'page_num',
            'price' => 'price',
            'property_type_id' => 'property_type_id',
            'sort_by' => 'sort_by',
            'source_id' => 'source_id',
            'typology_type_id' => 'typology_type_id',
        ],
        'header' => [],
    ];

    public ?string $address;
    public ?string $area;
    public ?int $ascending;
    public ?int $asset_id;
    public ?string $build_status_id;
    public ?int $cadastral_ref;
    public ?string $comparison_type;
    public ?string $construction_year;
    public ?string $dates_range;
    public ?int $distance;
    public ?string $distribution_id;
    public ?int $flag_potencial_promotion;
    public ?string $floor;
    public ?int $garage;
    public ?int $has_access_24h;
    public ?int $has_air_conditioner;
    public ?int $has_automatic_door;
    public ?int $has_bathroom;
    public ?int $has_elevator;
    public ?int $has_facade;
    public ?int $has_heating;
    public ?int $has_kitchen;
    public ?int $has_loading_dock;
    public ?int $has_pool;
    public ?int $has_security;
    public ?int $has_smoke_outlet;
    public ?int $has_storage;
    public ?int $has_storefront;
    public ?int $has_terrace;
    public ?int $has_warehouse;
    public ?string $id_uda;
    public ?int $include_duplicates;
    public ?int $is_active;
    public ?int $is_exterior;
    public ?float $lat;
    public ?float $lon;
    public ?string $n_baths;
    public ?string $n_rooms;
    public ?int $operation_type_id;
    public ?string $output;
    public ?int $outside;
    public ?int $page_num;
    public ?string $price;
    public ?string $property_type_id;
    public ?string $sort_by;
    public ?string $source_id;
    public ?int $typology_type_id;
}
