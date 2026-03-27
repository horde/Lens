<?php

declare(strict_types=1);

/**
 * Copyright 2013-2026 The Horde Project (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 */

namespace Horde\Lens\Test\Psr4;

use ArrayIterator;
use Horde\Lens\Lens;
use Horde\Lens\LensInterface;
use Horde\Lens\LensIterator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;

#[CoversClass(LensIterator::class)]
class LensIteratorTest extends TestCase
{
    public function testConstructWithIteratorOnly(): void
    {
        $inner = new ArrayIterator([1, 2, 3]);
        $iterator = new LensIterator($inner);

        $this->assertInstanceOf(LensIterator::class, $iterator);
    }

    public function testConstructWithIteratorAndLens(): void
    {
        $obj1 = new stdClass();
        $obj1->value = 1;
        $obj2 = new stdClass();
        $obj2->value = 2;
        $obj3 = new stdClass();
        $obj3->value = 3;

        $inner = new ArrayIterator([$obj1, $obj2, $obj3]);
        $lens = new Lens();

        $iterator = new LensIterator($inner, $lens);

        $this->assertInstanceOf(LensIterator::class, $iterator);
    }

    public function testSetLensReturnsDecoratedCurrentElement(): void
    {
        $obj = new stdClass();
        $obj->value = 42;
        $inner = new ArrayIterator([$obj]);
        $lens = new Lens();

        $iterator = new LensIterator($inner);
        $result = $iterator->setLens($lens);

        $this->assertInstanceOf(Lens::class, $result);
        $this->assertSame(42, $result->value);
    }

    public function testIterationDecoratesEachElement(): void
    {
        $obj1 = new stdClass();
        $obj1->id = 1;
        $obj2 = new stdClass();
        $obj2->id = 2;

        $inner = new ArrayIterator([$obj1, $obj2]);
        $lens = new Lens();
        $iterator = new LensIterator($inner, $lens);

        $ids = [];
        foreach ($iterator as $decorated) {
            $this->assertInstanceOf(Lens::class, $decorated);
            $ids[] = $decorated->id;
        }

        $this->assertSame([1, 2], $ids);
    }

    public function testRewindDelegatesToInnerIterator(): void
    {
        $obj1 = new stdClass();
        $obj1->value = 'first';
        $obj2 = new stdClass();
        $obj2->value = 'second';

        $inner = new ArrayIterator([$obj1, $obj2]);
        $lens = new Lens();
        $iterator = new LensIterator($inner, $lens);

        $this->assertSame('first', $iterator->current()->value);

        $iterator->next();
        $this->assertSame('second', $iterator->current()->value);

        $iterator->rewind();
        $this->assertSame('first', $iterator->current()->value);
    }

    public function testValidDelegatesToInnerIterator(): void
    {
        $obj = new stdClass();
        $obj->value = 'single';
        $inner = new ArrayIterator([$obj]);
        $lens = new Lens();
        $iterator = new LensIterator($inner, $lens);

        $this->assertTrue($iterator->valid());

        $iterator->next();
        $this->assertFalse($iterator->valid());
    }

    public function testKeyDelegatesToInnerIterator(): void
    {
        $obj1 = new stdClass();
        $obj1->value = 'bar';
        $obj2 = new stdClass();
        $obj2->value = 'qux';

        $inner = new ArrayIterator(['foo' => $obj1, 'baz' => $obj2]);
        $lens = new Lens();
        $iterator = new LensIterator($inner, $lens);

        $this->assertSame('foo', $iterator->key());

        $iterator->next();
        $this->assertSame('baz', $iterator->key());
    }

    public function testGetInnerIteratorReturnsWrappedIterator(): void
    {
        $obj1 = new stdClass();
        $obj1->value = 1;
        $obj2 = new stdClass();
        $obj2->value = 2;
        $obj3 = new stdClass();
        $obj3->value = 3;

        $inner = new ArrayIterator([$obj1, $obj2, $obj3]);
        $lens = new Lens();
        $iterator = new LensIterator($inner, $lens);

        $this->assertSame($inner, $iterator->getInnerIterator());
    }

    public function testMagicCallDelegatesToInnerIterator(): void
    {
        $obj1 = new stdClass();
        $obj1->value = 1;
        $obj2 = new stdClass();
        $obj2->value = 2;
        $obj3 = new stdClass();
        $obj3->value = 3;

        $inner = new ArrayIterator([$obj1, $obj2, $obj3]);
        $lens = new Lens();
        $iterator = new LensIterator($inner, $lens);

        $count = $iterator->count();

        $this->assertSame(3, $count);
    }

    public function testLensReusedAcrossIteration(): void
    {
        $obj1 = new stdClass();
        $obj1->value = 'first';
        $obj2 = new stdClass();
        $obj2->value = 'second';

        $inner = new ArrayIterator([$obj1, $obj2]);
        $lens = new Lens();
        $iterator = new LensIterator($inner, $lens);

        $firstDecorated = $iterator->current();
        $this->assertSame('first', $firstDecorated->value);

        $iterator->next();
        $secondDecorated = $iterator->current();
        $this->assertSame('second', $secondDecorated->value);

        // Verify same lens instance is reused (Flyweight pattern)
        $this->assertSame($firstDecorated, $secondDecorated);
    }
}
