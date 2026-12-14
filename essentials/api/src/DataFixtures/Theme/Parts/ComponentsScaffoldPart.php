<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Columns;
use App\Entity\Title;
use Silverback\ApiComponentsBundle\Fixture\Builder\PageBuilder;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

// The Components page: columns, then a section from each component sample that's been added.
class ComponentsScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    // After the samples (61 to 69), which add their sections first.
    public static function getPriority(): int
    {
        return 60;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->pages['components-page'] = ['Components', 'The building blocks of a page.'];
        $cwa->page('components', 'PrimaryPageTemplate', layout: 'main', route: '/components', routeName: 'components-page',
            configure: function (PageBuilder $p) use ($cwa, $state) {
                $p->title('Components')->metaDescription('The building blocks of a page.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Components', 'Move them, change them, delete them.'));
                $primary = $p->group('primary')->add($this->content->section('Columns', [$this->columns($cwa)]));
                foreach ($state->componentSections as $section) {
                    $primary->add($section);
                }
            }
        );
    }

    private function columns(CwaFixtureBuilder $cwa): Columns
    {
        $columns = new Columns();
        $builder = $cwa->component($columns)->uiClassNames('style:middle');
        $builder->group('left')->add($this->content->image('glass-0.webp', 'A glass arch'));
        $builder->group('right')
            ->add($this->content->text('<h3>Components inside a component.</h3><p>Each column holds its own components. There’s an image in the left one, and text and buttons in the right. Add more to either.</p>'))
            ->add($this->content->button('Button', 'home-page'))
            ->add($this->content->button('Outline button', 'home-page', null, 'style:outline'));

        return $columns;
    }
}
