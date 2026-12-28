<!--
SPDX-License-Identifier: MIT
SPDX-FileCopyrightText: (c) Respect Project Contributors
SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
-->

# NotBlank

- `NotBlank()`

Validates if the given input is not a blank value.

`NotBlank` is a name for the `Not(Blank())` composition: [Blank](Blank.md) keeps
the logic and the messages, while `NotBlank` exists so that the composition can
be used as a PHP attribute (see [Attributes](Attributes.md)). Because the
messages come from `Blank`, the templates are the ones from its page.

See [Comparing empty values](../comparing-empty-values.md) for what counts as
blank and how `Blank` compares to `Undef` and `Falsy`. Zero is blank, so when
`0` is valid business data on a required field, `NotBlank` is the wrong tool
and the type system is the right one.

## Usage

```php
v::notBlank()->assert('foo');
// Validation passes successfully

v::notBlank()->assert(42);
// Validation passes successfully

v::notBlank()->assert('');
// → "" must not be blank

v::notBlank()->assert(' ');
// → " " must not be blank

v::notBlank()->assert(0);
// → 0 must not be blank
```

## Attributes

PHP attributes cannot spell compositions, so `NotBlank` gives `Not(Blank())` a
name that can be used on properties:

```php
use Respect\Validation\Validators as Validator;

final class SignUp
{
    public function __construct(
        #[Validator\NotBlank]
        public string $username,
        #[Validator\NotBlank]
        public ?string $nickname = null,
    ) {
    }
}
```

On nullable properties, `Attributes` composes `NotBlank` with [NullOr](NullOr.md)
for free, so `#[NotBlank]` on `?string` reads as "optional, but not blank when
present":

```php
v::attributes()->assert(new SignUp('alganet'));
// Validation passes successfully

v::attributes()->assert(new SignUp(''));
// → `.username` must not be blank

v::attributes()->assert(new SignUp('alganet', ''));
// → `.nickname` must not be blank or must be null
```

## Categorization

- Miscellaneous

## Changelog

| Version | Description                                  |
| ------: | :------------------------------------------- |
|   3.2.0 | Reintroduced as a wrapper for `Not(Blank())` |
|   3.0.0 | Renamed to `Blank` and changed the behavior  |
|   1.0.0 | Created                                      |

## See Also

- [Attributes](Attributes.md)
- [Blank](Blank.md)
- [Falsy](Falsy.md)
- [NullOr](NullOr.md)
- [Undef](Undef.md)
