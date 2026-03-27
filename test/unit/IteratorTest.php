<?php

declare(strict_types=1);

/**
 * Copyright 2013-2026 The Horde Project (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 */

namespace Horde\Lens\Test;

use ArrayIterator;
use Horde_Lens;
use Horde_Lens_Interface;
use Horde_Lens_Iterator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;

#[CoversClass(Horde_Lens_Iterator::class)]
class IteratorTest extends TestCase
{
    public function testConstructWithIteratorOnly(): void
    {
        $inner = new ArrayIterator([1, 2, 3]);
        $iterator = new Horde_Lens_Iterator($inner);

        $this->assertInstanceOf(Horde_Lens_Iterator::class, $iterator);
    }

    public function testConstructWithIteratorAndLens(): void
    {
        $inner = new ArrayIterator([1, 2, 3]);
        $lens = new Horde_Lens();

        $iterator = new Horde_Lens_Iterator($inner, $lens);

        $this->assertInstanceOf(Horde_Lens_Iterator::class, $iterator);
    }

    public function testSetLensReturnsDecoratedCurrentElement(): void
    {
        $obj = new stdClass();
        $obj->value = 42;
        $inner = new ArrayIterator([$obj]);
        $lens = new Horde_Lens();

        $iterator = new Horde_Lens_Iterator($inner);
        $result = $iterator->setLens($lens);

        $this->assertInstanceOf(Horde_Lens::class, $result);
        $this->assertSame(42, $result->value);
    }

    public function testIterationDecoratesEachElement(): void
    {
        $obj1 = new stdClass();
        $obj1->id = 1;
        $obj2 = new stdClass();
        $obj2->id = 2;

        $inner = new ArrayIterator([$obj1, $obj2]);
        $lens = new Horde_Lens();
        $iterator = new Horde_Lens_Iterator($inner, $lens);

        $ids = [];
        foreach ($iterator as $decorated) {
            $this->assertInstanceOf(Horde_Lens::class, $decorated);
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
        $lens = new Horde_Lens();
        $iterator = new Horde_Lens_Iterator($inner, $lens);

        $this->assertSame('first', $iterator->current()->value);

        $iterator->next();
        $this->assertSame('second', $iterator->current()->value);

        $iterator->rewind();
        $this->assertSame('first', $iterator->current()->value);
    }

    public function testValidDelegatesToInnerIterator(): void
    {
        $inner = new ArrayIterator(['single']);
        $lens = new Horde_Lens();
        $iterator = new Horde_Lens_Iterator($inner, $lens);

        $this->assertTrue($iterator->valid());

        $iterator->next();
        $this->assertFalse($iterator->valid());
    }

    public function testKeyDelegatesToInnerIterator(): void
    {
        $inner = new ArrayIterator(['foo' => 'bar', 'baz' => 'qux']);
        $lens = new Horde_Lens();
        $iterator = new Horde_Lens_Iterator($inner, $lens);

        $this->assertSame('foo', $iterator->key());

        $iterator->next();
        $this->assertSame('baz', $iterator->key());
    }

    public function testGetInnerIteratorReturnsWrappedIterator(): void
    {
        $inner = new ArrayIterator([1, 2, 3]);
        $lens = new Horde_Lens();
        $iterator = new Horde_Lens_Iterator($inner, $lens);

        $this->assertSame($inner, $iterator->getInnerIterator());
    }

    public function testMagicCallDelegatesToInnerIterator(): void
    {
        $inner = new ArrayIterator([1, 2, 3]);
        $lens = new Horde_Lens();
        $iterator = new Horde_Lens_Iterator($inner, $lens);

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
        $lens = new Horde_Lens();
        $iterator = new Horde_Lens_Iterator($inner, $lens);

        $firstDecorated = $iterator->current();
        $this->assertSame('first', $firstDecorated->value);

        $iterator->next();
        $secondDecorated = $iterator->current();
        $this->assertSame('second', $secondDecorated->value);

        // Verify same lens instance is reused
        $this->assertSame($firstDecorated, $secondDecorated);
    }
}
