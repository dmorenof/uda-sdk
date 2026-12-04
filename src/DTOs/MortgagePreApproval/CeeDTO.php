<?php

declare(strict_types=1);

namespace UdaSDK\DTOs\MortgagePreApproval;

final class CeeDTO extends \SDKGenerator\Runtime\DTO
{
    public ?string $consume_rating;
    public ?string $emissions_rating;
    public bool $flag_cee;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'consume_rating' => $value === null || is_string($value) ? $this->consume_rating = $value : parent::assignMember($name, $value),
            'emissions_rating' => $value === null || is_string($value) ? $this->emissions_rating = $value : parent::assignMember($name, $value),
            'flag_cee' => is_bool($value) ? $this->flag_cee = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
