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
 * Interface for Flyweight decorator pattern.
 *
 * Defines the contract for lens objects that can decorate
 * different target objects efficiently by reusing a single
 * decorator instance.
 *
 * @category  Horde
 * @copyright 2013-2026 The Horde Project
 * @license   http://www.horde.org/licenses/lgpl21 LGPL-2.1
 * @package   Lens
 */
interface LensInterface
{
    /**
     * Set the current object to view through the Lens.
     *
     * @param object $target The object to decorate
     * @return static The lens instance for fluent interface
     */
    public function decorate(object $target): static;
}
