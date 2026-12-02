<?php

declare(strict_types=1);

namespace UdaSDK\Api\Integration\V1\Mortgage;

final class Basic extends \UdaSDK\PulseAPISDK
{
    /** GET /api/integration/v1/mortgage/basic [operationId: get_mortgage_basic_api_integration_v1_mortgage_basic_get] */
    /**
     * Pre-approval
     *
     * KPIs and property data for a cadastral reference, to evaluate whether
     * the asset meets the criteria for preliminary mortgage approval.
     */
    public static function get(?\UdaSDK\GetParams\Api\Integration\V1\Mortgage\Basic $params = null): \UdaSDK\DTOs\MortgagePreApproval
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Integration\V1\Mortgage\Basic::class)->get($params);
    }
}
