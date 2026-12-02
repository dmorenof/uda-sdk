<?php

declare(strict_types=1);

namespace UdaSDK\Collections\ComparablesResultsBasic;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\UdaSDK\DTOs\ComparableBasic> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \UdaSDK\DTOs\ComparableBasic::class;
}
