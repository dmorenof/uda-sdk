<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class Coordinates extends \SDKGenerator\Runtime\DTO
{
    public ?\UdaSDK\Collections\FloatCollection $coordinates;
    public ?string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'coordinates' => $value === null || (is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_float($item))) ? $this->coordinates = $value === null ? null : new \UdaSDK\Collections\FloatCollection($value) : parent::assignMember($name, $value),
            'type' => $value === null || is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
