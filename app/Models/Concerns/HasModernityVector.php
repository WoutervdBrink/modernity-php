<?php

namespace App\Models\Concerns;

use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\VersionAxis;

trait HasModernityVector
{
    public function toModernityVector(): ModernityVector
    {
        return new ModernityVector(
            new VersionAxis($this->versions),
            $this->values,
        );
    }
}
