<?php

declare(strict_types=1);

namespace UdaSDK\DTOs\MortgagePreApproval;

final class KpisDTO extends \SDKGenerator\Runtime\DTO
{
    public ?float $liquidity_4q;
    public \UdaSDK\DTOs\AdminValues $output_price_10yoy;
    public \UdaSDK\DTOs\AdminValues $output_price_1yoy;
    public \UdaSDK\DTOs\AdminValues $output_price_3yoy;
    public \UdaSDK\DTOs\AdminValues $output_price_5yoy;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'liquidity_4q' => $value === null || is_float($value) ? $this->liquidity_4q = $value : parent::assignMember($name, $value),
            'output_price_10yoy' => $value instanceof \stdClass ? $this->output_price_10yoy = new \UdaSDK\DTOs\AdminValues($value) : parent::assignMember($name, $value),
            'output_price_1yoy' => $value instanceof \stdClass ? $this->output_price_1yoy = new \UdaSDK\DTOs\AdminValues($value) : parent::assignMember($name, $value),
            'output_price_3yoy' => $value instanceof \stdClass ? $this->output_price_3yoy = new \UdaSDK\DTOs\AdminValues($value) : parent::assignMember($name, $value),
            'output_price_5yoy' => $value instanceof \stdClass ? $this->output_price_5yoy = new \UdaSDK\DTOs\AdminValues($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
