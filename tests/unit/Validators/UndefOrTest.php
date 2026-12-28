<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;
use Respect\Validation\Validator;
use stdClass;

#[Group('validator')]
#[CoversClass(UndefOr::class)]
final class UndefOrTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(Validator $validator, mixed $input): void
    {
        self::assertValidInput(new UndefOr($validator), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(Validator $validator, mixed $input): void
    {
        self::assertInvalidInput(new UndefOr($validator), $input);
    }

    /** @return iterable<string, array{Validator, mixed}> */
    public static function providerForValidInput(): iterable
    {
        yield 'null' => [Stub::pass(1), null];
        yield 'empty string' => [Stub::pass(1), ''];
        yield 'null with failing rule' => [Stub::fail(1), null];
        yield 'empty string with failing rule' => [Stub::fail(1), ''];
        yield 'not optional' => [Stub::pass(1), 42];
    }

    /** @return iterable<array{Validator, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        yield [Stub::fail(1), 1];
        yield [Stub::fail(1), []];
        yield [Stub::fail(1), ' '];
        yield [Stub::fail(1), 0];
        yield [Stub::fail(1), '0'];
        yield [Stub::fail(1), 0];
        yield [Stub::fail(1), '0.0'];
        yield [Stub::fail(1), false];
        yield [Stub::fail(1), ['']];
        yield [Stub::fail(1), [' ']];
        yield [Stub::fail(1), [0]];
        yield [Stub::fail(1), ['0']];
        yield [Stub::fail(1), [false]];
        yield [Stub::fail(1), [[''], [0]]];
        yield [Stub::fail(1), new stdClass()];
    }
}
