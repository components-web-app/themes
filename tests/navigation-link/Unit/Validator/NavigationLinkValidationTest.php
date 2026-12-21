<?php

declare(strict_types=1);

namespace App\Tests\Unit\Validator;

use App\Entity\NavigationLink;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class NavigationLinkValidationTest extends KernelTestCase
{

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
        foreach ([new NavigationLink()] as $component) {
            $component->rawPath = $url;

            self::assertSame($valid, $this->isValid($component, 'rawPath'), $component::class);
        }
    }

    private function isValid(object $component, string $property): bool
    {
        return 0 === \count(self::getContainer()->get(ValidatorInterface::class)->validateProperty($component, $property));
    }

}
