<?php

namespace App\Domain\Wallet\ValueObjects;

use JsonSerializable;

readonly class Amount implements \Stringable, JsonSerializable
{
    private float $value;

    public function __construct(float $value)
    {
        $this->value = round($value, 2);
    }

    public static function fromFloat(float $value): self
    {
        return new self($value);
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function add(Amount $other): self
    {
        return new self($this->value + $other->getValue());
    }

    public function subtract(Amount $other): self
    {
        return new self($this->value - $other->getValue());
    }

    public function isNegative(): bool
    {
        return $this->value < 0;
    }

    public function isZero(): bool
    {
        return $this->value === 0.0;
    }

    public function isPositive(): bool
    {
        return $this->value > 0;
    }

    public function equals(Amount $other): bool
    {
        return $this->value === $other->getValue();
    }

    public function jsonSerialize(): float
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }
}
