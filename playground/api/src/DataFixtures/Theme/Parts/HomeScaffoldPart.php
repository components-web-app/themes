<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

class HomeScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 20;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->homeButtonsGroup?->add($this->content->button('Start editing', url: '/login'));

        $cards = [];
        foreach ($state->pages as $routeName => [$label, $text]) {
            $cards[] = $this->content->card($label, $text, $routeName);
        }
        foreach ([$this->content->section(null, $cards, grid: true), ...$state->homeSections] as $section) {
            $state->homePrimaryGroup?->add($section);
        }
    }
}
