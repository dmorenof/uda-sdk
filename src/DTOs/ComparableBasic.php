<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class ComparableBasic extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'id' => [
            'schema' => true,
            'jsonSchema' => '{"type":["string","integer","null"]}',
        ],
    ];

    public ?int $action_id;
    public ?string $action_name;
    public ?string $address;
    public ?string $admin0;
    public ?string $admin1;
    public ?string $admin2;
    public ?string $admin3;
    public ?string $admin4;
    public ?string $admin5;
    public ?string $admin6;
    public ?float $area;
    public ?int $build_status_id;
    public ?string $build_status_name;
    public ?int $cat_area;
    public ?int $category_id;
    public ?int $comparison_type;
    public \UdaSDK\DTOs\ComparableBasic\TypeIdDTO $construction_type_id;
    public \UdaSDK\DTOs\ComparableBasic\TypeNameDTO $construction_type_name;
    public ?int $construction_year;
    public ?string $contact_url;
    public ?int $date_diff;
    /**
     * Format: date
     */
    public ?string $date_in;
    /**
     * Format: date
     */
    public ?string $date_out;
    public ?float $distance;
    /**
     * Format: date
     */
    public ?string $first_date_origin;
    public ?float $first_pm2;
    public ?float $first_price;
    public ?float $floor;
    public ?int $furnished;
    public ?string $geohash7;
    public ?int $has_air_conditioner;
    public ?int $has_common_areas;
    public ?int $has_elevator;
    public ?int $has_garage;
    public ?int $has_garage_in_price;
    public ?int $has_gym;
    public ?int $has_pool;
    public ?int $has_racket_court;
    public ?int $has_security;
    public ?int $has_storage;
    public ?int $has_terrace;
    public string|int|null $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public ?int $id_admin0;
    public ?int $id_admin1;
    public ?int $id_admin2;
    public ?int $id_admin3;
    public ?int $id_admin4;
    public ?int $id_admin5;
    public ?int $id_admin6;
    public ?int $is_accurate_address;
    public ?int $is_active;
    public ?int $is_agency;
    public ?int $is_bank;
    public ?int $is_comparable;
    public ?int $is_coop;
    public ?int $is_exterior;
    public ?int $is_input;
    public ?bool $is_short_rent;
    public ?int $is_vpo;
    public ?float $last_pm2;
    public ?float $last_price;
    public ?float $last_price_pm2_with_correction;
    public ?float $last_price_with_correction;
    public ?float $lat;
    public ?\UdaSDK\DTOs\Coordinates $location;
    public ?float $lon;
    public ?int $n_baths;
    public ?int $n_rooms;
    public ?int $operation_type_id;
    public ?string $operation_type_name;
    public ?string $postal_code;
    public ?int $property_type_id;
    public ?string $property_type_name;
    public ?string $retail_listing;
    public ?\UdaSDK\DTOs\ComparableBasic\ScoreMap $score;
    public ?int $similarity;
    public ?string $subtypology_name;
    public ?int $subtypology_type_id;
    public ?string $title;
    public ?int $typology_type_id;
    public ?string $typology_type_name;
    /**
     * Format: date
     */
    public ?string $updated_at;
    public ?string $url;
    public ?int $usage_id;
    public ?string $usage_name;
    public ?string $vendor_asset_id;
    public ?int $vendor_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'action_id' => $value === null || is_int($value) ? $this->action_id = $value : parent::assignMember($name, $value),
            'action_name' => $value === null || is_string($value) ? $this->action_name = $value : parent::assignMember($name, $value),
            'address' => $value === null || is_string($value) ? $this->address = $value : parent::assignMember($name, $value),
            'admin0' => $value === null || is_string($value) ? $this->admin0 = $value : parent::assignMember($name, $value),
            'admin1' => $value === null || is_string($value) ? $this->admin1 = $value : parent::assignMember($name, $value),
            'admin2' => $value === null || is_string($value) ? $this->admin2 = $value : parent::assignMember($name, $value),
            'admin3' => $value === null || is_string($value) ? $this->admin3 = $value : parent::assignMember($name, $value),
            'admin4' => $value === null || is_string($value) ? $this->admin4 = $value : parent::assignMember($name, $value),
            'admin5' => $value === null || is_string($value) ? $this->admin5 = $value : parent::assignMember($name, $value),
            'admin6' => $value === null || is_string($value) ? $this->admin6 = $value : parent::assignMember($name, $value),
            'area' => $value === null || is_float($value) ? $this->area = $value : parent::assignMember($name, $value),
            'build_status_id' => $value === null || is_int($value) ? $this->build_status_id = $value : parent::assignMember($name, $value),
            'build_status_name' => $value === null || is_string($value) ? $this->build_status_name = $value : parent::assignMember($name, $value),
            'cat_area' => $value === null || is_int($value) ? $this->cat_area = $value : parent::assignMember($name, $value),
            'category_id' => $value === null || is_int($value) ? $this->category_id = $value : parent::assignMember($name, $value),
            'comparison_type' => $value === null || is_int($value) ? $this->comparison_type = $value : parent::assignMember($name, $value),
            'construction_year' => $value === null || is_int($value) ? $this->construction_year = $value : parent::assignMember($name, $value),
            'contact_url' => $value === null || is_string($value) ? $this->contact_url = $value : parent::assignMember($name, $value),
            'date_diff' => $value === null || is_int($value) ? $this->date_diff = $value : parent::assignMember($name, $value),
            'date_in' => $value === null || is_string($value) ? $this->date_in = $value : parent::assignMember($name, $value),
            'date_out' => $value === null || is_string($value) ? $this->date_out = $value : parent::assignMember($name, $value),
            'distance' => $value === null || is_float($value) ? $this->distance = $value : parent::assignMember($name, $value),
            'first_date_origin' => $value === null || is_string($value) ? $this->first_date_origin = $value : parent::assignMember($name, $value),
            'first_pm2' => $value === null || is_float($value) ? $this->first_pm2 = $value : parent::assignMember($name, $value),
            'first_price' => $value === null || is_float($value) ? $this->first_price = $value : parent::assignMember($name, $value),
            'floor' => $value === null || is_float($value) ? $this->floor = $value : parent::assignMember($name, $value),
            'furnished' => $value === null || is_int($value) ? $this->furnished = $value : parent::assignMember($name, $value),
            'geohash7' => $value === null || is_string($value) ? $this->geohash7 = $value : parent::assignMember($name, $value),
            'has_air_conditioner' => $value === null || is_int($value) ? $this->has_air_conditioner = $value : parent::assignMember($name, $value),
            'has_common_areas' => $value === null || is_int($value) ? $this->has_common_areas = $value : parent::assignMember($name, $value),
            'has_elevator' => $value === null || is_int($value) ? $this->has_elevator = $value : parent::assignMember($name, $value),
            'has_garage' => $value === null || is_int($value) ? $this->has_garage = $value : parent::assignMember($name, $value),
            'has_garage_in_price' => $value === null || is_int($value) ? $this->has_garage_in_price = $value : parent::assignMember($name, $value),
            'has_gym' => $value === null || is_int($value) ? $this->has_gym = $value : parent::assignMember($name, $value),
            'has_pool' => $value === null || is_int($value) ? $this->has_pool = $value : parent::assignMember($name, $value),
            'has_racket_court' => $value === null || is_int($value) ? $this->has_racket_court = $value : parent::assignMember($name, $value),
            'has_security' => $value === null || is_int($value) ? $this->has_security = $value : parent::assignMember($name, $value),
            'has_storage' => $value === null || is_int($value) ? $this->has_storage = $value : parent::assignMember($name, $value),
            'has_terrace' => $value === null || is_int($value) ? $this->has_terrace = $value : parent::assignMember($name, $value),
            'id_admin0' => $value === null || is_int($value) ? $this->id_admin0 = $value : parent::assignMember($name, $value),
            'id_admin1' => $value === null || is_int($value) ? $this->id_admin1 = $value : parent::assignMember($name, $value),
            'id_admin2' => $value === null || is_int($value) ? $this->id_admin2 = $value : parent::assignMember($name, $value),
            'id_admin3' => $value === null || is_int($value) ? $this->id_admin3 = $value : parent::assignMember($name, $value),
            'id_admin4' => $value === null || is_int($value) ? $this->id_admin4 = $value : parent::assignMember($name, $value),
            'id_admin5' => $value === null || is_int($value) ? $this->id_admin5 = $value : parent::assignMember($name, $value),
            'id_admin6' => $value === null || is_int($value) ? $this->id_admin6 = $value : parent::assignMember($name, $value),
            'is_accurate_address' => $value === null || is_int($value) ? $this->is_accurate_address = $value : parent::assignMember($name, $value),
            'is_active' => $value === null || is_int($value) ? $this->is_active = $value : parent::assignMember($name, $value),
            'is_agency' => $value === null || is_int($value) ? $this->is_agency = $value : parent::assignMember($name, $value),
            'is_bank' => $value === null || is_int($value) ? $this->is_bank = $value : parent::assignMember($name, $value),
            'is_comparable' => $value === null || is_int($value) ? $this->is_comparable = $value : parent::assignMember($name, $value),
            'is_coop' => $value === null || is_int($value) ? $this->is_coop = $value : parent::assignMember($name, $value),
            'is_exterior' => $value === null || is_int($value) ? $this->is_exterior = $value : parent::assignMember($name, $value),
            'is_input' => $value === null || is_int($value) ? $this->is_input = $value : parent::assignMember($name, $value),
            'is_short_rent' => $value === null || is_bool($value) ? $this->is_short_rent = $value : parent::assignMember($name, $value),
            'is_vpo' => $value === null || is_int($value) ? $this->is_vpo = $value : parent::assignMember($name, $value),
            'last_pm2' => $value === null || is_float($value) ? $this->last_pm2 = $value : parent::assignMember($name, $value),
            'last_price' => $value === null || is_float($value) ? $this->last_price = $value : parent::assignMember($name, $value),
            'last_price_pm2_with_correction' => $value === null || is_float($value) ? $this->last_price_pm2_with_correction = $value : parent::assignMember($name, $value),
            'last_price_with_correction' => $value === null || is_float($value) ? $this->last_price_with_correction = $value : parent::assignMember($name, $value),
            'lat' => $value === null || is_float($value) ? $this->lat = $value : parent::assignMember($name, $value),
            'location' => $value === null || $value instanceof \stdClass ? $this->location = $value === null ? null : new \UdaSDK\DTOs\Coordinates($value) : parent::assignMember($name, $value),
            'lon' => $value === null || is_float($value) ? $this->lon = $value : parent::assignMember($name, $value),
            'n_baths' => $value === null || is_int($value) ? $this->n_baths = $value : parent::assignMember($name, $value),
            'n_rooms' => $value === null || is_int($value) ? $this->n_rooms = $value : parent::assignMember($name, $value),
            'operation_type_id' => $value === null || is_int($value) ? $this->operation_type_id = $value : parent::assignMember($name, $value),
            'operation_type_name' => $value === null || is_string($value) ? $this->operation_type_name = $value : parent::assignMember($name, $value),
            'postal_code' => $value === null || is_string($value) ? $this->postal_code = $value : parent::assignMember($name, $value),
            'property_type_id' => $value === null || is_int($value) ? $this->property_type_id = $value : parent::assignMember($name, $value),
            'property_type_name' => $value === null || is_string($value) ? $this->property_type_name = $value : parent::assignMember($name, $value),
            'retail_listing' => $value === null || is_string($value) ? $this->retail_listing = $value : parent::assignMember($name, $value),
            'similarity' => $value === null || is_int($value) ? $this->similarity = $value : parent::assignMember($name, $value),
            'subtypology_name' => $value === null || is_string($value) ? $this->subtypology_name = $value : parent::assignMember($name, $value),
            'subtypology_type_id' => $value === null || is_int($value) ? $this->subtypology_type_id = $value : parent::assignMember($name, $value),
            'title' => $value === null || is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'typology_type_id' => $value === null || is_int($value) ? $this->typology_type_id = $value : parent::assignMember($name, $value),
            'typology_type_name' => $value === null || is_string($value) ? $this->typology_type_name = $value : parent::assignMember($name, $value),
            'updated_at' => $value === null || is_string($value) ? $this->updated_at = $value : parent::assignMember($name, $value),
            'url' => $value === null || is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            'usage_id' => $value === null || is_int($value) ? $this->usage_id = $value : parent::assignMember($name, $value),
            'usage_name' => $value === null || is_string($value) ? $this->usage_name = $value : parent::assignMember($name, $value),
            'vendor_asset_id' => $value === null || is_string($value) ? $this->vendor_asset_id = $value : parent::assignMember($name, $value),
            'vendor_type' => $value === null || is_int($value) ? $this->vendor_type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
