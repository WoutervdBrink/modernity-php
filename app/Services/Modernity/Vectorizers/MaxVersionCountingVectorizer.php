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

        return self::vectorizeNodes($axis, $document->roots);
    }

    /**
     * @param  TurboNode[]  $nodes
     */
    private static function vectorizeNodes(VersionAxis $axis, array $nodes): ModernityVector
    {
        $vector = new ModernityVector($axis);

        foreach ($nodes as $node) {
            foreach ($node->ranges as $range) {
                if ($range->max !== null) {
                    $vector->addAt($range->max);
                }
            }

            $vector = $vector->add(self::vectorizeNodes($axis, $node->children));
        }

        return $vector;
    }
}
