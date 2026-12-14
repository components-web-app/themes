<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Silverback\ApiComponentsBundle\Annotation as Silverback;
use Silverback\ApiComponentsBundle\Entity\Core\AbstractComponent;
use Silverback\ApiComponentsBundle\Entity\Utility\LinkInterface;
use Silverback\ApiComponentsBundle\Entity\Utility\LinkTrait;
use Silverback\ApiComponentsBundle\Entity\Utility\PublishableTrait;
use Silverback\ApiComponentsBundle\Entity\Utility\UploadableTrait;
use Silverback\ApiComponentsBundle\Validator\Constraints\UploadedImage;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;

#[Silverback\Publishable]
#[Silverback\Uploadable]
#[ApiResource(mercure: true)]
#[ORM\Entity]
class Card extends AbstractComponent implements LinkInterface
{
    use LinkTrait;
    use PublishableTrait;
    use UploadableTrait;

    #[Assert\NotBlank(message: 'Add a title.', groups: ['Card:published'])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $title = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $text = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $alt = null;

    #[Silverback\UploadableField(adapter: 'gcloud', urlGenerator: 'public', imagineFilters: ['thumbnail', 'general', 'large'])]
    #[UploadedImage(maxSize: '20M')]
    public ?File $file = null;
}
