<?php

declare(strict_types=1);

namespace App\Validator;

use Symfony\Component\Validator\Constraints as Assert;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class UploadedImage extends Assert\Compound
{
    protected function getConstraints(array $options): array
    {
        return [
            new Assert\File(maxSize: '20M'),
            // 30 MP is what the imagine budget (320M) can thumbnail with vips (#136, #141); bigger gets a 422, not a skipped filter.
            // SVG is exempt: it has no pixel dimensions, and Assert\Image would reject it outright.
            new Assert\When(
                expression: 'value !== null && value.getMimeType() !== "image/svg+xml"',
                constraints: [
                    new Assert\Image(
                        maxPixels: 30_000_000,
                        maxPixelsMessage: 'This image is too large ({{ pixels }} pixels). Please resize it to at most {{ max_pixels }} pixels (about 6700 x 4470) and upload it again.',
                    ),
                ],
            ),
        ];
    }
}
