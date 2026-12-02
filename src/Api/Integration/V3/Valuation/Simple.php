<?php

declare(strict_types=1);

namespace UdaSDK\Api\Integration\V3\Valuation;

final class Simple extends \UdaSDK\PulseAPISDK
{
    /** GET /api/integration/v3/valuation/simple [operationId: valuation_simple_api_integration_v3_valuation_simple_get] */
    /**
     * Valuation
     *
     * Assesses the value of a property. The valuation aggregates two models:
     * ECO (comparables of the zone) and ML (machine learning on the asset's
     * features). Each model is rated from 1 (low reliability) to 4 (high
     * reliability).
     */
    public static function get(?\UdaSDK\GetParams\Api\Integration\V3\Valuation\Simple $params = null): \UdaSDK\DTOs\ValuationResult
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Integration\V3\Valuation\Simple::class)->get($params);
    }
}
