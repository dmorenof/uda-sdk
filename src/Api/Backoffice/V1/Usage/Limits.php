<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1\Usage;

final class Limits extends \UdaSDK\PulseAPISDK
{
    /** GET /api/backoffice/v1/usage/limits [operationId: get_limits_api_backoffice_v1_usage_limits_get] */
    /**
     * Check limits
     *
     * Retrieves the usage limits and quotas configured for the current account or organization.
     */
    public static function get(?\UdaSDK\GetParams\Api\Backoffice\V1\Usage\Limits $params = null): \UdaSDK\Collections\Api\Backoffice\V1\Usage\Limits\Get\UsageLimitsCollection
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\Usage\Limits::class)->get($params);
    }
}
