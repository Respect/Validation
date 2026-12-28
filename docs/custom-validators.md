<!--
SPDX-License-Identifier: MIT
SPDX-FileCopyrightText: (c) Respect Project Contributors
SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
-->

# Custom validators

You can also create and use your own validators.

To create a validator, you need to create a class that implements the `Validator` interface
and is within the Validators `namespace`. It is convenient to just extend one of the base
classes from the `Respect\Validation\Validators\Core` namespace.

When your validator has its own logic to say whether an input is valid, extend the `Simple`
class: when the validator is called the logic inside the `isValid()` method will be
executed. Here's how the class should look:

```php
namespace My\Validation\Validators;

use Respect\Validation\Message\Template;
use Respect\Validation\Validators\Core\Simple;

#[Template(
    '{{subject}} is something',
    '{{subject}} is not something',
)]
final class Something extends Simple
{
    public function isValid(mixed $input): bool
    {
        // Do something here with the $input and return a boolean value
    }
}
```

The `'{{subject}} is not something` message would be used when you call the validator
with the `not()`.

When your validator only runs another validator, extend the `Wrapper` class instead. It
holds the wrapped validator, evaluates the input with it and passes the result through, so
your class only has to say which validator it wraps:

```php
namespace My\Validation\Validators;

use Respect\Validation\Validators\AnyOf;
use Respect\Validation\Validators\Cnpj;
use Respect\Validation\Validators\Core\Wrapper;
use Respect\Validation\Validators\Cpf;

final class BrazilianDocument extends Wrapper
{
    public function __construct()
    {
        parent::__construct(new AnyOf(new Cpf(), new Cnpj()));
    }
}
```

Because `Wrapper` passes the result through, the messages come from the wrapped validators.

This is the shape of the in-house `NotBlank` validator: it wraps `Not(Blank())`
so the composition can be used as a PHP attribute (`#[NotBlank]`), while the
messages keep coming from `Blank` (see [NotBlank](validators/NotBlank.md)).

All classes in Validation are created by the `Factory` class. If you want
Validation to execute your validator (or validators) in the chain, you must overwrite the
default `Factory`.

```php
use Respect\Validation\ContainerRegistry;

ContainerRegistry::setContainer(
    ContainerRegistry::createContainer([
        'respect.validation.rule_factory.namespaces' => [
            'My\\Validation\\Validators',
            'Respect\\Validation\\Validators',
        ],
    ])
);
v::something(); // Try to load "My\Validation\Validators\Something" if any
```
