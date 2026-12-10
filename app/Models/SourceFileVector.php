<?php

namespace App\Models;

use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;
use App\Models\Concerns\HasModernityVector;
use App\Models\Enums\NormalizationStrategy;
use App\Models\Enums\VectorizationStrategy;
use Illuminate\Database\Eloquent\Casts\AsVector;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

final class SourceFileVector extends Model
{
    use HasModernityVector;

    protected $casts = [
        'vectorization_strategy' => VectorizationStrategy::class,
        'versions' => 'array',
        'values' => AsVector::class,
    ];

    /**
     * @return BelongsTo<SourceFile, $this>
     */
    public function sourceFile(): BelongsTo
    {
        return $this->hasOne(SourceFile::class, 'sha256', 'sha256');
    }

    /**
     * @return HasMany<NormalizedVector, $this>
     */
    public function normalizedVectors(): HasMany
    {
        return $this->hasMany(NormalizedVector::class);
    }

    public function normalize(NormalizationStrategy $normalizationStrategy): void
    {
        NormalizedVector::record($this, $this->toModernityVector(), $normalizationStrategy);
    }

    public static function record(
        string $sha256,
        VectorizationStrategy $strategy,
        TurboDocument $analysis,
    ): void {
        DB::transaction(function () use ($sha256, $strategy, $analysis): void {
            SourceFile::query()
                ->select('sha256')
                ->lockForUpdate()
                ->findOrFail($sha256);

            if (self::query()
                ->where('sha256', $sha256)
                ->where('vectorization_strategy', $strategy)
                ->exists()
            ) {
                return;
            }

            $vector = $strategy->resolve()->vectorize($analysis);

            $sourceFileVector = new self;
            $sourceFileVector->sha256 = $sha256;
            $sourceFileVector->vectorization_strategy = $strategy;
            $sourceFileVector->versions = $vector->versions->versions;
            $sourceFileVector->values = $vector->values();
            $sourceFileVector->save();
        });
    }

    /**
     * @return Attribute<ModernityVector, never>
     */
    protected function modernityVector(): Attribute
    {
        return Attribute::make(get: fn () => $this->toModernityVector());
    }
}
