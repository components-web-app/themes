<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme;

use App\DataFixtures\ScaffoldInterface;
use App\DataFixtures\Theme\Parts\ScaffoldPartInterface;
use App\DataFixtures\Theme\Parts\ScaffoldState;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

/** The playground's example pages, in place of the template's starter home page: one part for each area of the site. */
class ThemeScaffold implements ScaffoldInterface
{
    /** @param iterable<ScaffoldPartInterface> $parts */
    public function __construct(
        #[AutowireIterator('app.theme_part', defaultPriorityMethod: 'getPriority')]
        private readonly iterable $parts,
    ) {}

    public function build(CwaFixtureBuilder $cwa): void
    {
        $state = new ScaffoldState();
        foreach ($this->parts as $part) {
            $part->build($cwa, $state);
        }
    }
}
