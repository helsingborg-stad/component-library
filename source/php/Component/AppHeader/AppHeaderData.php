<?php

declare(strict_types=1);

namespace ComponentLibrary\Component\AppHeader;

/**
 * Typed input contract for the AppHeader component.
 *
 * Named slots: "start" (after the back button) and "end" (actions such as share or favorite).
 * Buttons in the slots should use the class "c-appheader__button".
 */
final class AppHeaderData
{
    public function __construct(
        public string $title = '',
        public string $backHref = '',
        public string $backLabel = 'Back',
        public string $color = 'secondary',
        public string $componentElement = 'header',
    ) {}
}
