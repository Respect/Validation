<!--
SPDX-License-Identifier: MIT
SPDX-FileCopyrightText: (c) Respect Project Contributors
SPDX-FileContributor: dhyabi2 <dhyabi2@users.noreply.github.com>
-->

# NanoAddress

- `NanoAddress()`

Validates whether the input is a Nano (XNO) account address, including its checksum.

```php
v::nanoAddress()->assert('nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3');
// Validation passes successfully

v::nanoAddress()->assert('xrb_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3');
// Validation passes successfully

v::nanoAddress()->assert('nano_1234');
// → "nano_1234" must be a Nano address
```

An address is the prefix `nano_` (or the legacy `xrb_`) followed by 60 characters of Nano's base32 alphabet
`13456789abcdefghijkmnopqrstuwxyz`: 52 encode the 256-bit public key and the last 8 encode a checksum, the
5-byte BLAKE2b hash of that key. An address with a mistyped character fails the checksum. Only lowercase
input is accepted, as wallets print it.

## Templates

### `NanoAddress::TEMPLATE_STANDARD`

|       Mode | Template                               |
| ---------: | :------------------------------------- |
|  `default` | {{subject}} must be a Nano address     |
| `inverted` | {{subject}} must not be a Nano address |

## Template placeholders

| Placeholder | Description                                                      |
| ----------- | ---------------------------------------------------------------- |
| `subject`   | The validated input or the custom validator name (if specified). |

## Categorization

- Identifications

## Changelog

| Version | Description |
| ------: | :---------- |
|   3.2.0 | Created     |

## See Also

- [Iban](Iban.md)
- [Luhn](Luhn.md)
- [MacAddress](MacAddress.md)
