<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

class NavigationScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 10;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->navGroup?->add($this->content->link('Home', 'home-page'));
        foreach ($state->pages as $routeName => [$label]) {
            $state->navGroup?->add($this->content->link($label, $routeName));
        }
        $state->footerGroup?->add($this->content->link('Read the docs at cwa.rocks', url: 'https://cwa.rocks'));
    }
}
