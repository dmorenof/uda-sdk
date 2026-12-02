<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1\App;

final class RotateSecret extends \UdaSDK\PulseAPISDK
{
    /** POST /api/backoffice/v1/app/rotate-secret [operationId: rotate_key_app_api_backoffice_v1_app_rotate_secret_post] */
    /**
     * Rotate Key (Application)
     */
    public static function post(\UdaSDK\PostParams\Api\Backoffice\V1\App\RotateSecret $params): string
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\App\RotateSecret::class)->post($params);
    }
}
