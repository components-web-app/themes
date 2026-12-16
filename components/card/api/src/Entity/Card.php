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
use Cwa\ApiBundle\Entity\Utility\UploadableTrait;
use Cwa\ApiBundle\Validator\Constraints\UploadedImage;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;

#[Cwa\Publishable]
#[Cwa\Uploadable]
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

    #[Cwa\UploadableField(adapter: 'gcloud', urlGenerator: 'public', imagineFilters: ['thumbnail', 'general', 'large'])]
    #[UploadedImage(maxSize: '20M')]
    public ?File $file = null;
}
