<?php

declare(strict_types=1);

namespace App\Tests\Unit\Validator;

use App\Entity\Image;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ImageValidationTest extends KernelTestCase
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

        foreach ([new Image()] as $component) {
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
