<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1\Users;

final class RotateKey extends \UdaSDK\PulseAPISDK
{
    /** POST /api/backoffice/v1/users/rotate-key [operationId: rotate_key_master_api_backoffice_v1_users_rotate_key_post] */
    /**
     * Rotate Key (User)
     *
     * Generates a new master API Key and invalidates the old one.
     */
    public static function post(): \UdaSDK\Responses\Api\Backoffice\V1\Users\RotateKey\Post
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\Users\RotateKey::class)->post();
    }
}
