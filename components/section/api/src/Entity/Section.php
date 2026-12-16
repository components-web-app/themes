<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Cwa\ApiBundle\Annotation as Cwa;
use Cwa\ApiBundle\Entity\Core\AbstractComponent;
use Cwa\ApiBundle\Entity\Utility\LinkInterface;
use Cwa\ApiBundle\Entity\Utility\LinkTrait;
use Cwa\ApiBundle\Entity\Utility\PublishableTrait;

// A heading with things under it: the `items` component group.
#[Cwa\Publishable]
#[ApiResource(mercure: true)]
#[ORM\Entity]
class Section extends AbstractComponent implements LinkInterface
{
    use LinkTrait;
    use PublishableTrait;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $title = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $linkLabel = null;
}
