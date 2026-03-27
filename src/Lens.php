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

/**
 * Flyweight decorator for wrapping objects.
 *
 * Uses a single instance to decorate multiple objects, avoiding
 * the memory overhead of creating a decorator per element.
 *
 * The lens acts as a transparent proxy to the current target object,
 * delegating all property access and method calls via magic methods.
 *
 * @category  Horde
 * @copyright 2013-2026 The Horde Project
 * @license   http://www.horde.org/licenses/lgpl21 LGPL-2.1
 * @package   Lens
 */
class Lens implements LensInterface
{
    /**
     * The currently decorated target object.
     */
    private object|null $target = null;

    /**
     * Set the target object to decorate.
     *
     * @param object $target The object to wrap
     * @return static This lens instance for fluent interface
     */
    public function decorate(object $target): static
    {
        $this->target = $target;
        return $this;
    }

    /**
     * Delegate property reads to target.
     *
     * @param string $name Property name
     * @return mixed Property value from target
     */
    public function __get(string $name): mixed
    {
        return $this->target->$name;
    }

    /**
     * Delegate property writes to target.
     *
     * @param string $name Property name
     * @param mixed $value Property value
     */
    public function __set(string $name, mixed $value): void
    {
        $this->target->$name = $value;
    }

    /**
     * Delegate method calls to target.
     *
     * @param string $name Method name
     * @param array $arguments Method arguments
     * @return mixed Return value from target method
     */
    public function __call(string $name, array $arguments): mixed
    {
        return $this->target->$name(...$arguments);
    }
}
