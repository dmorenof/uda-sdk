<?php

declare(strict_types=1);

namespace UdaSDK\Api\Integration\V2\Cadastral;

final class Advanced extends \UdaSDK\PulseAPISDK
{
    /** GET /api/integration/v2/cadastral/advanced [operationId: query_cadastral_api_integration_v2_cadastral_advanced_get] */
    /**
     * Advanced cadastral search
     *
     * Comprehensive property data for a cadastral reference, including estimated sale and rent valuations.
     */
    public static function get(\UdaSDK\GetParams\Api\Integration\V2\Cadastral\Advanced $params): \UdaSDK\DTOs\CadastralAdvancedOutput
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Integration\V2\Cadastral\Advanced::class)->get($params);
    }
}
