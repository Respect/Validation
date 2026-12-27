<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use ArrayAccess;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;

#[Group('validator')]
#[CoversClass(KeyOptional::class)]
final class KeyOptionalTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForNonArrayValues')]
    public function should_always_validate_non_array_values(mixed $input): void
    {
        $validator = new KeyOptional(0, Stub::daze());

        self::assertValidInput($validator, $input);
    }

    /** @param array<mixed>|ArrayAccess<int|string, mixed> $input  */
    #[Test]
    #[DataProvider('providerForArrayWithMissingKeys')]
    public function should_always_validate_missing_keys(int|string $key, array|ArrayAccess $input): void
    {
        $validator = new KeyOptional($key, Stub::daze());

        self::assertValidInput($validator, $input);
    }

    /** @param array<mixed>|ArrayAccess<int|string, mixed> $input  */
    #[Test]
    #[DataProvider('providerForArrayWithExistingKeys')]
    public function should_validate_existing_keys_with_wrapped_rule(int|string $key, array|ArrayAccess $input): void
    {
        $wrapped = Stub::pass(1);

        $validator = new KeyOptional($key, $wrapped);
        $validator->evaluate($input);

        self::assertEquals($wrapped->inputs, [$input[$key]]);
    }
}
