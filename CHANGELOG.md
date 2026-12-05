# Changelog

## 1.2.0

- **php-di 7 allowed**: `php-di/php-di` is now `^6.0|^7.0`. The SDK only uses `ContainerBuilder`, `build()`, `make()`,
  `set()` and `autowire()`, unchanged in 7. php-di 6 declares implicitly nullable parameters (`string $className = null`),
  which PHP 8.4 deprecates, and its `src/functions.php` is loaded on every request by Composer; php-di 7 does not.
- **tiagosampaio/data-object and tiagosampaio/event-observer internalized** as `Frenet\Framework\Data\DataObject`,
  `DataObjectInterface`, `DataObjectException` and `Frenet\Framework\Event\*` (same code, MIT, same author, credited in
  each file), and removed from `require`. The data object's `ArrayAccess` methods carry `#[\ReturnTypeWillChange]`, so
  they raise no deprecation on PHP 8.1+ and keep their behaviour on PHP 7.
  Code that type-hinted `TiagoSampaio\DataObject`, `TiagoSampaio\DataObjectInterface` or
  `TiagoSampaio\EventObserver\*` through this SDK should use the `Frenet\Framework\...` classes; the SDK's own
  `Frenet\Framework\Data\DataObject(Interface)` names are unchanged.
- **Fix**: `PostcodeNormalizer::normalize()` passed `null` as `preg_replace()`'s replacement, a `TypeError` on PHP 8 under
  `strict_types` (postcode lookups failed).
- **Dev**: PHPUnit 10.5/11 (attributes instead of `@test`), `fakerphp/faker` instead of the abandoned
  `fzaninotto/faker`, `codacy/coverage` removed; the suite fails on any deprecation, notice or warning, and
  `NoDeprecationTest` loads every class and runs a quote (through the event dispatcher) in a fresh PHP with deprecations
  turned into exceptions. GitHub Actions runs it on PHP 8.1 to 8.4.
