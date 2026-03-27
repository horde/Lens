<?php

declare(strict_types=1);

/**
 * Copyright 2013-2026 The Horde Project (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 */

namespace Horde\Lens\Test;

use Horde_Lens;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;

#[CoversClass(Horde_Lens::class)]
class LensTest extends TestCase
{
    public function testDecorateReturnsLensInstance(): void
    {
        $lens = new Horde_Lens();
        $target = new stdClass();

        $result = $lens->decorate($target);

        $this->assertSame($lens, $result);
    }

    public function testGetDelegatesPropertyToTarget(): void
    {
        $lens = new Horde_Lens();
        $target = new stdClass();
        $target->foo = 'bar';

        $lens->decorate($target);

        $this->assertSame('bar', $lens->foo);
    }

    public function testSetDelegatesPropertyToTarget(): void
    {
        $lens = new Horde_Lens();
        $target = new stdClass();

        $lens->decorate($target);
        $lens->foo = 'baz';

        $this->assertSame('baz', $target->foo);
    }

    public function testSetReturnsLensInstance(): void
    {
        $lens = new Horde_Lens();
        $target = new stdClass();

        $lens->decorate($target);
        $result = $lens->__set('foo', 'value');

        $this->assertSame($lens, $result);
    }

    public function testCallDelegatesMethodToTarget(): void
    {
        $lens = new Horde_Lens();
        $target = new class {
            public function getValue(string $prefix): string
            {
                return $prefix . ':result';
            }
        };

        $lens->decorate($target);

        $this->assertSame('test:result', $lens->getValue('test'));
    }

    public function testMultipleDecorateCallsSwitchTarget(): void
    {
        $lens = new Horde_Lens();

        $target1 = new stdClass();
        $target1->name = 'first';
        $lens->decorate($target1);
        $this->assertSame('first', $lens->name);

        $target2 = new stdClass();
        $target2->name = 'second';
        $lens->decorate($target2);
        $this->assertSame('second', $lens->name);
    }
}
