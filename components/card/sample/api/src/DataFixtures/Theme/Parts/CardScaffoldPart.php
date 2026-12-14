<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Card;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

// The Card sample: three cards on the Components page.
class CardScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 66;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->componentSections[] = $this->content->section('Cards', [
            $this->card($cwa, 'Card one', 'A picture, a title and a line of text.', asset: 'glass-1.webp', alt: 'Three stacked glass blocks'),
            $this->card($cwa, 'Card two', 'Link it to any page.', 'home-page', 'glass-5.webp', 'A glass ring'),
            $this->card($cwa, 'Card three', 'Or leave the picture out.', asset: 'glass-3.webp', alt: 'A glass ball beside a glass cube'),
        ], grid: true);
    }

    private function card(CwaFixtureBuilder $cwa, string $title, string $text, ?string $routeName = null, ?string $asset = null, ?string $alt = null): Card
    {
        $card = new Card();
        $card->title = $title;
        $card->text = $text;
        $card->file = $asset ? $this->content->file($asset) : null;
        $card->alt = $alt;
        $routeName && $cwa->component($card)->linkRoute('route', $routeName);

        return $cwa->publish($card);
    }
}
