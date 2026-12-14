<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\NavigationLink;
use App\Entity\Title;
use Silverback\ApiComponentsBundle\Fixture\Builder\PageBuilder;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

class CoreScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 100;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $layout = $cwa->layout('main', 'Primary');
        $state->navGroup = $layout->group('top', allow: [NavigationLink::class]);
        $state->footerGroup = $layout->group('bottom', allow: [NavigationLink::class]);

        $cwa->page('home', 'HomePageTemplate', layout: 'main', route: '/', routeName: 'home-page',
            configure: function (PageBuilder $p) use ($state) {
                $p->title('Make it yours')->metaDescription('A live CWA website you can sign in to and change.');
                $p->group('heading', allow: [Title::class], max: 1)
                    ->add($this->content->title('Make it yours', 'This is a live CWA website. Sign in and change anything you like.'));
                $state->homeButtonsGroup = $p->group('buttons', allow: [NavigationLink::class], max: 2, allowUi: [NavigationLink::class => ['ui' => ['CwaComponentNavigationLinkUiButton']]]);
                $state->homePrimaryGroup = $p->group('primary');
            }
        );
    }
}
