<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Cwa\ApiBundle\Entity\Core\AbstractComponent;

// Each column is a component group: `left` and `right`.
#[ApiResource(mercure: true)]
#[ORM\Entity]
class Columns extends AbstractComponent
{
}
