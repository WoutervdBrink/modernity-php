<?php

namespace App\Models\Enums;

use App\Contracts\Modernity\TurboDocumentVectorizer;
use App\Services\Modernity\Vectorizers\DistributedSupportedVersionCountingVectorizer;
use App\Services\Modernity\Vectorizers\MaxVersionCountingVectorizer;
use App\Services\Modernity\Vectorizers\MinVersionCountingVectorizer;
use App\Services\Modernity\Vectorizers\SpecificityWeightedVersionCountingVectorizer;
use App\Services\Modernity\Vectorizers\SupportedVersionCountingVectorizer;

enum VectorizationStrategy: string
{
    case MaxVersionCounting = 'MaxVersionCounting';
    case MinVersionCounting = 'MinVersionCounting';
    case SupportedVersionCounting = 'SupportedVersionCounting';
    case DistributedSupportedVersionCounting = 'DistributedSupportedVersionCounting';
    case SpecificityWeightedVersionCounting = 'SpecificityWeightedVersionCounting';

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
            self::MaxVersionCounting => 'Maximum version counting',
            self::MinVersionCounting => 'Minimum version counting',
            self::SupportedVersionCounting => 'Supported version counting',
            self::DistributedSupportedVersionCounting => 'Supported version counting (distributed)',
            self::SpecificityWeightedVersionCounting => 'Supported version counting (specificity-weighted)',
        };
    }

    /**
     * @return class-string<TurboDocumentVectorizer>
     */
    public function implementation(): string
    {
        return match ($this) {
            self::MaxVersionCounting => MaxVersionCountingVectorizer::class,
            self::MinVersionCounting => MinVersionCountingVectorizer::class,
            self::SupportedVersionCounting => SupportedVersionCountingVectorizer::class,
            self::DistributedSupportedVersionCounting => DistributedSupportedVersionCountingVectorizer::class,
            self::SpecificityWeightedVersionCounting => SpecificityWeightedVersionCountingVectorizer::class,
        };
    }

    public function resolve(): TurboDocumentVectorizer
    {
        $class = $this->implementation();

        return new $class;
    }
}
