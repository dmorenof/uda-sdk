<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

final class ComparablesResultsBasic extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'pagination',
        'query_asset',
        'query_params',
    ];

    public ?int $code;
    public ?string $message;
    public ?\UdaSDK\DTOs\Pagination $pagination;
    public ?\UdaSDK\DTOs\ComparablesResultsBasic\QueryAssetMap $query_asset;
    public ?\UdaSDK\DTOs\ComparablesResultsBasic\QueryParamsMap $query_params;
    public ?\UdaSDK\Collections\ComparablesResultsBasic\ResultsCollection $results;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => $value === null || is_int($value) ? $this->code = $value : parent::assignMember($name, $value),
            'message' => $value === null || is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'pagination' => $value === null || $value instanceof \stdClass ? $this->pagination = $value === null ? null : new \UdaSDK\DTOs\Pagination($value) : parent::assignMember($name, $value),
            'results' => $value === null || (is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass)) ? $this->results = $value === null ? null : new \UdaSDK\Collections\ComparablesResultsBasic\ResultsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \UdaSDK\DTOs\ComparableBasic::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
