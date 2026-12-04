<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class ApplicationCreated extends \SDKGenerator\Runtime\DTO
{
    public string $consumer_id;
    public string $message;
    public bool $verified;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'consumer_id' => is_string($value) ? $this->consumer_id = $value : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'verified' => is_bool($value) ? $this->verified = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
