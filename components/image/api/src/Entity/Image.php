<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Cwa\ApiBundle\Annotation as Cwa;
use Cwa\ApiBundle\Entity\Core\AbstractComponent;
use Cwa\ApiBundle\Entity\Utility\PublishableTrait;
use Cwa\ApiBundle\Entity\Utility\UploadableTrait;
use Cwa\ApiBundle\Validator\Constraints\UploadedImage;
use Symfony\Component\HttpFoundation\File\File;

/**
 * @author Daniel West <daniel@silverback.is>
 */
#[Cwa\Publishable]
#[Cwa\Uploadable]
#[ApiResource(mercure: true)]
#[Orm\Entity]
class Image extends AbstractComponent
{
    use PublishableTrait;
    use UploadableTrait;

    // `general` is the display size the front end renders, `thumbnail` is for listings and admin (#143).
    #[Cwa\UploadableField(adapter: 'gcloud', urlGenerator: 'public', imagineFilters: ['thumbnail', 'general', 'large'], requiredOnPublish: true)]
    #[UploadedImage(maxSize: '20M')]
    public ?File $file = null;

    #[Orm\Column(type: 'text', nullable: true)]
    public ?string $alt = null;
}
