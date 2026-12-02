<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1;

final class RefreshToken extends \UdaSDK\PulseAPISDK
{
    /** POST /api/backoffice/v1/refresh-token [operationId: generate_refresh_token_api_backoffice_v1_refresh_token_post] */
    /**
     * Generate Refresh Token
     *
     * Generate a new session token with original scopes.
     */
    public static function post(): \UdaSDK\DTOs\TokenResponse
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\RefreshToken::class)->post();
    }
}
