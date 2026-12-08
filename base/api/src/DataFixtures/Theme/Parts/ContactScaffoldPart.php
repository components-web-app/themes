<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Title;
use App\Form\ContactFormType;
use Silverback\ApiComponentsBundle\Fixture\Builder\PageBuilder;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

class ContactScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 35;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $note = $this->content->text('<p>This form checks your answers but doesn’t send them. <a href="/form">See every type of field</a>.</p>');
        $cwa->component($note)->uiComponent('Callout');

        $state->pages['contact-page'] = ['Contact', 'A form with error messages.'];
        $cwa->page('contact', 'PrimaryPageTemplate', layout: 'main', route: '/contact', routeName: 'contact-page',
            configure: function (PageBuilder $p) use ($note) {
                $p->title('Contact')->metaDescription('A form with error messages.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Contact', 'Send it empty to see the error messages.'));
                $p->group('primary')
                    ->add($this->content->form(ContactFormType::class, 'ContactForm'))
                    ->add($note);
            }
        );
    }
}
