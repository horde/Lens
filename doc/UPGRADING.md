# Upgrading to PSR-4

The lib/ version is conservatively maintained and will be deprecated.
The src/ version is the modern equivalent.

## Legacy → Modern

**Legacy API (lib/):**
```php
$lens = new Horde_Lens();
$iterator = new Horde_Lens_Iterator($innerIterator, $lens);
```

**Modern API (src/):**
```php
use Horde\Lens\{Lens, LensIterator};

$lens = new Lens();
$iterator = new LensIterator($innerIterator, $lens);
```

## Breaking Changes

### `__set()` Return Value
- **Legacy:** Returns `$this` (chainable)
- **Modern:** Returns `void` (PHP standard)
- **Impact:** Assignment chains like `$lens->a = 1->b = 2` no longer work
- **Fix:** Use `decorate()` for chaining: `$lens->decorate($obj)->property`

### Requirements
- **Legacy:** PHP ^7
- **Modern:** PHP ^8.2, strict types

