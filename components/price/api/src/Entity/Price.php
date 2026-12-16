<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Cwa\ApiBundle\Annotation as Cwa;
use Cwa\ApiBundle\Entity\Core\AbstractComponent;
use Cwa\ApiBundle\Entity\Utility\PublishableTrait;
use Symfony\Component\Validator\Constraints as Assert;

#[Cwa\Publishable]
#[ApiResource(mercure: true)]
#[ORM\Entity]
class Price extends AbstractComponent
{
    use PublishableTrait;

    #[Assert\NotBlank(message: 'Add a name.', groups: ['Price:published'])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $name = null;

    #[Assert\NotBlank(message: 'Add a price.', groups: ['Price:published'])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $price = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $note = null;
}
