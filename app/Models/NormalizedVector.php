<?php

namespace App\Models;

use App\Data\Analysis\ModernityVector;
use App\Models\Concerns\HasModernityVector;
use App\Models\Enums\NormalizationStrategy;
use Illuminate\Database\Eloquent\Casts\AsVector;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

final class NormalizedVector extends Model
{
    use HasModernityVector;

    protected $casts = [
        'normalization_strategy' => NormalizationStrategy::class,
        'versions' => 'array',
        'values' => AsVector::class,
    ];

    public static function record(SourceFileVector $sourceFileVector, ModernityVector $vector, NormalizationStrategy $strategy): void
    {
        DB::transaction(function () use ($sourceFileVector, $vector, $strategy): void {
            SourceFileVector::query()
                ->select('sha256')
                ->lockForUpdate()
                ->findOrFail($sourceFileVector->id);

            if (self::query()
                ->where('source_file_vector_id', $sourceFileVector->id)
                ->where('normalization_strategy', $strategy)
                ->exists()
            ) {
                return;
            }

            $vector = $strategy->resolve()->normalize($vector);

            $normalizedVector = new self;
            $normalizedVector->source_file_vector_id = $sourceFileVector->id;
            $normalizedVector->normalization_strategy = $strategy;
            $normalizedVector->versions = $vector->versions->versions;
            $normalizedVector->values = $vector->values();
            $normalizedVector->save();
        });
    }

    /**
     * @return BelongsTo<SourceFileVector, $this>
     */
    public function sourceFileVector(): BelongsTo
    {
        return $this->belongsTo(SourceFileVector::class);
    }

    /**
     * @return Attribute<ModernityVector, never>
     */
    protected function modernityVector(): Attribute
    {
        return Attribute::make(get: fn () => $this->toModernityVector());
    }
}
