<?php

declare(strict_types=1);

namespace App\DataFixtures\Theme;

use App\Entity\Card;
use App\Entity\HtmlContent;
use App\Entity\Image;
use App\Entity\NavigationLink;
use App\Entity\Section;
use App\Entity\Title;
use Silverback\ApiComponentsBundle\Entity\Component\Form;
use Silverback\ApiComponentsBundle\Entity\Core\AbstractComponent;
use Silverback\ApiComponentsBundle\Fixture\CwaFixtureBuilder;
use Symfony\Component\HttpFoundation\File\File;

// Makes the published components the scaffold parts share.
class Content
{
    public function __construct(private readonly CwaFixtureBuilder $cwa) {}

    public function title(string $title, ?string $intro = null): Title
    {
        $component = new Title();
        $component->title = $title;
        $component->intro = $intro;

        return $this->cwa->publish($component);
    }

    public function text(string $html): HtmlContent
    {
        $text = new HtmlContent();
        $text->html = $html;

        return $this->cwa->publish($text);
    }

    /** The first paragraph of some HTML as plain text, e.g. for an article's meta description. */
    public function summary(string $html): string
    {
        preg_match('~<p>(.*?)</p>~s', $html, $first);

        return trim(html_entity_decode(strip_tags($first[1] ?? $html), ENT_QUOTES | ENT_HTML5));
    }

    public function image(string $asset, string $alt): Image
    {
        $image = new Image();
        $image->file = $this->file($asset);
        $image->alt = $alt;

        return $this->cwa->publish($image);
    }

    public function button(string $label, ?string $routeName = null, ?string $url = null, string ...$styles): NavigationLink
    {
        $button = $this->link($label, $routeName, $url);
        $this->cwa->component($button)->uiComponent('Button')->uiClassNames(...$styles);

        return $button;
    }

    public function link(string $label, ?string $routeName = null, ?string $url = null): NavigationLink
    {
        $link = new NavigationLink();
        $link->label = $label;
        $link->rawPath = $url;
        $routeName && $this->cwa->component($link)->linkRoute('route', $routeName);

        return $this->cwa->publish($link);
    }

    public function card(string $title, string $text, ?string $routeName = null, ?string $asset = null, ?string $alt = null): Card
    {
        $card = new Card();
        $card->title = $title;
        $card->text = $text;
        $card->file = $asset ? $this->file($asset) : null;
        $card->alt = $alt;
        $routeName && $this->cwa->component($card)->linkRoute('route', $routeName);

        return $this->cwa->publish($card);
    }

    /** @param list<AbstractComponent> $items */
    public function section(?string $title, array $items, ?string $linkLabel = null, ?string $routeName = null, bool $grid = false): Section
    {
        $section = new Section();
        $section->title = $title;
        $section->linkLabel = $linkLabel;
        $builder = $this->cwa->component($section);
        $routeName && $builder->linkRoute('route', $routeName);
        $grid && $builder->uiClassNames('style:grid');
        $group = $builder->group('items');
        foreach ($items as $item) {
            $group->add($item);
        }

        return $this->cwa->publish($section);
    }

    public function form(string $type, string $uiComponent): Form
    {
        $form = new Form();
        $form->formType = $type;
        $this->cwa->component($form)->uiComponent($uiComponent);

        return $form;
    }

    // A file in assets/. The upload copies it, so it's still there for the next load.
    public function file(string $asset): File
    {
        return new File(__DIR__.'/assets/'.$asset);
    }
}
