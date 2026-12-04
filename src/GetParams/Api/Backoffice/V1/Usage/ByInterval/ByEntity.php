<?php

declare(strict_types=1);

namespace UdaSDK\GetParams\Api\Backoffice\V1\Usage\ByInterval;

final class ByEntity extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'email' => 'email',
            'endpoint' => 'endpoint',
            'success' => 'success',
            'window' => 'window',
        ],
        'header' => [],
    ];

    public ?string $email;
    public ?string $endpoint;
    public ?int $success;
    public ?string $window;
}
