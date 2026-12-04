<?php

declare(strict_types=1);

namespace UdaSDK\Collections\IndicatorsResult;

/** @extends \SDKGenerator\Runtime\TypedArray<\UdaSDK\DTOs\IndicatorRow> */
final class ResultsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\IndicatorRow::class;
}
