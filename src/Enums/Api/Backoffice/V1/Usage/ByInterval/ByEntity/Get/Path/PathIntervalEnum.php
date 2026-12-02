<?php

declare(strict_types=1);

namespace UdaSDK\Enums\Api\Backoffice\V1\Usage\ByInterval\ByEntity\Get\Path;

enum PathIntervalEnum: string
{
    case Day = 'day';
    case Minute = 'minute';
    case Month = 'month';
    case Year = 'year';
}
