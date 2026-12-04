<?php

declare(strict_types=1);

namespace ComponentLibrary\Component\Signature;

use ComponentLibrary\Integrations\Image\ImageInterface;

/**
 * Typed input contract for the Signature component.
 */
final class SignatureData
{
    public function __construct(
        public string $author = '',
        public string $authorRole = '',
        public string|ImageInterface|null $avatar = null,
        public string $avatar_size = 'md',
        public string $published = '',
        public string $updated = '',
        public string $link = '',
        public string $updatedLabel = 'Updated',
        public string $publishedLabel = 'Published',
        public bool $placeholderAvatar = true,
    ) {}
}
