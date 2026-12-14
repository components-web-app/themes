<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\Entity\Section;
use Silverback\ApiComponentsBundle\Fixture\Builder\GroupBuilder;

class ScaffoldState
{
    public ?GroupBuilder $navGroup = null;
    public ?GroupBuilder $footerGroup = null;
    public ?GroupBuilder $homeButtonsGroup = null;
    public ?GroupBuilder $homePrimaryGroup = null;

    // What each part adds to the menu and Home, so a project without a part has no link to its pages.
    /** @var array<string, array{string, string}> route name => menu label, card text */
    public array $pages = [];
    /** @var list<Section> */
    public array $homeSections = [];
    /** @var list<Section> The sections a component's sample adds to the Components page. */
    public array $componentSections = [];
    public bool $hasNestedPages = false;
}
