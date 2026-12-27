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
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[CoversClass(KeyExists::class)]
final class KeyExistsTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForNonArrayValues')]
    public function should_always_invalidate_non_array_values(mixed $input): void
    {
        $validator = new KeyExists(0);

        self::assertInvalidInput($validator, $input);
    }

    /** @param array<mixed>|ArrayAccess<int|string, mixed> $input  */
    #[Test]
    #[DataProvider('providerForArrayWithMissingKeys')]
    public function should_invalidate_missing_keys(int|string $key, array|ArrayAccess $input): void
    {
        $validator = new KeyExists($key);

        self::assertInvalidInput($validator, $input);
    }

    /** @param array<mixed>|ArrayAccess<int|string, mixed> $input  */
    #[Test]
    #[DataProvider('providerForArrayWithExistingKeys')]
    public function should_validate_existing_keys(int|string $key, array|ArrayAccess $input): void
    {
        $validator = new KeyExists($key);

        self::assertValidInput($validator, $input);
    }
}
