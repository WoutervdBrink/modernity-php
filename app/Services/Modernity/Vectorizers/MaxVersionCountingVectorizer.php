<?php

namespace App\Services\Modernity\Vectorizers;

use App\Contracts\Modernity\TurboDocumentVectorizer;
use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;
use App\Data\Analysis\Turbo\TurboNode;
use App\Data\Analysis\VersionAxis;

final class MaxVersionCountingVectorizer implements TurboDocumentVectorizer
{
    public function vectorize(TurboDocument $document): ModernityVector
    {
        $axis = new VersionAxis($document->versions);

        $vector = new ModernityVector($axis);

        self::vectorizeNodes($vector, $axis, $document->roots);

        return $vector;
    }

    /**
     * @param  TurboNode[]  $nodes
     */
    private static function vectorizeNodes(ModernityVector $vector, VersionAxis $axis, array $nodes): void
    {
        foreach ($nodes as $node) {
            foreach ($node->ranges as $range) {
                if ($range->max !== null) {
                    $vector->addAt($range->max);
                }
            }

            self::vectorizeNodes($vector, $axis, $node->children);
        }
    }
}
