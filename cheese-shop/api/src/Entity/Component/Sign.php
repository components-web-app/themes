<?php

declare(strict_types=1);

namespace App\Entity\Component;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Silverback\ApiComponentsBundle\Annotation as Silverback;
use Silverback\ApiComponentsBundle\Entity\Core\AbstractComponent;
use Silverback\ApiComponentsBundle\Entity\Utility\PublishableTrait;
use Symfony\Component\Validator\Constraints as Assert;

#[Silverback\Publishable]
#[ApiResource(mercure: true)]
#[ORM\Entity]
class Sign extends AbstractComponent
{
    use PublishableTrait;

    #[Assert\NotBlank(message: 'Add some words.', groups: ['Sign:published'])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $text = null;
}
