<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Kirill Dlussky <kirill@dlussky.ru>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(ContainsAny::class)]
final class ContainsAnyTest extends TestCase
{
    #[Test]
    public function should_throw_an_exception_when_there_are_no_needles(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('At least one value must be provided');

        // @phpstan-ignore-next-line
        new ContainsAny([]);
    }

    /** @param non-empty-array<mixed> $needles */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(array $needles, mixed $input): void
    {
        self::assertValidInput(new ContainsAny($needles), $input);
    }

    /** @param non-empty-array<mixed> $needles */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(array $needles, mixed $input): void
    {
        self::assertInvalidInput(new ContainsAny($needles), $input);
    }

    /** @return iterable<array{non-empty-array<mixed>, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [[true], [true]],
            [[1], [1, 2, 3]],
            [['foo', true], ['foo', 'bar']],
        ];
    }

    /** @return iterable<array{non-empty-array<mixed>, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [['foo'], ['bar', 'baz']],
            [['foo', 'bar'], ['baz', 'qux']],
            [['foo', 'bar'], ['FOO', 'BAR']],
            [['foo', 'qux'], 'barbaz'],
            [[1, 2, 3], ['1', '2', '3']],
            [['word', '@', '/'], 'lorem ipsum'],
        ];
    }
}
