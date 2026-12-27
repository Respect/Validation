<!--
SPDX-License-Identifier: MIT
SPDX-FileCopyrightText: (c) Respect Project Contributors
SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
-->

# Mimetype

- `Mimetype(string $mimetype)`

Validates if the input is a file and if its MIME type matches the expected one.

```php
v::mimetype('image/png')->assert('/path/to/image.png');
// Validation passes successfully

v::mimetype('image/jpeg')->assert('/path/to/image.jpg');
// Validation passes successfully
```

This validator is case-sensitive and requires [fileinfo](http://php.net/fileinfo) PHP extension.

## Security

This validator checks one thing: that the file has the MIME type you expect. The catch is how it finds that MIME type. Like [fileinfo](http://php.net/fileinfo), it reads the first bytes of the file and matches them against known signatures, the "magic numbers". A file that starts with a GIF header and ends with PHP code passes as `image/gif`.

**The right MIME type does not make a file safe to store under a name like `photo.php`.** The rule does what it promises, and the promise is only about the MIME type: it says nothing about the rest of the content. If you accept files from users, see [Image](Image.md) for what a MIME check cannot do and what to do about it.

## Templates

### `Mimetype::TEMPLATE_STANDARD`

|       Mode | Template                                             |
| ---------: | :--------------------------------------------------- |
|  `default` | {{subject}} must have the {{mimetype}} MIME type     |
| `inverted` | {{subject}} must not have the {{mimetype}} MIME type |

## Template placeholders

| Placeholder | Description                                                      |
| ----------- | ---------------------------------------------------------------- |
| `mimetype`  |                                                                  |
| `subject`   | The validated input or the custom validator name (if specified). |

## Categorization

- File system

## Changelog

| Version | Description |
| ------: | :---------- |
|   1.0.0 | Created     |

## See Also

- [Directory](Directory.md)
- [Executable](Executable.md)
- [Exists](Exists.md)
- [Extension](Extension.md)
- [File](File.md)
- [Image](Image.md)
- [Readable](Readable.md)
- [Size](Size.md)
- [SymbolicLink](SymbolicLink.md)
- [Writable](Writable.md)
