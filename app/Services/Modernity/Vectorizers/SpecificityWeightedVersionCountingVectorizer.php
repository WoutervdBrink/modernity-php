<?php

namespace App\Services\Modernity\Vectorizers;

use App\Contracts\Modernity\TurboDocumentVectorizer;
use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;
use App\Data\Analysis\Turbo\TurboNode;
use App\Data\Analysis\VersionAxis;

/**
 * Consider three hypothetical AST nodes, with maximum considered version PHP 8.5:
 *
 * <ul>
 *     <li><strong>A</strong>: supported since PHP 8.1;</li>
 *     <li><strong>B</strong>: supported since PHP 8.4;</li>
 *     <li><strong>C</strong>: supported only in PHP 8.5;</li>
 * </ul>
 *
 * Arguably, Node C tells considerably more about the version requirements of the source code than node A does. Node A
 * is supported in five versions, while node C is only supported in one.
 *
 * We calculate a specificity weight as w(n) = 1 - (|Sn|/N), where:
 *
 * <ul>
 *     <li>|Sn| is the number of versions supporting a node,</li>
 *     <li>N is the total number of considered versions.</li>
 * </ul>
 *
 * This weight is added to every supported version.
 */
final class SpecificityWeightedVersionCountingVectorizer implements TurboDocumentVectorizer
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
        $consideredVersions = $axis->count();

        foreach ($nodes as $node) {
            foreach ($node->ranges as $range) {
                $min = $range->min ?? 0;
                $max = $range->max ?? $consideredVersions - 1;

                $supportedVersions = ($max - $min) + 1;
                $weight = 1 - ($supportedVersions / $consideredVersions);

                for (
                    $version = $min;
                    $version <= $max;
                    $version++
                ) {
                    $vector->addAt($version, $weight);
                }
            }

            $vector = $vector->add(self::vectorizeNodes($axis, $node->children));
        }

        return $vector;
    }
}
