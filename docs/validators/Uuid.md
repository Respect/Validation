<!--
SPDX-License-Identifier: MIT
SPDX-FileCopyrightText: (c) Respect Project Contributors
SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
SPDX-FileContributor: Dick van der Heiden <d.vanderheiden@inthere.nl>
SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
SPDX-FileContributor: Michael Weimann <mail@michael-weimann.eu>
SPDX-FileContributor: steven.lewis <stevenlewis@gowebprint.com>
-->

# Uuid

- `Uuid()`
- `Uuid(int $version)`
- `Uuid(int $version, UuidFactory $uuidFactory)`

Validates whether the input is a valid UUID. It also supports validation of
specific versions 1 to 8.

Strings are accepted in the hyphenated and unhyphenated forms,
case-insensitively. UUIDs wrapped in braces or with a `urn:uuid:` prefix are
rejected, even though `ramsey/uuid` can parse them. Instances of
`Ramsey\Uuid\UuidInterface` are accepted as given.

```php
v::uuid()->assert('eb3115e5-bd16-4939-ab12-2b95745a30f3');
// Validation passes successfully

v::uuid()->assert('EB3115E5-BD16-4939-AB12-2B95745A30F3');
// Validation passes successfully

v::uuid()->assert('eb3115e5bd164939ab122b95745a30f3');
// Validation passes successfully

v::uuid()->assert('Hello World!');
// → "Hello World!" must be a UUID

v::uuid()->assert('{eb3115e5-bd16-4939-ab12-2b95745a30f3}');
// → "{eb3115e5-bd16-4939-ab12-2b95745a30f3}" must be a UUID

v::uuid()->assert('urn:uuid:eb3115e5-bd16-4939-ab12-2b95745a30f3');
// → "urn:uuid:eb3115e5-bd16-4939-ab12-2b95745a30f3" must be a UUID

v::uuid(1)->assert('eb3115e5-bd16-4939-ab12-2b95745a30f3');
// → "eb3115e5-bd16-4939-ab12-2b95745a30f3" must be a UUID v1

v::uuid(4)->assert('eb3115e5-bd16-4939-ab12-2b95745a30f3');
// Validation passes successfully

v::uuid(8)->assert('00112233-4455-8677-8899-aabbccddeeff');
// Validation passes successfully

v::uuid(4)->assert(\Ramsey\Uuid\Uuid::fromString('eb3115e5-bd16-4939-ab12-2b95745a30f3'));
// Validation passes successfully
```

## Templates

### `Uuid::TEMPLATE_STANDARD`

|       Mode | Template                       |
| ---------: | :----------------------------- |
|  `default` | {{subject}} must be a UUID     |
| `inverted` | {{subject}} must not be a UUID |

### `Uuid::TEMPLATE_VERSION`

|       Mode | Template                                             |
| ---------: | :--------------------------------------------------- |
|  `default` | {{subject}} must be a UUID v{{version&#124;raw}}     |
| `inverted` | {{subject}} must not be a UUID v{{version&#124;raw}} |

## Template placeholders

| Placeholder | Description                                                      |
| ----------- | ---------------------------------------------------------------- |
| `subject`   | The validated input or the custom validator name (if specified). |
| `version`   | The version of the expected UUID.                                |

## Categorization

- Strings

## Changelog

| Version | Description                                         |
| ------: | :-------------------------------------------------- |
|   3.1.3 | Rejects UUIDs in braces and with `urn:uuid:` prefix |
|   3.0.0 | Templates changed                                   |
|   3.0.0 | Requires `ramsey/uuid`                              |
|   2.0.0 | Created                                             |

## See Also

- [Base](Base.md)
- [Decimal](Decimal.md)
- [Digit](Digit.md)
