<?php

namespace ComponentLibrary\Component\AppHeader;

/**
 * The bar at the top of a site shown as an app: [back + start slot] title [end slot].
 */
class AppHeader extends \ComponentLibrary\Component\BaseController
{
    private const COLORS = ['primary', 'secondary'];

    public function init()
    {
        $color = in_array($this->data['color'] ?? '', self::COLORS, true) ? $this->data['color'] : 'secondary';

        $this->data['classList'][]    = $this->getBaseClass($color, true);
        $this->data['startHasData']   = $this->slotHasData('start');
        $this->data['endHasData']     = $this->slotHasData('end');
        $this->data['hasBackButton']  = trim((string) ($this->data['backHref'] ?? '')) !== '';
    }
}
