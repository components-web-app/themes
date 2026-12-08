<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\Utility\LinkTrait;
use Doctrine\ORM\Mapping as ORM;
use Silverback\ApiComponentsBundle\Annotation as Silverback;
use Silverback\ApiComponentsBundle\Entity\Core\AbstractComponent;
use Silverback\ApiComponentsBundle\Entity\Utility\PublishableTrait;

// A heading with things under it: the `items` component group.
#[Silverback\Publishable]
#[ApiResource(mercure: true)]
#[ORM\Entity]
class Section extends AbstractComponent
{
    use LinkTrait;
    use PublishableTrait;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $title = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $linkLabel = null;
}
