<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Price;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

// The Price sample: three prices on the Components page, the middle one highlighted.
class PriceScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 63;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $state->componentSections[] = $this->content->section('Prices', [
            $this->price($cwa, 'Small', '£10', 'For one person'),
            $this->price($cwa, 'Medium', '£25', 'For a team', 'style:highlight'),
            $this->price($cwa, 'Large', '£60', 'For everyone'),
        ], grid: true);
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
}
