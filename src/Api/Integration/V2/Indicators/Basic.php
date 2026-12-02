<?php

declare(strict_types=1);

namespace UdaSDK\Api\Integration\V2\Indicators;

final class Basic extends \UdaSDK\PulseAPISDK
{
    /** GET /api/integration/v2/indicators/basic [operationId: get_basic_api_integration_v2_indicators_basic_get] */
    /**
     * Indicators
     *
     * Returns market indicators by boundary, period (YYYYQQ), operation, area
     * category, typology, subtypology and construction type.
     */
    public static function get(?\UdaSDK\GetParams\Api\Integration\V2\Indicators\Basic $params = null): \UdaSDK\DTOs\IndicatorsResult
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Integration\V2\Indicators\Basic::class)->get($params);
    }
}
