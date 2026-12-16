<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use Cwa\ApiBundle\Fixture\CwaFixtureBuilder;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.theme_part')]
interface ScaffoldPartInterface
{
    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void;

    public static function getPriority(): int;
}
