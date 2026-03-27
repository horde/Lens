<?php

declare(strict_types=1);

/**
 * Copyright 2013-2026 The Horde Project (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 *
 * @category  Horde
 * @copyright 2013-2026 The Horde Project
 * @license   http://www.horde.org/licenses/lgpl21 LGPL-2.1
 * @package   Lens
 */

namespace Horde\Lens;

use Iterator;
use OuterIterator;

/**
 * Decorator iterator using Flyweight pattern.
 *
 * Wraps an iterator and applies a single reusable Lens to each element,
 * avoiding the memory overhead of creating decorators for every item.
 *
 * The lens is re-targeted on each iteration, appearing to be the current
 * element while remaining a single shared instance.
 *
 * @category  Horde
 * @copyright 2013-2026 The Horde Project
 * @license   http://www.horde.org/licenses/lgpl21 LGPL-2.1
 * @package   Lens
 */
class LensIterator implements OuterIterator
{
    /**
     * The Lens used to decorate each element.
     */
    private LensInterface $lens;

    /**
     * Construct a lens iterator.
     *
     * @param Iterator $iterator The iterator to wrap
     * @param LensInterface|null $lens Optional lens to apply
     */
    public function __construct(
        private Iterator $iterator,
        LensInterface|null $lens = null,
    ) {
        if ($lens !== null) {
            $this->setLens($lens);
        }
    }

    /**
     * Set or change the lens applied to iterator elements.
     *
     * Decorates the current element and returns the lens viewing it.
     *
     * @param LensInterface $lens The lens to apply
     * @return LensInterface The decorated current element
     */
    public function setLens(LensInterface $lens): LensInterface
    {
        $this->lens = $lens;
        return $this->current();
    }

    /**
     * Rewind the inner iterator.
     */
    public function rewind(): void
    {
        $this->iterator->rewind();
    }

    /**
     * Move to next element.
     */
    public function next(): void
    {
        $this->iterator->next();
    }

    /**
     * Check if current position is valid.
     *
     * @return bool Whether more elements are available
     */
    public function valid(): bool
    {
        return $this->iterator->valid();
    }

    /**
     * Get the current key.
     *
     * @return mixed The current key
     */
    public function key(): mixed
    {
        return $this->iterator->key();
    }

    /**
     * Get the decorated current element.
     *
     * This is the Flyweight pattern in action: the same lens
     * instance is reused, just pointed at different targets.
     *
     * @return mixed The lens decorated with current element
     */
    public function current(): mixed
    {
        return $this->lens->decorate($this->iterator->current());
    }

    /**
     * Get the wrapped inner iterator.
     *
     * @return Iterator The inner iterator
     */
    public function getInnerIterator(): Iterator
    {
        return $this->iterator;
    }

    /**
     * Forward unknown method calls to inner iterator.
     *
     * @param string $name Method name
     * @param array $arguments Method arguments
     * @return mixed Return value from inner iterator
     */
    public function __call(string $name, array $arguments): mixed
    {
        return $this->iterator->$name(...$arguments);
    }
}
