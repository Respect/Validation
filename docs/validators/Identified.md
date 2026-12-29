<!--
SPDX-License-Identifier: MIT
SPDX-FileCopyrightText: (c) Respect Project Contributors
SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
-->

# Identified

- `Identified(Id|string $id, Validator $validator)`

Validates the input with the given validator, and exposes the result under a custom id.

The id is not as visible as a name or a template: it does not change what the messages say, it changes what `findById()` finds, what the custom templates target and what the keys of `getMessages()` are.

```php
v::identified('username', v::email())->assert('foo@example.com');
// Validation passes successfully

v::identified('username', v::email())->assert('not an email');
// → "not an email" must be an email address
```

Here's an example of a similar code, but without using the `Identified` validator:

```php
v::email()->assert('not an email');
// → "not an email" must be an email address
```

The result is the same, but it is found, targeted and keyed as `username` instead of `email`:

```php
$result = v::identified('username', v::email())->validate('not an email');

$result->findById('username'); // finds the result
$result->findById('email'); // returns null

$result->getMessages(); // has "username" as key, instead of "email"
```

Custom templates can target the custom id:

```php
v::identified('username', v::email())->assert(
    'not an email',
    ['username' => '{{subject}} is not a valid email address, sorry'],
);
// → "not an email" is not a valid email address, sorry
```

Keys and properties define paths, which take precedence over ids: whether [Key](Key.md) and [Property](Property.md) wrap `Identified` or the other way around, the keys of `getMessages()` keep coming from the paths, and the custom id remains available to `findById()` and template targeting.

Validators that re-id their results keep doing so around the custom id, the same as they do with every other id: `v::not(v::identified('username', ...))` is found by `findById('notUsername')`, and `v::nullOr(v::identified('username', ...))` by `findById('nullOrUsername')`.

## Templates

This validator does not have any templates, as it will use the template of the given validator.

## Template placeholders

| Placeholder | Description                                                      |
| ----------- | ---------------------------------------------------------------- |
| `subject`   | The validated input or the custom validator name (if specified). |

## Categorization

- Core
- Display
- Miscellaneous

## Changelog

| Version | Description |
| ------: | :---------- |
|   3.2.0 | Created     |

## See Also

- [Attributes](Attributes.md)
- [Named](Named.md)
- [Not](Not.md)
- [Templated](Templated.md)
