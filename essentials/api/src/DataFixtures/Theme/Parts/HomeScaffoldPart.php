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

        // A button for each page. The Card component's sample doesn't change Home: essentials works without it.
        $buttons = [];
        foreach ($state->pages as $routeName => [$label]) {
            $buttons[] = $this->content->button($label, $routeName, null, 'style:outline');
        }
        foreach ([$this->content->section(null, $buttons), ...$state->homeSections] as $section) {
            $state->homePrimaryGroup?->add($section);
        }
    }
}
