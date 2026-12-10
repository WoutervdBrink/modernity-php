<?php

namespace App\Models\Enums;

use App\Contracts\Modernity\ModernityVectorNormalizer;
use App\Services\Modernity\Normalizers\LogNormalization;
use App\Services\Modernity\Normalizers\MaxNormalizer;
use App\Services\Modernity\Normalizers\MinMaxNormalizer;
use App\Services\Modernity\Normalizers\VectorNormalization;
use App\Services\Modernity\Normalizers\ZScoreNormalization;

enum NormalizationStrategy: string
{
    case Log = 'Log';
    case Max = 'Max';
    case MinMax = 'MinMax';
    case Vector = 'Vector';
    case ZScore = 'ZScore';

    /**
     * @return list<array{value: string, text: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $method): array => [
                'value' => $method->value,
                'text' => $method->label(),
            ],
            self::cases(),
        );
    }

    public function label(): string
    {
        return match ($this) {
            self::Log => 'Log',
            self::Max => 'Max',
            self::MinMax => 'MinMax',
            self::Vector => 'Vector',
            self::ZScore => 'Z-Score',
        };
    }

    public function resolve(): ModernityVectorNormalizer
    {
        $class = $this->implementation();

        return new $class;
    }

    /**
     * @return class-string<ModernityVectorNormalizer>
     */
    public function implementation(): string
    {
        return match ($this) {
            self::Log => LogNormalization::class,
            self::Max => MaxNormalizer::class,
            self::MinMax => MinMaxNormalizer::class,
            self::Vector => VectorNormalization::class,
            self::ZScore => ZScoreNormalization::class,
        };
    }
}
