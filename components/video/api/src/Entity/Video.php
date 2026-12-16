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
use Symfony\Component\Validator\Constraints as Assert;

// `file` is the picture shown until the video plays.
#[Cwa\Publishable]
#[Cwa\Uploadable]
#[ApiResource(mercure: true)]
#[ORM\Entity]
class Video extends AbstractComponent
{
    use PublishableTrait;
    use UploadableTrait;

    #[Assert\NotBlank(message: 'Add a title.', groups: ['Video:published'])]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $title = null;

    #[Assert\NotBlank(message: 'Add a video link.', groups: ['Video:published'])]
    #[Assert\Regex('~^https://((www\.|m\.)?youtube\.com/(watch\?(\S+&)?v=|embed/|shorts/|live/)[\w-]{11}|youtu\.be/[\w-]{11}|(www\.)?vimeo\.com/\d+|player\.vimeo\.com/video/\d+)([/?&#]\S*)?$~D', message: 'Enter a YouTube or Vimeo link that starts with https://.')]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $url = null;

    #[Cwa\UploadableField(adapter: 'gcloud', urlGenerator: 'public', imagineFilters: ['thumbnail', 'general', 'large'])]
    #[UploadedImage(maxSize: '20M')]
    public ?File $file = null;
}
