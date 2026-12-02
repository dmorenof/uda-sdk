<?php

declare(strict_types=1);

namespace UdaSDK\DTOs\MortgagePreApproval;

/** @extends \Dmorenof\SdkRuntime\Map<int> */
final class RisksValueMap extends \Dmorenof\SdkRuntime\Map
{
    protected const string VALUE_TYPE = 'int';
    protected const bool VALUE_NULLABLE = false;
}
