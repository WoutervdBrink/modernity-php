<?php

namespace App\Models;

use App\Models\Concerns\HasModernityVector;
use App\Models\Enums\VectorizationStrategy;
use Illuminate\Database\Eloquent\Casts\AsVector;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
