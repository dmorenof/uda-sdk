<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class CadastralOutput extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cadastral_reference',
    ];

    protected const array VALIDATION = [
        'id_address_' => [
            'schema' => true,
            'jsonSchema' => '{"type":["string","integer","null"]}',
        ],
        'id_address_portal' => [
            'schema' => true,
            'jsonSchema' => '{"type":["string","integer","null"]}',
        ],
    ];

    /**
     * Asset's address.
     */
    public ?string $address_;
    /**
     * Name of the census track
     */
    public ?string $admin6_name;
    /**
     * Official cadastral reference
     */
    public string $cadastral_reference;
    /**
     * Internal ID assigned based on the immovable asset's usage type.
     */
    public ?string $clave_uso;
    /**
     * Internal ID assigned to the address
     */
    public string|int|null $id_address_ {
        set {
            $this->assigning('id_address_', $value);
            $this->id_address_ = $value;
        }
    }
    /**
     * Internal ID assigned to the portal address
     */
    public string|int|null $id_address_portal {
        set {
            $this->assigning('id_address_portal', $value);
            $this->id_address_portal = $value;
        }
    }
    /**
     * Name of the municipality
     */
    public ?string $nombre_municipio;
    /**
     * Complete portal address
     */
    public ?string $portal_completo;
    /**
     * Estimated market valuation for rent
     */
    public ?float $valuation_rent;
    /**
     * Estimated market valuation for sale
     */
    public ?float $valuation_sale;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address_' => $value === null || is_string($value) ? $this->address_ = $value : parent::assignMember($name, $value),
            'admin6_name' => $value === null || is_string($value) ? $this->admin6_name = $value : parent::assignMember($name, $value),
            'cadastral_reference' => is_string($value) ? $this->cadastral_reference = $value : parent::assignMember($name, $value),
            'clave_uso' => $value === null || is_string($value) ? $this->clave_uso = $value : parent::assignMember($name, $value),
            'nombre_municipio' => $value === null || is_string($value) ? $this->nombre_municipio = $value : parent::assignMember($name, $value),
            'portal_completo' => $value === null || is_string($value) ? $this->portal_completo = $value : parent::assignMember($name, $value),
            'valuation_rent' => $value === null || is_float($value) ? $this->valuation_rent = $value : parent::assignMember($name, $value),
            'valuation_sale' => $value === null || is_float($value) ? $this->valuation_sale = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
