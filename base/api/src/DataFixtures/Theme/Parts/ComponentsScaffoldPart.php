<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Columns;
use App\Entity\Price;
use App\Entity\Question;
use App\Entity\Quote;
use App\Entity\Title;
use App\Entity\Video;
use Silverback\ApiComponentsBundle\Fixture\Builder\PageBuilder;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

class ComponentsScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 60;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->pages['components-page'] = ['Components', 'The building blocks of a page.'];
        $cwa->page('components', 'PrimaryPageTemplate', layout: 'main', route: '/components', routeName: 'components-page',
            configure: function (PageBuilder $p) use ($cwa) {
                $p->title('Components')->metaDescription('The building blocks of a page.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Components', 'Move them, change them, delete them.'));
                $p->group('primary')
                    ->add($this->content->section('Columns', [$this->columns($cwa)]))
                    ->add($this->content->section('Cards', [
                        $this->content->card('Card one', 'A picture, a title and a line of text.', asset: 'glass-1.webp', alt: 'Three stacked glass blocks'),
                        $this->content->card('Card two', 'Link it to any page.', 'home-page', 'glass-5.webp', 'A glass ring'),
                        $this->content->card('Card three', 'Or leave the picture out.', asset: 'glass-3.webp', alt: 'A glass ball beside a glass cube'),
                    ], grid: true))
                    ->add($this->content->section('Video', [$this->video($cwa)]))
                    ->add($this->content->section(null, [$this->quote($cwa)]))
                    ->add($this->content->section('Prices', [
                        $this->price($cwa, 'Small', '£10', 'For one person'),
                        $this->price($cwa, 'Medium', '£25', 'For a team', 'style:highlight'),
                        $this->price($cwa, 'Large', '£60', 'For everyone'),
                    ], grid: true))
                    ->add($this->content->section('Questions', [
                        $this->question($cwa, 'Can I reorder these?', 'Yes. Sign in, press Edit, and move a question up or down.'),
                        $this->question($cwa, 'Can I add another?', 'Yes, above or below any question.'),
                        $this->question($cwa, 'Can I use this on other pages?', 'Yes, wherever the developer allows it.'),
                    ]));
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

    private function video(CwaFixtureBuilder $cwa): Video
    {
        $video = new Video();
        $video->title = 'A short video';
        $video->url = 'https://vimeo.com/887704870';
        $video->file = $this->content->file('glass-4.webp');

        return $cwa->publish($video);
    }

    private function quote(CwaFixtureBuilder $cwa): Quote
    {
        $quote = new Quote();
        $quote->text = 'A quote from someone who likes what you do.';
        $quote->name = 'Their name';

        return $cwa->publish($quote);
    }

    private function price(CwaFixtureBuilder $cwa, string $name, string $amount, string $note, string ...$styles): Price
    {
        $price = new Price();
        $price->name = $name;
        $price->price = $amount;
        $price->note = $note;
        $price->uiClassNames = $styles ?: null;

        return $cwa->publish($price);
    }

    private function question(CwaFixtureBuilder $cwa, string $text, string $answer): Question
    {
        $question = new Question();
        $question->question = $text;
        $question->html = "<p>$answer</p>";

        return $cwa->publish($question);
    }
}
