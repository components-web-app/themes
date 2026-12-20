<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\FreeTextQueryFilter;
use ApiPlatform\Doctrine\Orm\Filter\OrFilter;
use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\QueryParameter;
use App\Entity\Component\Sign;
use Doctrine\ORM\Mapping as ORM;
use Cwa\ApiBundle\Annotation as Cwa;
use Cwa\ApiBundle\Entity\Core\AbstractPageData;

/** A product's page. Its title is the product's name. */
#[Cwa\RoutePrefix('/cheeses')]
#[ORM\Entity]
#[ApiResource(
    mercure: true,
    order: ['title' => 'ASC'],
    parameters: [
        'search' => new QueryParameter(filter: new FreeTextQueryFilter(new OrFilter(new PartialSearchFilter())), properties: ['title']),
    ],
)]
class ProductData extends AbstractPageData
{
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $description = null;

    #[ORM\ManyToOne(targetEntity: Image::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    public ?Image $photo = null;

    #[ORM\ManyToOne(targetEntity: Sign::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    public ?Sign $sign = null;

    /** Where it comes from, e.g. Somerset, England. */
    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $origin = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $milk = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $goodWith = null;

    #[ORM\ManyToOne(targetEntity: HtmlContent::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    public ?HtmlContent $about = null;

    /** A list of cheeses links to it. */
    public function getRoutePath(): ?string
    {
        return $this->getRoute()?->getPath();
    }
}
