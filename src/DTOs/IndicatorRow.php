<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

/**
 * Inferred from the documented example; more output_* fields may appear.
 */
final class IndicatorRow extends \SDKGenerator\Runtime\DTO
{
    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $_id;
    public string $boundary_admin;
    public int $boundary_id;
    public string $boundary_name;
    public int $boundary_type;
    public int $category_id;
    public int $construction_type;
    public mixed $geometry;
    public int $operation;
    public ?float $output_absorption;
    public ?float $output_absorption_4q;
    public ?float $output_pricemean;
    public ?float $output_priceunit;
    public ?float $output_priceunit_official;
    public ?float $output_units;
    public string $period_code;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_id' => is_string($value) ? $this->_id = $value : parent::assignMember($name, $value),
            'boundary_admin' => is_string($value) ? $this->boundary_admin = $value : parent::assignMember($name, $value),
            'boundary_id' => is_int($value) ? $this->boundary_id = $value : parent::assignMember($name, $value),
            'boundary_name' => is_string($value) ? $this->boundary_name = $value : parent::assignMember($name, $value),
            'boundary_type' => is_int($value) ? $this->boundary_type = $value : parent::assignMember($name, $value),
            'category_id' => is_int($value) ? $this->category_id = $value : parent::assignMember($name, $value),
            'construction_type' => is_int($value) ? $this->construction_type = $value : parent::assignMember($name, $value),
            'operation' => is_int($value) ? $this->operation = $value : parent::assignMember($name, $value),
            'output_absorption' => $value === null || is_float($value) ? $this->output_absorption = $value : parent::assignMember($name, $value),
            'output_absorption_4q' => $value === null || is_float($value) ? $this->output_absorption_4q = $value : parent::assignMember($name, $value),
            'output_pricemean' => $value === null || is_float($value) ? $this->output_pricemean = $value : parent::assignMember($name, $value),
            'output_priceunit' => $value === null || is_float($value) ? $this->output_priceunit = $value : parent::assignMember($name, $value),
            'output_priceunit_official' => $value === null || is_float($value) ? $this->output_priceunit_official = $value : parent::assignMember($name, $value),
            'output_units' => $value === null || is_float($value) ? $this->output_units = $value : parent::assignMember($name, $value),
            'period_code' => is_string($value) ? $this->period_code = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
