<?php

declare(strict_types=1);

namespace ComponentLibrary\Component\AppHeader;

/**
 * Typed input contract for the AppHeader component: [back button + before] title [after].
 *
 * Named slots for actions, rendered with @button (style basic):
 * - "before": actions before the title, after the back button (e.g. show favorites).
 * - "after": actions after the title (e.g. share, save as favorite, filter).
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
