<?php

namespace App\Data\Analysis;

use InvalidArgumentException;
use Spatie\LaravelData\Data;

final class ModernityVector extends Data
{
    /**
     * @var array<float>
     */
    public private(set) array $values;

    /**
     * @param  array<float>|null  $values
     */
    public function __construct(
        public VersionAxis $versions,
        ?array $values = null,
    ) {
        if (
            is_array($values) &&
            count($values) === $this->versions->count()
        ) {
            $this->values = [...$values];
        } elseif ($values === null) {
            $this->values = array_fill(0, $this->versions->count(), 0.0);
        } else {
            throw new InvalidArgumentException('Invalid vector values');
        }
    }

    /**
     * @return array<string>
     */
    public function keys(): array
    {
        return array_keys($this->versions->versions);
    }

    /**
     * @return array<float>
     */
    public function values(): array
    {
        return $this->values;
    }

    public function add(self $other): self
    {
        if (! $other->versions->equals($this->versions)) {
            throw new InvalidArgumentException('Vectors have different versions and cannot be added together.');
        }

        $new = clone $this;

        for ($i = 0; $i < $this->versions->count(); $i++) {
            $new->values[$i] = $new->at($i) + $other->at($i);
        }

        return $new;
    }

    public function at(int $index): float
    {
        if (isset($this->values[$index])) {
            return (float) $this->values[$index];
        }

        throw new InvalidArgumentException('Index out of range');
    }

    public function addAt(int $index, float $toAdd = 1.0): void
    {
        if (! isset($this->values[$index])) {
            throw new InvalidArgumentException('Index out of range');
        }

        $this->values[$index] += $toAdd;
    }

    public function set(int $index, float $value): void
    {
        if (! isset($this->values[$index])) {
            throw new InvalidArgumentException('Index out of range');
        }

        $this->values[$index] = $value;
    }

    public function min(): float
    {
        assert($this->values !== []);

        return min($this->values);
    }

    public function max(): float
    {
        assert($this->values !== []);

        return max($this->values);
    }

    public function scale(int|float $factor): self
    {
        $new = new self($this->versions, null);

        $new->values = array_map(fn (float $value): float => $value * (float) $factor, $this->values);

        return $new;
    }

    /**
     * @param  callable(float $val): float  $callback
     */
    public function map(callable $callback): self
    {
        return $this->butWithValues(array_map($callback, $this->values));
    }

    /**
     * @param  array<float>  $values
     */
    public function butWithValues(array $values): self
    {
        return new self($this->versions, $values);
    }
}
