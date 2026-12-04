<?php

namespace App\Contracts\Modernity;

use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;

interface TurboDocumentVectorizer
{
    public function vectorize(TurboDocument $document): ModernityVector;
}
