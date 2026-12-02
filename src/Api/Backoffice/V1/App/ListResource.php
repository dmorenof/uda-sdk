<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1\App;

final class ListResource extends \UdaSDK\PulseAPISDK
{
    /** GET /api/backoffice/v1/app/list [operationId: list_applications_api_backoffice_v1_app_list_get] */
    /**
     * List (Application)
     */
    public static function get(): \UdaSDK\Collections\Api\Backoffice\V1\App\ListResource\Get\AppListResourceCollection
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\App\ListResource::class)->get();
    }
}
