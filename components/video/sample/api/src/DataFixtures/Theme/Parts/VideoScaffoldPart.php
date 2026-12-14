<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme\Parts;

use App\DataFixtures\Theme\Content;
use App\Entity\Video;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;

// The Video sample: one video on the Components page.
class VideoScaffoldPart implements ScaffoldPartInterface
{
    public function __construct(private readonly Content $content) {}

    public static function getPriority(): int
    {
        return 65;
    }

    public function build(CwaFixtureBuilder $cwa, ScaffoldState $state): void
    {
        $video = new Video();
        $video->title = 'A short video';
        $video->url = 'https://vimeo.com/1253575602';
        $video->file = $this->content->file('video.webp');

        $state->componentSections[] = $this->content->section('Video', [$cwa->publish($video)]);
    }
}
