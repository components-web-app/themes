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
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

/**
 * @author Daniel West <daniel@silverback.is>
 */
#[Cwa\Publishable]
#[ApiResource(mercure: true)]
#[Orm\Entity]
class NavigationLink extends AbstractComponent implements LinkInterface
{
    use LinkTrait;
    use PublishableTrait;

    #[Assert\NotBlank(groups: ["NavigationLink:published"])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $label = null;

    #[Assert\Callback(groups: ["NavigationLink:published"])]
    public function validate(ExecutionContextInterface $context, $payload): void
    {
        if (null === $this->route && null === $this->rawPath)
            $context->buildViolation('A route or a path is required to publish a Navigation Link')
                ->atPath('route')
                ->addViolation();
    }
}
