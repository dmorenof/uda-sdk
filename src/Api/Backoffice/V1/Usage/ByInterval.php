<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1\Usage;

final class ByInterval extends \UdaSDK\PulseAPISDK
{
    /** GET /api/backoffice/v1/usage/{interval}/{entity} [operationId: get_usage_api_backoffice_v1_usage__interval___entity__get] */
    /**
     * Check usage
     *
     * Returns aggregated usage statistics for a given time interval and entity type.
     */
    public static function getByEntity(\UdaSDK\PathParams\Api\Backoffice\V1\Usage\ByInterval\ByEntity $identifier, ?\UdaSDK\GetParams\Api\Backoffice\V1\Usage\ByInterval\ByEntity $params = null): \UdaSDK\Collections\Api\Backoffice\V1\Usage\ByInterval\ByEntity\Get\ByIntervalByEntityCollection
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\Usage\ByInterval::class)->getByEntity($identifier, $params);
    }
}
