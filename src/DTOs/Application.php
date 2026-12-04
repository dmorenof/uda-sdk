<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class Application extends \SDKGenerator\Runtime\DTO
{
    public string $consumer_id;
    public string $created_at;
    public ?string $description;
    public bool $is_revoked;
    public bool $is_verified;
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'consumer_id' => is_string($value) ? $this->consumer_id = $value : parent::assignMember($name, $value),
            'created_at' => is_string($value) ? $this->created_at = $value : parent::assignMember($name, $value),
            'description' => $value === null || is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'is_revoked' => is_bool($value) ? $this->is_revoked = $value : parent::assignMember($name, $value),
            'is_verified' => is_bool($value) ? $this->is_verified = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
