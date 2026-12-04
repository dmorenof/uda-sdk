<?php

declare(strict_types=1);

namespace UdaSDK\DTOs\MortgagePreApproval;

final class AvmDTO extends \SDKGenerator\Runtime\DTO
{
    public int $confidence_score;
    public float $sqm_p0;
    public float $sqm_p10;
    public float $sqm_p100;
    public float $sqm_p20;
    public float $sqm_p30;
    public float $sqm_p40;
    public float $sqm_p50;
    public float $sqm_p60;
    public float $sqm_p70;
    public float $sqm_p80;
    public float $sqm_p90;
    public float $sqm_value;
    public float $ticket_value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'confidence_score' => is_int($value) ? $this->confidence_score = $value : parent::assignMember($name, $value),
            'sqm_p0' => is_float($value) ? $this->sqm_p0 = $value : parent::assignMember($name, $value),
            'sqm_p10' => is_float($value) ? $this->sqm_p10 = $value : parent::assignMember($name, $value),
            'sqm_p100' => is_float($value) ? $this->sqm_p100 = $value : parent::assignMember($name, $value),
            'sqm_p20' => is_float($value) ? $this->sqm_p20 = $value : parent::assignMember($name, $value),
            'sqm_p30' => is_float($value) ? $this->sqm_p30 = $value : parent::assignMember($name, $value),
            'sqm_p40' => is_float($value) ? $this->sqm_p40 = $value : parent::assignMember($name, $value),
            'sqm_p50' => is_float($value) ? $this->sqm_p50 = $value : parent::assignMember($name, $value),
            'sqm_p60' => is_float($value) ? $this->sqm_p60 = $value : parent::assignMember($name, $value),
            'sqm_p70' => is_float($value) ? $this->sqm_p70 = $value : parent::assignMember($name, $value),
            'sqm_p80' => is_float($value) ? $this->sqm_p80 = $value : parent::assignMember($name, $value),
            'sqm_p90' => is_float($value) ? $this->sqm_p90 = $value : parent::assignMember($name, $value),
            'sqm_value' => is_float($value) ? $this->sqm_value = $value : parent::assignMember($name, $value),
            'ticket_value' => is_float($value) ? $this->ticket_value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
