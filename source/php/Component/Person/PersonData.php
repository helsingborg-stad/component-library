<?php

declare(strict_types=1);

namespace ComponentLibrary\Component\Person;

use ComponentLibrary\Integrations\Image\ImageInterface;

/**
 * Typed input contract for the Person component.
 */
final class PersonData
{
    public function __construct(
        public string $givenName = '',
        public ?string $familyName = null,
        public ?string $jobTitle = null,
        public ?string $email = null,
        public array $telephone = [],
        public ?string $address = null,
        public ?string $visitingAddress = null,
        public ?string $description = null,
        public string|ImageInterface|null $image = null,
        public ?string $administrationUnit = null,
        public array $socialMedia = [],
        public array $customSections = [],
        public bool $useAvatarFallback = true,
        public string $view = 'extended',
    ) {}
}
