<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1\App;

final class Revoke extends \UdaSDK\PulseAPISDK
{
    /** POST /api/backoffice/v1/app/revoke [operationId: rotate_key_app_api_backoffice_v1_app_revoke_post] */
    /**
     * Revoke Key (Application)
     */
    public static function post(\UdaSDK\PostParams\Api\Backoffice\V1\App\Revoke $params): string
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\App\Revoke::class)->post($params);
    }
}
