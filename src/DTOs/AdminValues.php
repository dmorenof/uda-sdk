<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class AdminValues extends \SDKGenerator\Runtime\DTO
{
    public ?float $admin1_value;
    public ?float $admin3_value;
    public ?float $admin4_value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'admin1_value' => $value === null || is_float($value) ? $this->admin1_value = $value : parent::assignMember($name, $value),
            'admin3_value' => $value === null || is_float($value) ? $this->admin3_value = $value : parent::assignMember($name, $value),
            'admin4_value' => $value === null || is_float($value) ? $this->admin4_value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
