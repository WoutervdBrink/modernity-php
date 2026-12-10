<?php

namespace App\Services\Modernity\Vectorizers;

use App\Contracts\Modernity\TurboDocumentVectorizer;
use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;
use App\Data\Analysis\Turbo\TurboNode;
use App\Data\Analysis\VersionAxis;
use Ds\Set;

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

        $vector = new ModernityVector($axis);

        self::vectorizeNodes($vector, $axis, $document->roots);

        return $vector;
    }

    /**
     * @param  TurboNode[]  $nodes
     */
    private static function vectorizeNodes(ModernityVector $vector, VersionAxis $axis, array $nodes): void
    {
        $consideredVersions = $axis->count();

        foreach ($nodes as $node) {
            /** @var Set<int> $versions */
            $versions = new Set;

            foreach ($node->ranges as $range) {
                $min = $range->min ?? 0;
                $max = $range->max ?? $consideredVersions - 1;

                $versions->add(...range($min, $max));
            }

            $weight = 1.0 - ($versions->count() / $consideredVersions);

            foreach ($versions as $version) {
                $vector->addAt($version, $weight);
            }

            self::vectorizeNodes($vector, $axis, $node->children);
        }
    }
}
