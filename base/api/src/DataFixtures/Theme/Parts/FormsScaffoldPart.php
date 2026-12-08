<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Title;
use App\Form\ExampleFormType;
use Silverback\ApiComponentsBundle\Fixture\Builder\PageBuilder;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

class FormsScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 30;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $cwa->page('form', 'PrimaryPageTemplate', layout: 'main', route: '/form', routeName: 'form-page',
            configure: function (PageBuilder $p) {
                $p->title('Every form field')->metaDescription('A form with every Symfony field type, to copy from.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Every form field'));
                $p->group('primary')->add($this->content->form(ExampleFormType::class, 'ExampleForm'));
            }
        );
    }
}
