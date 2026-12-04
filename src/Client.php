<?php

declare(strict_types=1);

namespace UdaSDK;

class Client extends \SDKGenerator\Runtime\ApiClient
{
    protected const array SECURITY_SCHEMES = [
        'BearerToken' => [
            'type' => 'http',
            'scheme' => 'bearer',
            'location' => null,
            'parameterName' => null,
        ],
        'APIKeyHeader' => [
            'type' => 'apiKey',
            'scheme' => null,
            'location' => 'header',
            'parameterName' => 'Authorization',
        ],
        'ConsumerId' => [
            'type' => 'apiKey',
            'scheme' => null,
            'location' => 'header',
            'parameterName' => 'x-consumer-id',
        ],
        'ConsumerSecret' => [
            'type' => 'apiKey',
            'scheme' => null,
            'location' => 'header',
            'parameterName' => 'x-consumer-secret',
        ],
    ];
    protected const array SERVERS = [
        [
            'url' => 'https://api.urbandataanalytics.com',
        ],
        [
            'url' => 'https://api-pre.urbandataanalytics.com',
        ],
    ];

    private static ?self $currentConnection = null;

    /** Replace the current connection using a snapshot of the configuration. */
    public static function configure(Configuration $configuration): void
    {
        self::$currentConnection = self::connect($configuration);
    }

    public static function current(): self
    {
        return self::$currentConnection ?? throw new \LogicException(
            'Configure the SDK with Client::configure(Configuration) first.',
        );
    }
}
