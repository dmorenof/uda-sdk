<?php

declare(strict_types=1);

namespace UdaSDK\GetParams\Api\Integration\V2\Indicators;

final class Basic extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'address' => 'address',
            'ascending' => 'ascending',
            'category' => 'category',
            'construction_type' => 'construction_type',
            'end_date' => 'end_date',
            'geometry' => 'geometry',
            'lat' => 'lat',
            'limit' => 'limit',
            'lon' => 'lon',
            'operation' => 'operation',
            'page_num' => 'page_num',
            'period_code' => 'period_code',
            'property_type' => 'property_type',
            'resolution' => 'resolution',
            'sort_by' => 'sort_by',
            'start_date' => 'start_date',
            'subtypology_type' => 'subtypology_type',
            'typology_type' => 'typology_type',
        ],
        'header' => [],
    ];

    public ?string $address;
    public ?int $ascending;
    public ?int $category;
    public ?int $construction_type;
    public ?string $end_date;
    public ?bool $geometry;
    public ?float $lat;
    public ?int $limit;
    public ?float $lon;
    public ?int $operation;
    public ?int $page_num;
    public ?string $period_code;
    public ?int $property_type;
    public ?int $resolution;
    public ?string $sort_by;
    public ?string $start_date;
    public ?int $subtypology_type;
    public ?int $typology_type;
}
