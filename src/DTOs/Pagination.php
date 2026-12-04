<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class Pagination extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'num_results',
        'page_count',
        'page_current',
        'total_count',
    ];

    public int $num_results;
    public int $page_count;
    public int $page_current;
    public int $total_count;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'num_results' => is_int($value) ? $this->num_results = $value : parent::assignMember($name, $value),
            'page_count' => is_int($value) ? $this->page_count = $value : parent::assignMember($name, $value),
            'page_current' => is_int($value) ? $this->page_current = $value : parent::assignMember($name, $value),
            'total_count' => is_int($value) ? $this->total_count = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
