<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class CadastralAdvancedOutput extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cadastral_reference',
    ];

    /**
     * Asset's address.
     */
    public ?string $address;
    /**
     * Autonomous community ID
     */
    public ?int $admin1_id;
    /**
     * Autonomous community name
     */
    public ?string $admin1_name;
    /**
     * Province ID
     */
    public ?int $admin2_id;
    /**
     * Province name
     */
    public ?string $admin2_name;
    /**
     * Municipality ID
     */
    public ?int $admin3_id;
    /**
     * Municipality name
     */
    public ?string $admin3_name;
    /**
     * Storage area (m²)
     */
    public ?float $area_almacen;
    /**
     * Common elements area (m²)
     */
    public ?float $area_elementos_comunes;
    /**
     * Other uses area (m²)
     */
    public ?float $area_otros;
    /**
     * Parking area (m²)
     */
    public ?float $area_parking;
    /**
     * Total area including common elements (m²)
     */
    public ?float $area_total_con_elementos_comunes;
    /**
     * Usable area (m²)
     */
    public ?float $area_uso;
    /**
     * Residential area (m²)
     */
    public ?float $area_vivienda;
    /**
     * Official cadastral reference
     */
    public string $cadastral_reference;
    /**
     * Floor
     */
    public ?float $floor;
    /**
     * 1 = Yes, 0 = No
     */
    public ?int $has_elevator;
    /**
     * 1 = Yes, 0 = No
     */
    public ?int $has_pool;
    /**
     * Number of complete bathrooms
     */
    public ?int $n_baths;
    /**
     * Number of total floors in the building.
     */
    public ?float $n_floors;
    /**
     * Number of bedrooms
     */
    public ?int $n_rooms;
    /**
     * Parcel area (m²)
     */
    public ?float $parcel_area;
    /**
     * Educational accessibility score [0-5]
     */
    public ?int $perc_access_educational_uni;
    /**
     * Leisure accessibility score [0-5]
     */
    public ?int $perc_access_leisure;
    /**
     * Sports accessibility score [0-5]
     */
    public ?int $perc_access_sports;
    /**
     * Transportation accessibility score [0-5]
     */
    public ?int $perc_access_transportation;
    /**
     * Property type enum
     */
    public ?int $property_type;
    /**
     * Typology type enum
     */
    public ?int $typology_type;
    /**
     * URI linking to the image of the façade of the immovable asset.
     */
    public ?string $uri_storage;
    /**
     * Estimated market valuation for rent
     */
    public ?float $valuation_rent;
    /**
     * Estimated market valuation for sale
     */
    public ?float $valuation_sale;
    /**
     * Construction year
     */
    public ?int $year_built;
    /**
     * Refurbishment year
     */
    public ?int $year_refurbishment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value === null || is_string($value) ? $this->address = $value : parent::assignMember($name, $value),
            'admin1_id' => $value === null || is_int($value) ? $this->admin1_id = $value : parent::assignMember($name, $value),
            'admin1_name' => $value === null || is_string($value) ? $this->admin1_name = $value : parent::assignMember($name, $value),
            'admin2_id' => $value === null || is_int($value) ? $this->admin2_id = $value : parent::assignMember($name, $value),
            'admin2_name' => $value === null || is_string($value) ? $this->admin2_name = $value : parent::assignMember($name, $value),
            'admin3_id' => $value === null || is_int($value) ? $this->admin3_id = $value : parent::assignMember($name, $value),
            'admin3_name' => $value === null || is_string($value) ? $this->admin3_name = $value : parent::assignMember($name, $value),
            'area_almacen' => $value === null || is_float($value) ? $this->area_almacen = $value : parent::assignMember($name, $value),
            'area_elementos_comunes' => $value === null || is_float($value) ? $this->area_elementos_comunes = $value : parent::assignMember($name, $value),
            'area_otros' => $value === null || is_float($value) ? $this->area_otros = $value : parent::assignMember($name, $value),
            'area_parking' => $value === null || is_float($value) ? $this->area_parking = $value : parent::assignMember($name, $value),
            'area_total_con_elementos_comunes' => $value === null || is_float($value) ? $this->area_total_con_elementos_comunes = $value : parent::assignMember($name, $value),
            'area_uso' => $value === null || is_float($value) ? $this->area_uso = $value : parent::assignMember($name, $value),
            'area_vivienda' => $value === null || is_float($value) ? $this->area_vivienda = $value : parent::assignMember($name, $value),
            'cadastral_reference' => is_string($value) ? $this->cadastral_reference = $value : parent::assignMember($name, $value),
            'floor' => $value === null || is_float($value) ? $this->floor = $value : parent::assignMember($name, $value),
            'has_elevator' => $value === null || is_int($value) ? $this->has_elevator = $value : parent::assignMember($name, $value),
            'has_pool' => $value === null || is_int($value) ? $this->has_pool = $value : parent::assignMember($name, $value),
            'n_baths' => $value === null || is_int($value) ? $this->n_baths = $value : parent::assignMember($name, $value),
            'n_floors' => $value === null || is_float($value) ? $this->n_floors = $value : parent::assignMember($name, $value),
            'n_rooms' => $value === null || is_int($value) ? $this->n_rooms = $value : parent::assignMember($name, $value),
            'parcel_area' => $value === null || is_float($value) ? $this->parcel_area = $value : parent::assignMember($name, $value),
            'perc_access_educational_uni' => $value === null || is_int($value) ? $this->perc_access_educational_uni = $value : parent::assignMember($name, $value),
            'perc_access_leisure' => $value === null || is_int($value) ? $this->perc_access_leisure = $value : parent::assignMember($name, $value),
            'perc_access_sports' => $value === null || is_int($value) ? $this->perc_access_sports = $value : parent::assignMember($name, $value),
            'perc_access_transportation' => $value === null || is_int($value) ? $this->perc_access_transportation = $value : parent::assignMember($name, $value),
            'property_type' => $value === null || is_int($value) ? $this->property_type = $value : parent::assignMember($name, $value),
            'typology_type' => $value === null || is_int($value) ? $this->typology_type = $value : parent::assignMember($name, $value),
            'uri_storage' => $value === null || is_string($value) ? $this->uri_storage = $value : parent::assignMember($name, $value),
            'valuation_rent' => $value === null || is_float($value) ? $this->valuation_rent = $value : parent::assignMember($name, $value),
            'valuation_sale' => $value === null || is_float($value) ? $this->valuation_sale = $value : parent::assignMember($name, $value),
            'year_built' => $value === null || is_int($value) ? $this->year_built = $value : parent::assignMember($name, $value),
            'year_refurbishment' => $value === null || is_int($value) ? $this->year_refurbishment = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
