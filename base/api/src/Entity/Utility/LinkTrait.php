<?php

declare(strict_types=1);

namespace App\Entity\Utility;

use Doctrine\ORM\Mapping as ORM;
use Silverback\ApiComponentsBundle\Entity\Core\Route;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

// A link to a page (route) or a URL (rawPath). A new component using it adds its read group to getUrl().
trait LinkTrait
{
    #[ORM\ManyToOne(targetEntity: Route::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    public ?Route $route = null;

    #[Assert\Regex('~^(/(?!/)\S*|#\S*|https?://\S+|(mailto|tel):\S+)$~iD', message: 'Enter a path such as /contact, or a full URL.')]
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $rawPath = null;

    #[Groups(['NavigationLink:cwa_resource:read', 'Section:cwa_resource:read', 'Card:cwa_resource:read'])]
    public function getUrl(): ?string
    {
        return $this->rawPath ?: $this->route?->getPath();
    }
}
