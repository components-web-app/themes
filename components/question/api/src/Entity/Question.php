<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Silverback\ApiComponentsBundle\Annotation as Silverback;
use Silverback\ApiComponentsBundle\Entity\Core\AbstractComponent;
use Silverback\ApiComponentsBundle\Entity\Utility\PublishableTrait;
use Symfony\Component\Validator\Constraints as Assert;

#[Silverback\Publishable]
#[ApiResource(mercure: true)]
#[ORM\Entity]
class Question extends AbstractComponent
{
    use PublishableTrait;

    #[Assert\NotBlank(message: 'Add a question.', groups: ['Question:published'])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $question = null;

    #[Assert\NotBlank(message: 'Add an answer.', groups: ['Question:published'])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $html = null;
}
