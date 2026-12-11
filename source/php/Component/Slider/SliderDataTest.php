<?php

declare(strict_types=1);

namespace ComponentLibrary\Component\Slider;

use ComponentLibrary\ComponentConfiguration\ComponentDataReflector;
use PHPUnit\Framework\TestCase;

class SliderDataTest extends TestCase
{
    public function testMobileOnlyIsAnOptInBoolean(): void
    {
        $reflector = new ComponentDataReflector();
        $defaults = $reflector->getDefaultArguments(SliderData::class);
        $types = $reflector->getArgumentTypes(SliderData::class);

        static::assertFalse($defaults['mobileOnly']);
        static::assertSame('boolean', $types['mobileOnly']);
    }
}
