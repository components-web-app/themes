<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\CheeseShop;

use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\IriConverterInterface;
use App\DataFixtures\ScaffoldInterface;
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
use Cwa\ApiBundle\Entity\Component\Collection;
use Cwa\ApiBundle\Entity\Core\AbstractComponent;
use Cwa\ApiBundle\Fixture\Builder\PageBuilder;
use Cwa\ApiBundle\Fixture\CwaFixtureBuilder;

/** The shop's pages, in place of the template's starter home page. */
class CheeseShopScaffold implements ScaffoldInterface
{
    // picture => name, price, what it's like, a tip for its own page, what the picture shows, where it's from, its milk, what it's good with
    private const array CHEESES = [
        'cheddar' => ['Cheddar', '£2.80 for 100g', 'Firm and sharp, wrapped in cloth.', 'Good on its own, and better on toast.', 'A wedge of Cheddar with a cloth rind', 'Somerset, England', 'Cow', 'Apples and chutney'],
        'parmesan' => ['Parmesan', '£3.60 for 100g', 'Grainy, salty and good for grating.', 'Save the rind for soup.', 'A rough wedge of Parmesan with two broken pieces', 'Emilia-Romagna, Italy', 'Cow', 'Pasta, or pears and honey'],
        'red-leicester' => ['Red Leicester', '£2.40 for 100g', 'Mild, nutty and very orange.', 'It makes a good sandwich.', 'A bright orange wedge of Red Leicester', 'Leicestershire, England', 'Cow', 'Crusty bread and pickle'],
        'emmental' => ['Emmental', '£2.60 for 100g', 'Sweet and springy. Melts well.', 'Try it in a toastie.', 'A wedge of Emmental full of holes', 'The Emme valley, Switzerland', 'Cow', 'Ham and mustard'],
        'gouda' => ['Gouda', '£2.50 for 100g', 'Smooth with a hint of caramel.', 'A good one to start a cheeseboard with.', 'A wheel of Gouda in yellow wax with a piece cut out', 'South Holland, the Netherlands', 'Cow', 'Pears and dark beer'],
        'edam' => ['Edam', '£2.20 for 100g', 'Mild, and the one in red wax.', 'Children usually like it.', 'A ball of Edam in red wax with a piece cut out', 'North Holland, the Netherlands', 'Cow', 'Rye bread and mustard'],
        'suluguni' => ['Suluguni', '£2.90 for 100g', 'Georgian, springy and a little salty.', 'Fry a slice until it’s golden.', 'A pale wheel of Suluguni with one slice cut', 'Samegrelo, Georgia', 'Cow', 'Tomatoes and warm cornbread'],
        'brie' => ['Brie', '£2.70 for 100g', 'Soft and buttery. Eat the rind too.', 'Take it out of the fridge an hour before.', 'A wheel of Brie with one slice cut', 'Île-de-France, France', 'Cow', 'A baguette and grapes'],
        'goats-cheese' => ['Goat’s cheese', '£3.20 for 100g', 'Fresh and lemony, rolled in ash.', 'Crumble it over a salad.', 'A log of goat’s cheese in ash, with a slice beside it', 'The Loire valley, France', 'Goat', 'Beetroot and honey'],
        'imeretian' => ['Imeretian', '£2.60 for 100g', 'Georgian, fresh, white and mild.', 'Bake it inside bread to make khachapuri.', 'A white Imeretian cheese with basket marks, cut open', 'Imereti, Georgia', 'Cow', 'Warm bread and fresh herbs'],
        'stilton' => ['Stilton', '£3.10 for 100g', 'Blue, crumbly and rich.', 'Good with pears and walnuts.', 'Half a Stilton showing its blue veins', 'The East Midlands, England', 'Cow', 'Pears, walnuts and port'],
    ];

    private const array ABOUT = [
        'cheddar' => '<p>Cheddar takes its name from the Somerset village where it was first made. Ours is wrapped in cloth, which lets it dry a little as it ages and gives it a firmer, crumblier bite.</p><h2>How to keep it</h2><p>Wrap it in waxed paper and keep it in the vegetable drawer. If the cut face dries out, grate that part and use it for cooking.</p>',
        'parmesan' => '<p>Parmesan is aged for at least a year, and often two or three. The crunchy white specks are crystals that form as it gets older, and they’re a good sign.</p><h2>How to keep it</h2><p>It lasts for weeks in the fridge, wrapped in waxed paper. Grate only what you need, as it loses its flavour quickly once it’s grated.</p>',
        'red-leicester' => '<p>The colour comes from annatto, a seed that has been used to dye cheese for centuries. It adds very little flavour. The taste is mild and nutty, a little sweeter than Cheddar.</p><h2>How to use it</h2><p>It melts evenly and keeps its colour, so it’s a good one for toast, burgers and cheese sauce.</p>',
        'emmental' => '<p>Emmental comes in huge wheels, some weighing 100kg. We cut yours from a wedge on the counter, so you can see the holes before you choose.</p><h2>How to use it</h2><p>It melts into long strings. Use it in a toastie, or with Gruyère in a fondue.</p>',
        'gouda' => '<p>Gouda is named after the town where it was traded, not where it was made. The curd is washed with warm water, which takes away some of the sharpness and leaves it sweet.</p><h2>How to serve it</h2><p>Take it out of the fridge an hour before. Cut thin slices with a cheese plane, or small cubes if it’s for a board.</p>',
        'edam' => '<p>Edam is made with milk that has had some of its cream taken off, so it’s lighter than Gouda and a bit firmer. The red wax keeps it from drying out. Peel it off before you eat the cheese.</p><h2>How to use it</h2><p>It slices neatly and doesn’t mind a lunchbox, which makes it a good one for sandwiches.</p>',
        'suluguni' => '<p>Suluguni is a stretched cheese, like mozzarella, and it’s kept in brine. That’s what makes it springy and a little salty.</p><h2>How to use it</h2><p>Fry thick slices in a dry pan for two minutes a side. They go golden outside and hold their shape.</p>',
        'brie' => '<p>Brie ripens from the outside in. A young one has a firm white line through the middle, and a ripe one is soft all the way through. Tell us when you’ll be eating it and we’ll choose one to match.</p><h2>How to serve it</h2><p>Cut it in long slices from the middle to the edge, so everyone gets some of the rind.</p>',
        'goats-cheese' => '<p>The grey coat is food-safe ash. It’s traditional, and it helps the outside ripen gently while the middle stays fresh and white. You can eat all of it.</p><h2>How to use it</h2><p>Slice it into rounds and grill them on toast, or crumble it over roast vegetables while they’re hot.</p>',
        'imeretian' => '<p>This is the cheese you’ll find most often in Georgian kitchens. It’s ready in a day or two and drained in a basket, which leaves the marks on the outside.</p><h2>How to use it</h2><p>Crumble it into bread dough for khachapuri, or eat it fresh with tomatoes and herbs. It’s best within a few days.</p>',
        'stilton' => '<p>Only cheese made in Derbyshire, Leicestershire and Nottinghamshire can be called Stilton. Each one is pierced with steel needles to let the air in, and the blue grows along the holes.</p><h2>How to serve it</h2><p>Take it out of the fridge an hour before, and cut it in wedges from the middle so everyone gets some blue. Any that’s left is good stirred into soup.</p>',
    ];

    // date, slug, title, summary, picture, text
    private const array ARTICLES = [
        ['2026-12-03', 'build-a-cheeseboard', 'Build a cheeseboard', 'Three good pieces, something sweet, and an hour out of the fridge.', 'stilton', '<p>Pick one hard cheese, one soft and one blue. That’s the whole trick.</p><p>Allow about 100g of cheese for each person after a meal, or double that if the board is the meal. Three good pieces look better than six small ones, and there’s less to wrap up at the end.</p><h2>Choose the cheeses</h2><p>Start with the one you like most, then add two that are different from it. If you start with <a href="/cheeses/cheddar">Cheddar</a>, try <a href="/cheeses/brie">Brie</a> and <a href="/cheeses/stilton">Stilton</a>. If blue isn’t for you, swap it for <a href="/cheeses/goats-cheese">goat’s cheese</a>.</p><h2>Add something sweet</h2><p>Grapes, pears and honey all work, and so does a spoonful of chutney. They give you a rest between the richer bites.</p><ul><li>Pears with blue cheese</li><li>Apples with anything hard</li><li>Honey with goat’s cheese</li></ul><h2>Keep the crackers plain</h2><p>A cracker covered in seeds and salt is nice, but it’s all you’ll taste. Plain ones, or thin slices of baguette, let the cheese do the work.</p><h2>Take it out early</h2><p>Cheese tastes of very little straight from the fridge. Give it an hour, with a clean tea towel over the top so it doesn’t dry out.</p>'],
        ['2026-11-19', 'keep-cheese-fresh', 'Keep cheese fresh', 'Waxed paper, the vegetable drawer, and what to do about mould.', 'cheddar', '<p>Wrap it in waxed paper, not cling film. Cheese needs a little air.</p><p>Cling film traps moisture against the cheese, and it starts to sweat. Waxed paper lets it breathe without drying out. If you don’t have any, use baking paper and put the parcel in a box with the lid loose.</p><h2>Where to put it</h2><p>The vegetable drawer is best. It’s the least dry part of the fridge, and the temperature doesn’t change each time you open the door.</p><h2>How long it lasts</h2><ul><li>Hard cheese: three or four weeks</li><li>Soft cheese: about a week</li><li>Fresh cheese: a few days</li></ul><h2>If it goes mouldy</h2><p>On a hard cheese, cut off the mould and a good 2cm around it, and eat the rest. Throw away soft or fresh cheese, as mould spreads through it where you can’t see.</p><p>Use a fresh piece of paper each time you cut some. Ask us for a few sheets when you’re next in.</p>'],
        ['2026-11-04', 'which-rinds-can-you-eat', 'Which rinds can you eat?', 'White and downy, yes. Wax and cloth, no. Parmesan is a special case.', 'brie', '<p>White, downy rinds are there to be eaten. Wax and cloth aren’t.</p><p>It’s the question we’re asked most, and there’s no need to be shy about it. A rind is only the outside of the cheese, and most of them are safe. Whether you’ll enjoy it is another matter.</p><h2>Eat these</h2><p>The soft white coat on <a href="/cheeses/brie">Brie</a> has a mild, mushroomy taste. The ash on <a href="/cheeses/goats-cheese">goat’s cheese</a> is fine too, and tastes of almost nothing.</p><h2>Cut these off</h2><p>Peel the red wax from <a href="/cheeses/edam">Edam</a> and the yellow wax from <a href="/cheeses/gouda">Gouda</a>. Take the cloth off <a href="/cheeses/cheddar">Cheddar</a> as well.</p><h2>Save this one</h2><p><a href="/cheeses/parmesan">Parmesan</a> rind is too hard to chew, but drop a piece into a pan of soup and it adds plenty of flavour. Take it out before you serve.</p>'],
        ['2026-10-21', 'why-emmental-has-holes', 'Why Emmental has holes', 'Bubbles of gas, a warm cellar, and a little bit of hay.', 'emmental', '<p>The holes are bubbles, and cheesemakers call them eyes.</p><p>Bacteria in the cheese give off gas while it ripens in a warm cellar. The gas can’t escape through the rind, so it collects in bubbles, and each one leaves a hole.</p><h2>What starts a bubble</h2><p>For a long time nobody knew why the holes appeared where they did. In 2015, Swiss researchers found that tiny specks of hay in the milk give the gas a place to gather. Very clean milk has fewer specks, and makes cheese with fewer holes.</p><h2>Are bigger holes better?</h2><p>Not really. They tell you the cheese ripened warm and slowly, which gives <a href="/cheeses/emmental">Emmental</a> its sweet, nutty taste. The best way to judge it is still to try a piece.</p>'],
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

        $columns = $this->feature($cwa, 'goats-cheese', '<h2>Let us choose</h2><p>Tell us how many people are coming and what they like. We’ll cut a board for you to collect, with crackers and grapes.</p>', 'Order a cheeseboard', 'order-page');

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
                $this->picture($cwa, $p, 'gouda');
                $p->group('cheeses', allow: [Collection::class, Card::class], allowUi: [Collection::class => ['ui' => ['CwaComponentCollectionUiProducts']]])
                    ->add($this->collection($cwa, ProductData::class, 60, 'Products'));
                $p->group('primary')
                    ->add($this->feature($cwa, 'brie', '<h2>Can’t decide?</h2><p>Come in and taste a few, or tell us what you like and we’ll put a board together for you.</p>', 'Order a cheeseboard', 'order-page'));
            }
        );
    }

    private function products(CwaFixtureBuilder $cwa): void
    {
        $cwa->page('product-template', 'ProductPageTemplate', layout: 'main', isTemplate: true,
            configure: function (PageBuilder $p) use ($cwa) {
                $p->group('photo', allow: [Image::class], max: 1)->pageDataPosition(ProductData::class, 'photo');
                $p->group('signs', allow: [Sign::class], max: 1)->pageDataPosition(ProductData::class, 'sign');
                $p->group('about', allow: [HtmlContent::class], max: 1)->pageDataPosition(ProductData::class, 'about');
                $p->group('primary')->add($this->content->section('More from the counter', [$this->collection($cwa, ProductData::class, 60, 'MoreProducts')], 'All cheeses', 'cheeses-page'));
            }
        );

        foreach (self::CHEESES as $slug => [$name, $price, $line, $tip, $alt, $origin, $milk, $goodWith]) {
            $product = new ProductData();
            $product->setTitle($name);
            $product->setMetaDescription("$line $tip");
            $product->description = "$line $tip";
            $product->origin = $origin;
            $product->milk = $milk;
            $product->goodWith = $goodWith;
            $product->about = $this->content->text(self::ABOUT[$slug]);
            $product->photo = $this->content->image("$slug.webp", $alt);
            $product->sign = $this->sign($cwa, $price, 'style:ticket');
            $cwa->pageData($product, template: 'product-template', route: "/cheeses/$slug", routeName: "cheese-$slug");
        }
    }

    private function order(CwaFixtureBuilder $cwa): void
    {
        $note = $this->content->text('<p>This is an example shop. The form checks your answers but doesn’t send them.</p>');
        $cwa->component($note)->uiComponent('Callout');

        $columns = new Columns();
        $builder = $cwa->component($columns);
        $builder->group('left')->add($this->content->form(OrderFormType::class, 'OrderForm'));
        $builder->group('right')
            ->add($this->content->text('<h2>How it works</h2><ol><li><strong>Choose a size.</strong> Allow 100g of cheese for each person.</li><li><strong>Tell us what you like.</strong> We’ll choose the rest from what’s best that day.</li><li><strong>Collect it.</strong> It’ll be boxed and ready from 10am. Pay when you pick it up.</li></ol>'))
            ->add($note);

        $cwa->page('order', 'PrimaryPageTemplate', layout: 'main', route: '/order', routeName: 'order-page',
            configure: function (PageBuilder $p) use ($cwa, $columns) {
                $p->title('Order a cheeseboard')->metaDescription('Cheeseboards for two, four or eight, ready to collect.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Order a cheeseboard', 'Order by noon and collect it the next day we’re open.'));
                $this->picture($cwa, $p, 'red-leicester');
                $p->group('primary')
                    ->add($this->content->section(null, [
                        $this->price($cwa, 'For two', '£14', 'Three cheeses'),
                        $this->price($cwa, 'For four', '£26', 'Four cheeses', 'style:highlight'),
                        $this->price($cwa, 'For eight', '£48', 'Six cheeses'),
                    ], grid: true))
                    ->add($columns)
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
            configure: function (PageBuilder $p) use ($cwa) {
                $p->title('Blog')->metaDescription('Short reads about cheese.');
                $p->group('heading', allow: [Title::class], max: 1)->add($this->content->title('Blog', 'Things customers ask us.'));
                $p->group('image', allow: [Image::class], max: 1, allowUi: [Image::class => ['ui' => ['CwaComponentImageUiBanner']]]);
                $p->group('primary')->add($this->collection($cwa, BlogArticleData::class, 12));
            }
        );
        $cwa->page('article-template', 'ArticlePageTemplate', layout: 'main', isTemplate: true,
            configure: function (PageBuilder $p) use ($cwa) {
                $p->group('image')->pageDataPosition(BlogArticleData::class, 'image');
                $p->group('primary')->pageDataPosition(BlogArticleData::class, 'htmlContent');
                $p->group('related')->add($this->content->section('Read next', [$this->latestArticles($cwa)], 'All articles', 'blog-page'));
            }
        );

        foreach (self::ARTICLES as [$date, $slug, $title, $summary, $cheese, $html]) {
            $article = new BlogArticleData();
            $article->setTitle($title);
            $article->setMetaDescription($summary);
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

    /** A list of a kind of page: each article, or each cheese. */
    private function collection(CwaFixtureBuilder $cwa, string $pageData, int $perPage, ?string $uiComponent = null): Collection
    {
        $collection = new Collection();
        $collection->setPerPage($perPage);
        $collection->setResourceIri($this->iriConverter->getIriFromResource($pageData, operation: (new GetCollection())->withClass($pageData)));
        $uiComponent && $cwa->component($collection)->uiComponent($uiComponent);

        return $collection;
    }

    private function latestArticles(CwaFixtureBuilder $cwa): Collection
    {
        // One more than it shows, as an article leaves itself out.
        return $this->collection($cwa, BlogArticleData::class, 4, 'Latest');
    }

    /** The picture beside a page's title. */
    private function picture(CwaFixtureBuilder $cwa, PageBuilder $page, string $cheese): void
    {
        $picture = $this->content->image("$cheese.webp", self::CHEESES[$cheese][4]);
        $cwa->component($picture)->uiComponent('Banner');
        $page->group('image', allow: [Image::class], max: 1, allowUi: [Image::class => ['ui' => ['CwaComponentImageUiBanner']]])->add($picture);
    }

    /** A green panel: a cheese's picture beside some text and a button. */
    private function feature(CwaFixtureBuilder $cwa, string $cheese, string $html, string $button, string $routeName): Columns
    {
        $columns = new Columns();
        $builder = $cwa->component($columns)->uiClassNames('style:feature');
        $builder->group('left')->add($this->content->image("$cheese.webp", self::CHEESES[$cheese][4]));
        $builder->group('right')
            ->add($this->content->text($html))
            ->add($this->content->button($button, $routeName));

        return $columns;
    }
}
