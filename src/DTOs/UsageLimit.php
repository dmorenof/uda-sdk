<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class UsageLimit extends \SDKGenerator\Runtime\DTO
{
    public string $company;
    public float $duration_avg;
    public float $duration_sum;
    public string $endpoint;
    public string $interval;
    public int $limit;
    public int $request_count;
    public string $start_time;
    public int $success;
    public float $usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'company' => is_string($value) ? $this->company = $value : parent::assignMember($name, $value),
            'duration_avg' => is_float($value) ? $this->duration_avg = $value : parent::assignMember($name, $value),
            'duration_sum' => is_float($value) ? $this->duration_sum = $value : parent::assignMember($name, $value),
            'endpoint' => is_string($value) ? $this->endpoint = $value : parent::assignMember($name, $value),
            'interval' => is_string($value) ? $this->interval = $value : parent::assignMember($name, $value),
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'request_count' => is_int($value) ? $this->request_count = $value : parent::assignMember($name, $value),
            'start_time' => is_string($value) ? $this->start_time = $value : parent::assignMember($name, $value),
            'success' => is_int($value) ? $this->success = $value : parent::assignMember($name, $value),
            'usage' => is_float($value) ? $this->usage = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
