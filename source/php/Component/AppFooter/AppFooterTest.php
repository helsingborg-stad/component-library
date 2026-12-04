<?php

namespace ComponentLibrary\Component\AppFooter;

use ComponentLibrary\Cache\CacheInterface;
use ComponentLibrary\ComponentConfiguration\ComponentConfig;
use PHPUnit\Framework\TestCase;

class AppFooterTest extends TestCase
{
    /**
     * @testdox config describes the appFooter component
     */
    public function testConfig()
    {
        $config = require __DIR__ . '/config.php';

        $this->assertInstanceOf(ComponentConfig::class, $config);
        $this->assertSame('appFooter', $config->slug);
        $this->assertSame(AppFooterData::class, $config->data);
    }

    /**
     * @testdox normalizes items, accepts icons as arrays and skips incomplete items
     */
    public function testItems()
    {
        $items = $this->create(['items' => [
            ['label' => 'Hem', 'href' => '/hem/', 'icon' => ['icon' => 'home'], 'active' => 1],
            ['label' => 'Evenemang', 'href' => '/kalender/', 'icon' => 'calendar_month'],
            ['label' => '', 'href' => '/tom/'],
            'not an item',
        ]])->getData()['items'];

        $this->assertSame([
            ['label' => 'Hem', 'href' => '/hem/', 'icon' => 'home', 'active' => true],
            ['label' => 'Evenemang', 'href' => '/kalender/', 'icon' => 'calendar_month', 'active' => false],
        ], $items);
    }

    /**
     * @testdox adds modifiers for colour and icon only
     */
    public function testModifiers()
    {
        $classList = $this->create(['color' => 'primary', 'iconOnly' => true])->getData()['classList'];

        $this->assertContains('c-appfooter--primary', $classList);
        $this->assertContains('c-appfooter--icon-only', $classList);
        $this->assertNotContains('c-appfooter--icon-only', $this->create()->getData()['classList']);
    }

    private function create(array $data = []): AppFooter
    {
        return new AppFooter(
            array_merge(['items' => [], 'iconOnly' => false, 'color' => 'secondary', 'ariaLabel' => 'App navigation', 'componentElement' => 'nav'], $data),
            $this->createMock(CacheInterface::class),
            new \ComponentLibrary\Helper\TagSanitizer(),
        );
    }
}
