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
class Quote extends AbstractComponent
{
    use PublishableTrait;

    #[Assert\NotBlank(message: 'Add a quote.', groups: ['Quote:published'])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $text = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $name = null;
}
