<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class TokenResponse extends \SDKGenerator\Runtime\DTO
{
    public string $access_token;
    public int $expires_in;
    public string $refresh_token;
    public string $token_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'access_token' => is_string($value) ? $this->access_token = $value : parent::assignMember($name, $value),
            'expires_in' => is_int($value) ? $this->expires_in = $value : parent::assignMember($name, $value),
            'refresh_token' => is_string($value) ? $this->refresh_token = $value : parent::assignMember($name, $value),
            'token_type' => is_string($value) ? $this->token_type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
