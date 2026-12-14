<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Quote;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

// The Quote sample: one quote on the Components page.
class QuoteScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 64;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $quote = new Quote();
        $quote->text = 'A quote from someone who likes what you do.';
        $quote->name = 'Their name';

        $state->componentSections[] = $this->content->section(null, [$cwa->publish($quote)]);
    }
}
