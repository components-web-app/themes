<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\CheeseShop;

use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\IriConverterInterface;
use App\DataFixtures\ScaffoldInterface;
use App\DataFixtures\Theme\Content;
use App\DataFixtures\Theme\ThemeScaffold;
use App\Entity\BlogArticleData;
use App\Entity\Card;
use App\Entity\Columns;
use App\Entity\Component\Sign;
use App\Entity\HtmlContent;
use App\Entity\Image;
use App\Entity\NavigationLink;
use App\Entity\Price;
use App\Entity\ProductData;
use App\Entity\Question;
use App\Entity\Title;
use App\Form\OrderFormType;
use Silverback\ApiComponentsBundle\Entity\Component\Collection;
use Silverback\ApiComponentsBundle\Entity\Core\AbstractComponent;
use Silverback\ApiComponentsBundle\Fixture\Builder\PageBuilder;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;

/** The shop's pages, in place of base's example pages. */
#[AsDecorator(ThemeScaffold::class)]
class CheeseShopScaffold implements ScaffoldInterface
{
    // picture => name, price, what it's like, a tip for its own page, what the picture shows
    private const array CHEESES = [
        'cheddar' => ['Cheddar', '£2.80 for 100g', 'Firm and sharp, wrapped in cloth.', 'Good on its own, and better on toast.', 'A wedge of Cheddar with a cloth rind'],
        'parmesan' => ['Parmesan', '£3.60 for 100g', 'Grainy, salty and good for grating.', 'Save the rind for soup.', 'A rough wedge of Parmesan with two broken pieces'],
        'red-leicester' => ['Red Leicester', '£2.40 for 100g', 'Mild, nutty and very orange.', 'It makes a good sandwich.', 'A bright orange wedge of Red Leicester'],
        'emmental' => ['Emmental', '£2.60 for 100g', 'Sweet and springy. Melts well.', 'Try it in a toastie.', 'A wedge of Emmental full of holes'],
        'gouda' => ['Gouda', '£2.50 for 100g', 'Smooth with a hint of caramel.', 'A good one to start a cheeseboard with.', 'A wheel of Gouda in yellow wax with a piece cut out'],
        'edam' => ['Edam', '£2.20 for 100g', 'Mild, and the one in red wax.', 'Children usually like it.', 'A ball of Edam in red wax with a piece cut out'],
        'suluguni' => ['Suluguni', '£2.90 for 100g', 'Georgian, springy and a little salty.', 'Fry a slice until it’s golden.', 'A pale wheel of Suluguni with one slice cut'],
        'brie' => ['Brie', '£2.70 for 100g', 'Soft and buttery. Eat the rind too.', 'Take it out of the fridge an hour before.', 'A wheel of Brie with one slice cut'],
        'goats-cheese' => ['Goat’s cheese', '£3.20 for 100g', 'Fresh and lemony, rolled in ash.', 'Crumble it over a salad.', 'A log of goat’s cheese in ash, with a slice beside it'],
        'imeretian' => ['Imeretian', '£2.60 for 100g', 'Georgian, fresh, white and mild.', 'Bake it inside bread to make khachapuri.', 'A white Imeretian cheese with basket marks, cut open'],
        'stilton' => ['Stilton', '£3.10 for 100g', 'Blue, crumbly and rich.', 'Good with pears and walnuts.', 'Half a Stilton showing its blue veins'],
    ];

    private const array ARTICLES = [
        ['2026-12-03', 'build-a-cheeseboard', 'Build a cheeseboard', 'stilton', '<p>Pick one hard cheese, one soft and one blue.</p><p>Allow about 100g of cheese for each person after a meal. Three good pieces look better than six small ones, and there’s less to wrap up at the end.</p><h2>Add something sweet</h2><p>Grapes, pears and honey all work, and so does a plain cracker.</p><h2>Take it out early</h2><p>Cheese tastes of very little straight from the fridge. Give it an hour.</p>'],
        ['2026-11-19', 'keep-cheese-fresh', 'Keep cheese fresh', 'cheddar', '<p>Wrap it in waxed paper, not cling film.</p><p>Cheese needs a little air. Keep it in the vegetable drawer, where it’s less dry, and use fresh paper each time you cut some.</p>'],
        ['2026-11-04', 'which-rinds-can-you-eat', 'Which rinds can you eat?', 'brie', '<p>White, downy rinds are there to be eaten. Wax and cloth aren’t.</p><p>Parmesan rind is too hard to chew, but drop a piece into a pan of soup and it adds plenty of flavour.</p>'],
        ['2026-10-21', 'why-emmental-has-holes', 'Why Emmental has holes', 'emmental', '<p>The holes are bubbles.</p><p>Bacteria in the cheese give off gas while it ripens. The gas can’t escape through the rind, so it collects in bubbles, and each one leaves a hole.</p>'],
    ];

    public function __construct(
        private readonly Content $content,
        private readonly IriConverterInterface $iriConverter,
    ) {}

    public function build(CwaFixtureBuilder $cwa): void
    {
        $layout = $cwa->layout('main', 'Primary');
        $menu = $layout->group('top', allow: [NavigationLink::class]);
        $details = $layout->group('details', allow: [HtmlContent::class]);
        $footer = $layout->group('bottom', allow: [NavigationLink::class]);

        $this->home($cwa);
        $this->cheeses($cwa);
        $this->products($cwa);
        $this->order($cwa);
        $this->blog($cwa);

        foreach (['Home' => 'home-page', 'Cheeses' => 'cheeses-page', 'Order' => 'order-page', 'Blog' => 'blog-page'] as $label => $route) {
            $menu->add($this->content->link($label, $route));
        }
        $details
            ->add($this->content->text('<h2>Opening hours</h2><p>Tuesday to Friday, 9am to 5pm<br>Saturday, 8am to 4pm</p>'))
            ->add($this->content->text('<h2>Find us</h2><p>12 Market Street<br>Anytown</p>'))
            ->add($this->content->text('<h2>Ask us</h2><p>01632 960123<br><a href="mailto:hello@example.com">hello@example.com</a></p>'));
        $footer
            ->add($this->content->link('Sign in', url: '/login'))
            ->add($this->content->link('Made with CWA', url: 'https://cwa.rocks'));
    }

    private function home(CwaFixtureBuilder $cwa): void
    {
        $banner = $this->content->image('counter.webp', 'A shop counter with nine kinds of cheese');
        $cwa->component($banner)->uiComponent('Banner');

        $columns = new Columns();
        $builder = $cwa->component($columns)->uiClassNames('style:middle');
        $builder->group('left')->add($this->content->image('goats-cheese.webp', self::CHEESES['goats-cheese'][4]));
        $builder->group('right')
            ->add($this->content->text('<h2>Let us choose</h2><p>Tell us how many people are coming and what they like. We’ll cut a board for you to collect, with crackers and grapes.</p>'))
            ->add($this->content->button('Order a cheeseboard', 'order-page'));

        $cwa->page('home', 'HomePageTemplate', layout: 'main', route: '/', routeName: 'home-page',
            configure: function (PageBuilder $p) use ($cwa, $banner, $columns) {
                $p->title('The Cheese Shop')->metaDescription('Eleven cheeses on the counter, cut to order.');
                $p->group('image', allow: [Image::class], max: 1, allowUi: [Image::class => ['ui' => ['CwaComponentImageUiBanner']]])->add($banner);
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Cheese, cut to order', 'Taste it before you buy it.'));
                $p->group('buttons', allow: [NavigationLink::class], max: 2, allowUi: [NavigationLink::class => ['ui' => ['CwaComponentNavigationLinkUiButton']]])
                    ->add($this->content->button('See the cheeses', 'cheeses-page'))
                    ->add($this->content->button('Order a cheeseboard', 'order-page', null, 'style:outline'));
                $p->group('primary')
                    ->add($this->content->section('On the counter', $this->cards($cwa, ['stilton', 'red-leicester', 'brie']), 'All cheeses', 'cheeses-page', grid: true))
                    ->add($columns)
                    ->add($this->content->section('Blog', [$this->latestArticles($cwa)], 'All articles', 'blog-page'));
            }
        );
    }

    private function cheeses(CwaFixtureBuilder $cwa): void
    {
        $cwa->page('cheeses', 'CheeseListPageTemplate', layout: 'main', route: '/cheeses', routeName: 'cheeses-page',
            configure: function (PageBuilder $p) use ($cwa) {
                $p->title('Cheeses')->metaDescription('What’s on the counter, and what it costs.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Cheeses', 'Ask for as much or as little as you like.'));
                $p->group('signs', allow: [Sign::class])->add($this->sign($cwa, 'Cheese, cut to order'));
                $cards = $p->group('cheeses', allow: [Card::class]);
                foreach ($this->cards($cwa, array_keys(self::CHEESES)) as $card) {
                    $cards->add($card);
                }
            }
        );
    }

    private function products(CwaFixtureBuilder $cwa): void
    {
        $cwa->page('product-template', 'ProductPageTemplate', layout: 'main', isTemplate: true,
            configure: function (PageBuilder $p) {
                $p->group('photo', allow: [Image::class], max: 1)->pageDataPosition(ProductData::class, 'photo');
                $p->group('signs', allow: [Sign::class], max: 1)->pageDataPosition(ProductData::class, 'sign');
            }
        );

        foreach (self::CHEESES as $slug => [$name, $price, $line, $tip, $alt]) {
            $product = new ProductData();
            $product->setTitle($name);
            $product->setMetaDescription("$line $tip");
            $product->description = "$line $tip";
            $product->photo = $this->content->image("$slug.webp", $alt);
            $product->sign = $this->sign($cwa, $price, 'style:ticket');
            $cwa->pageData($product, template: 'product-template', route: "/cheeses/$slug", routeName: "cheese-$slug");
        }
    }

    private function order(CwaFixtureBuilder $cwa): void
    {
        $note = $this->content->text('<p>This is an example shop. The form checks your answers but doesn’t send them.</p>');
        $cwa->component($note)->uiComponent('Callout');

        $cwa->page('order', 'PrimaryPageTemplate', layout: 'main', route: '/order', routeName: 'order-page',
            configure: function (PageBuilder $p) use ($cwa, $note) {
                $p->title('Order a cheeseboard')->metaDescription('Cheeseboards for two, four or eight, ready to collect.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Order a cheeseboard', 'Order by noon and collect it the next day we’re open.'));
                $p->group('primary')
                    ->add($this->content->section(null, [
                        $this->price($cwa, 'For two', '£14', 'Three cheeses'),
                        $this->price($cwa, 'For four', '£26', 'Four cheeses', 'style:highlight'),
                        $this->price($cwa, 'For eight', '£48', 'Six cheeses'),
                    ], grid: true))
                    ->add($this->content->form(OrderFormType::class, 'OrderForm'))
                    ->add($note)
                    ->add($this->content->section('Questions', [
                        $this->question($cwa, 'Can I choose the cheeses?', 'Yes. Write them in the last box and we’ll use them if they’re in.'),
                        $this->question($cwa, 'What comes with it?', 'Crackers and grapes. Tell us if you’d like the crackers gluten free.'),
                        $this->question($cwa, 'Do I need to bring the board back?', 'No. It comes in a box, so use your own board.'),
                    ]));
            }
        );
    }

    private function blog(CwaFixtureBuilder $cwa): void
    {
        $cwa->page('blog', 'PrimaryPageTemplate', layout: 'main', route: '/blog', routeName: 'blog-page',
            configure: function (PageBuilder $p) {
                $p->title('Blog')->metaDescription('Short reads about cheese.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Blog', 'Things customers ask us.'));
                $p->group('primary')->add($this->collection(12));
            }
        );
        $cwa->page('article-template', 'ArticlePageTemplate', layout: 'main', isTemplate: true,
            configure: function (PageBuilder $p) use ($cwa) {
                $p->group('image')->pageDataPosition(BlogArticleData::class, 'image');
                $p->group('primary')->pageDataPosition(BlogArticleData::class, 'htmlContent');
                $p->group('related')->add($this->content->section('Read next', [$this->latestArticles($cwa)], 'All articles', 'blog-page'));
            }
        );

        foreach (self::ARTICLES as [$date, $slug, $title, $cheese, $html]) {
            $article = new BlogArticleData();
            $article->setTitle($title);
            $article->setMetaDescription($this->content->summary($html));
            $article->image = $this->content->image("$cheese.webp", self::CHEESES[$cheese][4]);
            $article->htmlContent = $this->content->text($html);

            // The builder sets createdAt to now; this runs after that, and only for an article this load created.
            $cwa->pageData($article, template: 'article-template', route: "/blog/$slug")
                ->onRoutesCreated(static fn () => $article->createdAt = new \DateTimeImmutable($date));
        }
    }

    /**
     * Each links to its cheese's page.
     *
     * @param list<string> $cheeses
     *
     * @return list<Card>
     */
    private function cards(CwaFixtureBuilder $cwa, array $cheeses): array
    {
        return array_map(function (string $cheese) use ($cwa): Card {
            [$name, $price, $line, , $alt] = self::CHEESES[$cheese];
            $card = new Card();
            $card->title = $name;
            $card->text = "$price. $line";
            $card->file = $this->content->file("$cheese.webp");
            $card->alt = $alt;
            $cwa->component($card)->linkRoute('route', "cheese-$cheese");

            return $cwa->publish($card);
        }, $cheeses);
    }

    private function sign(CwaFixtureBuilder $cwa, string $text, string ...$styles): Sign
    {
        $sign = new Sign();
        $sign->text = $text;
        $sign->uiClassNames = $styles ?: null;

        return $cwa->publish($sign);
    }

    private function price(CwaFixtureBuilder $cwa, string $name, string $amount, string $note, string ...$styles): AbstractComponent
    {
        $price = new Price();
        $price->name = $name;
        $price->price = $amount;
        $price->note = $note;
        $price->uiClassNames = $styles ?: null;

        return $cwa->publish($price);
    }

    private function question(CwaFixtureBuilder $cwa, string $text, string $answer): AbstractComponent
    {
        $question = new Question();
        $question->question = $text;
        $question->html = "<p>$answer</p>";

        return $cwa->publish($question);
    }

    private function collection(int $perPage): Collection
    {
        $collection = new Collection();
        $collection->setPerPage($perPage);
        $collection->setResourceIri($this->iriConverter->getIriFromResource(BlogArticleData::class, operation: (new GetCollection())->withClass(BlogArticleData::class)));

        return $collection;
    }

    private function latestArticles(CwaFixtureBuilder $cwa): Collection
    {
        // One more than it shows, as an article leaves itself out.
        $collection = $this->collection(4);
        $cwa->component($collection)->uiComponent('Latest');

        return $collection;
    }
}
