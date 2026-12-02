<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1;

final class CreateToken extends \UdaSDK\PulseAPISDK
{
    /** POST /api/backoffice/v1/create-token [operationId: generate_access_token_api_backoffice_v1_create_token_post] */
    /**
     * Generate Access Token
     *
     * Generate a session token with provided scopes, restricted to the user's permissions.
     */
    public static function post(): \UdaSDK\DTOs\TokenResponse
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\CreateToken::class)->post();
    }
}
