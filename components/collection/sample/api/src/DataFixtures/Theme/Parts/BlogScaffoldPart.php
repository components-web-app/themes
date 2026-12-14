<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\IriConverterInterface;
use App\DataFixtures\Theme\Content;
use App\Entity\BlogArticleData;
use App\Entity\Title;
use Silverback\ApiComponentsBundle\Entity\Component\Collection;
use Silverback\ApiComponentsBundle\Fixture\Builder\PageBuilder;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

class BlogScaffoldPart implements ScaffoldPartInterface
{
    private const array ARTICLES = [
        ['2026-12-02', 'edit-the-page', 'Edit the page you’re looking at', 'A glass arch', '<p>Here, the page is the editor.</p><p>Sign in and press Edit. Click this paragraph and type. The text stays in the same font, at the same width, next to the same picture, so you can see at once whether a sentence is too long.</p><h2>Pictures work the same way</h2><p>Click the picture above to select it, then choose a new file. CWA makes the smaller sizes that phones need.</p><h2>The template does the layout</h2><p>Every article on this blog uses one page template. You supply the title, the picture and the words. Change the template once and every article follows.</p>'],
        ['2026-11-24', 'one-template', 'One template, every article', 'Three stacked glass blocks', '<p>Write the article, choose a picture, and the page template lays it out.</p><p>Each article has a title, a picture and some text. The template decides where they go, so every article looks like part of the same site.</p>'],
        ['2026-11-16', 'two-people', 'Two people, one paragraph', 'A glass triangle', '<p>Two editors can type in the same paragraph at the same time.</p><p>Open this page in two windows and sign in to both. Press Edit, click this paragraph in each and start typing. Each window shows the other’s changes.</p>'],
        ['2026-11-05', 'drafts', 'Keep a draft out of sight', 'A glass ball beside a glass cube', '<p>Rewrite live text over several days while visitors still see the old version.</p><p>Your changes are saved as a draft until you publish them.</p>'],
        ['2026-10-27', 'move-a-page', 'Move a page without breaking links', 'Four glass columns, each taller than the last', '<p>Change a page’s address and the old one redirects to it.</p><p>Pages can sit inside other pages, <a href="/topic-1/chapter-one">like this one</a>. Change the outer page’s address and you can move the pages inside it too. Their old links redirect as well.</p>'],
        ['2026-10-13', 'what-editors-can-change', 'Decide what editors can change', 'A glass ring', '<p>Developers choose which components and styles each part of a page accepts.</p><p>The menu on this site only accepts links, for example. An editor can add one, but can’t drop a video in by mistake.</p>'],
    ];

    public function __construct(
        private readonly Content $content,
        private readonly IriConverterInterface $iriConverter,
    ) {}

    public static function getPriority(): int
    {
        return 50;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->pages['blog-page'] = ['Blog', 'A list of articles that share one template.'];
        $state->homeSections[] = $this->content->section('From the blog', [$this->latestArticles($cwa)], 'All articles', 'blog-page');

        $cwa->page('blog', 'PrimaryPageTemplate', layout: 'main', route: '/blog', routeName: 'blog-page',
            configure: function (PageBuilder $p) {
                $p->title('Blog')->metaDescription('Short reads on what you can do with CWA.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Blog', 'Short reads on what you can do with CWA.'));
                $p->group('primary')->add($this->articles(12));
            }
        );

        $cwa->page('blog-template', 'ArticlePageTemplate', layout: 'main', isTemplate: true,
            configure: function (PageBuilder $p) use ($cwa) {
                $p->group('image')->pageDataPosition(BlogArticleData::class, 'image');
                $p->group('primary')->pageDataPosition(BlogArticleData::class, 'htmlContent');
                $p->group('related')->add($this->content->section('Read next', [$this->latestArticles($cwa)], 'All articles', 'blog-page'));
            }
        );

        foreach (self::ARTICLES as $index => [$date, $slug, $title, $alt, $html]) {
            if (!$state->hasNestedPages) {
                $html = str_replace(', <a href="/topic-1/chapter-one">like this one</a>', '', $html);
            }
            $article = new BlogArticleData();
            $article->setTitle($title);
            $article->setMetaDescription($this->content->summary($html));
            $article->image = $this->content->image("glass-$index.webp", $alt);
            $article->htmlContent = $this->content->text($html);

            // The builder sets createdAt to now; this runs after that, and only for an article this load created.
            $cwa->pageData($article, template: 'blog-template', route: "/blog/$slug")
                ->onRoutesCreated(static fn () => $article->createdAt = new \DateTimeImmutable($date));
        }
    }

    private function articles(int $perPage): Collection
    {
        $collection = new Collection();
        $collection->setPerPage($perPage);
        $collection->setResourceIri($this->iriConverter->getIriFromResource(BlogArticleData::class, operation: (new GetCollection())->withClass(BlogArticleData::class)));

        return $collection;
    }

    private function latestArticles(CwaFixtureBuilder $cwa): Collection
    {
        // One more than it shows, as an article leaves itself out.
        $collection = $this->articles(4);
        $cwa->component($collection)->uiComponent('Latest');

        return $collection;
    }
}
