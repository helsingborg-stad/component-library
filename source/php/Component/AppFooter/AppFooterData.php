<?php

declare(strict_types=1);

namespace ComponentLibrary\Component\AppFooter;

/**
 * Typed input contract for the AppFooter component.
 *
 * Items: ['label' => string, 'href' => string, 'icon' => string|array, 'active' => bool].
 * The icon is a material icon name, or ['icon' => name] as menu items from Municipio have it.
 */
final class AppFooterData
{
    public function __construct(
        public array $items = [],
        public bool $iconOnly = false,
        public string $color = 'secondary',
        public string $ariaLabel = 'App navigation',
        public string $componentElement = 'nav',
    ) {}
}
