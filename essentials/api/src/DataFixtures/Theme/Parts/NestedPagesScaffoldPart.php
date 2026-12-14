<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\NestedPageData;
use Silverback\ApiComponentsBundle\Fixture\Builder\PageBuilder;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

class NestedPagesScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        // Before the blog, which links here.
        return 55;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->hasNestedPages = true;
        $cwa->page('nested-topic-template', 'NestedTopicTemplate', layout: 'main', isTemplate: true,
            configure: function (PageBuilder $p) {
                $p->group('primary')->pageDataPosition(NestedPageData::class, 'introContent');
            }
        );

        $topic = new NestedPageData();
        $topic->setTitle('Topic 1')->setMetaDescription('A topic with chapters inside it.');
        $topic->introContent = $this->content->text('<p>This text belongs to the topic. The chapter is below it.</p>');

        $cwa->pageData($topic, template: 'nested-topic-template', routeName: 'topic-1')
            ->nested(function (CwaFixtureBuilder $child) {
                foreach (['one', 'two'] as $number) {
                    $child->page("topic-1-chapter-$number", 'NestedSubPageTemplate', layout: 'main',
                        configure: function (PageBuilder $p) use ($number) {
                            $p->title('Chapter '.ucfirst($number));
                            $p->group('primary')->add($this->content->text("<p>This is chapter $number.</p>"));
                        }
                    );
                }
            })
            ->onRoutesCreated(function (array $chapters) use ($topic) {
                $topic->getRoute()?->setRedirect($chapters[0]->getRoute());
                foreach ($chapters as $chapter) {
                    $links[] = sprintf('<li><a href="%s">%s</a></li>', $chapter->getRoute()->getPath(), $chapter->getPage()->getTitle());
                }
                $topic->introContent->html .= '<ul>'.implode('', $links).'</ul>';
            });
    }
}
