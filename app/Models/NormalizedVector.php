<?php

namespace App\Models;

use App\Models\Concerns\HasModernityVector;
use App\Models\Enums\NormalizationStrategy;
use Illuminate\Database\Eloquent\Casts\AsVector;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class NormalizedVector extends Model
{
    use HasModernityVector;

    protected $casts = [
        'normalization_strategy' => NormalizationStrategy::class,
        'versions' => 'array',
        'values' => AsVector::class,
    ];

    /**
     * @return BelongsTo<SourceFileVector, $this>
     */
    public function sourceFileVector(): BelongsTo
    {
        return $this->belongsTo(SourceFileVector::class);
    }
}
