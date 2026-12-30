<!--
SPDX-License-Identifier: MIT
SPDX-FileCopyrightText: (c) Respect Project Contributors
SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
-->

# Configuration

## Container configuration

The `ContainerRegistry::createContainer()` method returns a [Respect\Config](https://github.com/Respect/Config) container, which is [PSR-11](https://www.php-fig.org/psr/psr-11/) compatible. Definitions may be plain values, closures, or Respect\Config's `Autowire`, `Instantiator`, and `Ref` helpers.

If you prefer to use a different container, `ContainerRegistry::setContainer()` accepts any PSR-11 compatible container:

```php
use Respect\Validation\ContainerRegistry;

ContainerRegistry::setContainer($yourPsr11Container);
```

## PHPStan

Since 3.2, the generated mixins are generic (`Chain<TSure>`) and `assert()`/`check()` narrow the input with `@phpstan-assert`. [PHPStan](https://phpstan.org/) 2.3+ reads those annotations.

The assured types are bounds, not contracts. `vowel()` assures "scalar" and `'b'` still fails, so a call on input that already has the assured type is not dead code. PHPStan still reports it as "will always evaluate to true", because it treats the assured types as the whole contract.

The package ships `phpstan-ignores.neon` for those reports. If you use [phpstan/extension-installer](https://github.com/phpstan/extension-installer), it is included automatically and there is nothing to do. Without it, include the file yourself:

```neon
includes:
    - vendor/respect/validation/phpstan-ignores.neon
```

It only ignores the "always evaluate to true" reports. Inputs outside the assured bound always throw at runtime, and the "always evaluate to false" reports for them are bugs you want to see.

If you want the "always evaluate to true" reports back, opt the package out in your `composer.json`:

```json
{
    "extra": {
        "phpstan/extension-installer": {
            "ignore": ["respect/validation"]
        }
    }
}
```
