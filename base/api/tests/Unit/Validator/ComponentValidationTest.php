<?php

declare(strict_types=1);

namespace App\Tests\Unit\Validator;

use App\Entity\Card;
use App\Entity\Image;
use App\Entity\NavigationLink;
use App\Entity\Section;
use App\Entity\Video;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ComponentValidationTest extends KernelTestCase
{
    private string $file;

    protected function setUp(): void
    {
        $this->file = (string) tempnam(sys_get_temp_dir(), 'upload');
    }

    protected function tearDown(): void
    {
        unlink($this->file);
        parent::tearDown();
    }

    /** @return iterable<string, array{string, bool}> */
    public static function videoUrls(): iterable
    {
        yield 'YouTube' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', true];
        yield 'YouTube, v is not first' => ['https://m.youtube.com/watch?list=abc&v=dQw4w9WgXcQ&t=10', true];
        yield 'YouTube short link' => ['https://youtu.be/dQw4w9WgXcQ?si=abc', true];
        yield 'YouTube embed' => ['https://www.youtube.com/embed/dQw4w9WgXcQ', true];
        yield 'YouTube Short' => ['https://youtube.com/shorts/dQw4w9WgXcQ', true];
        yield 'YouTube live' => ['https://www.youtube.com/live/dQw4w9WgXcQ?si=abc', true];
        yield 'Vimeo' => ['https://vimeo.com/887704870', true];
        yield 'unlisted Vimeo' => ['https://vimeo.com/887704870/0123abcdef', true];
        yield 'Vimeo player' => ['https://player.vimeo.com/video/887704870?h=0123abcdef', true];
        yield 'http' => ['http://vimeo.com/887704870', false];
        yield 'script' => ['javascript:alert(1)', false];
        yield 'script after a new line' => ["https://vimeo.com/887704870\njavascript:alert(1)", false];
        yield 'another site' => ['https://example.com/watch?v=dQw4w9WgXcQ', false];
        yield 'lookalike host' => ['https://vimeo.com.example.com/887704870', false];
        yield 'video host as a username' => ['https://vimeo.com@example.com/887704870', false];
        yield 'video link in a parameter' => ['https://example.com/?u=https://vimeo.com/887704870', false];
        yield 'a channel' => ['https://www.youtube.com/@silverback', false];
    }

    #[DataProvider('videoUrls')]
    public function test_a_video_only_accepts_youtube_and_vimeo_links(string $url, bool $valid): void
    {
        $video = new Video();
        $video->url = $url;

        self::assertSame($valid, $this->isValid($video, 'url'));
    }

    /** @return iterable<string, array{string, bool}> */
    public static function links(): iterable
    {
        yield 'path' => ['/contact?a=b#c', true];
        yield 'home' => ['/', true];
        yield 'anchor' => ['#prices', true];
        yield 'https' => ['https://example.com/a', true];
        yield 'http' => ['http://example.com', true];
        yield 'email' => ['mailto:sam@example.com', true];
        yield 'phone' => ['tel:+441234567890', true];
        yield 'script' => ['javascript:alert(1)', false];
        yield 'script in capitals' => ['JavaScript:alert(1)', false];
        yield 'script after a space' => [' javascript:alert(1)', false];
        yield 'script after a new line' => ["/contact\njavascript:alert(1)", false];
        yield 'data' => ['data:text/html,<script>alert(1)</script>', false];
        yield 'another host without a scheme' => ['//example.com', false];
        yield 'no slash' => ['contact', false];
    }

    #[DataProvider('links')]
    public function test_a_link_is_a_path_or_a_safe_url(string $url, bool $valid): void
    {
        foreach ([new NavigationLink(), new Section(), new Card()] as $component) {
            $component->rawPath = $url;

            self::assertSame($valid, $this->isValid($component, 'rawPath'), $component::class);
        }
    }

    /** @return iterable<string, array{string, int, bool}> */
    public static function uploads(): iterable
    {
        yield '30 megapixels' => [self::png(6000, 5000), 0, true];
        yield 'over 30 megapixels' => [self::png(6000, 5001), 0, false];
        yield 'over 20 MB' => [self::png(10, 10), 20_000_001, false];
        yield 'SVG' => ['<?xml version="1.0"?><svg xmlns="http://www.w3.org/2000/svg" width="1" height="1"/>', 0, true];
        yield 'not an image' => ['Just some text.', 0, false];
        yield 'PHP' => ['<?php echo 1;', 0, false];
    }

    #[DataProvider('uploads')]
    public function test_an_uploaded_picture_is_checked(string $contents, int $size, bool $valid): void
    {
        file_put_contents($this->file, $contents);
        if ($size) {
            $handle = fopen($this->file, 'r+');
            ftruncate($handle, $size);
            fclose($handle);
        }

        foreach ([new Image(), new Card(), new Video()] as $component) {
            $component->file = new File($this->file);

            self::assertSame($valid, $this->isValid($component, 'file'), $component::class);
        }
    }

    private function isValid(object $component, string $property): bool
    {
        return 0 === \count(self::getContainer()->get(ValidatorInterface::class)->validateProperty($component, $property));
    }

    // Only the header, which is all the size check reads.
    private static function png(int $width, int $height): string
    {
        $header = 'IHDR'.pack('NNC5', $width, $height, 8, 2, 0, 0, 0);

        return "\x89PNG\r\n\x1a\n".pack('N', 13).$header.pack('N', crc32($header));
    }
}
