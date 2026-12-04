<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class ValuationResult extends \SDKGenerator\Runtime\DTO
{
    public \UdaSDK\DTOs\ValuationResult\AssetMap $asset;
    public float $avm_value;
    public float $avm_value_pm2;
    public \UdaSDK\Collections\ValuationResult\ComparablesCollection $comparables;
    public float $execution_ts;
    public string $method;
    public string $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'avm_value' => is_float($value) ? $this->avm_value = $value : parent::assignMember($name, $value),
            'avm_value_pm2' => is_float($value) ? $this->avm_value_pm2 = $value : parent::assignMember($name, $value),
            'execution_ts' => is_float($value) ? $this->execution_ts = $value : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'version' => is_string($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
