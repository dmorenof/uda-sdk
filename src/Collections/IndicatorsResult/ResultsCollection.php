<?php

declare(strict_types=1);

namespace UdaSDK\Collections\IndicatorsResult;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\UdaSDK\DTOs\IndicatorRow> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\IndicatorRow::class;
}
