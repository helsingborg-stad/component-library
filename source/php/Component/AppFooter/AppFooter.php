<?php

namespace ComponentLibrary\Component\AppFooter;

/**
 * The tab bar at the bottom of a site shown as an app.
 */
class AppFooter extends \ComponentLibrary\Component\BaseController
{
    private const COLORS = ['primary', 'secondary'];

    public function init()
    {
        $color = in_array($this->data['color'] ?? '', self::COLORS, true) ? $this->data['color'] : 'secondary';

        $this->data['classList'][] = $this->getBaseClass($color, true);

        if (!empty($this->data['iconOnly'])) {
            $this->data['classList'][] = $this->getBaseClass('icon-only', true);
        }

        $this->data['items'] = $this->normalizeItems($this->data['items'] ?? []);
        $this->data['attributeList']['aria-label'] = $this->data['ariaLabel'] ?? 'App navigation';
        $this->data['attributeList']['style'] = trim(($this->data['attributeList']['style'] ?? '') . ' --c-appfooter--items: ' . max(1, count($this->data['items'])) . ';');
    }

    /**
     * Items with a label and a link, the icon as a name and active as a boolean.
     */
    public function normalizeItems(array $items): array
    {
        $result = [];

        foreach ($items as $item) {
            if (!is_array($item) || empty($item['label']) || empty($item['href'])) {
                continue;
            }

            $icon = $item['icon'] ?? '';

            $result[] = [
                'label'  => (string) $item['label'],
                'href'   => (string) $item['href'],
                'icon'   => is_array($icon) ? (string) ($icon['icon'] ?? '') : (string) $icon,
                'active' => !empty($item['active']),
            ];
        }

        return $result;
    }
}
