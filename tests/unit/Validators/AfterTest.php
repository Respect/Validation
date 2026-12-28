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
use Respect\Validation\Validator;
use TypeError;

#[Group('validator')]
#[CoversClass(After::class)]
final class AfterTest extends TestCase
{
    #[Test]
    public function should_let_errors_emitted_by_the_chosen_provided_callback_to_bubble_up(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('strtolower(): Argument #1 ($string) must be of type string, int given');
        $validator = new After('strtolower', new Equals('abc'));
        $validator->evaluate(123);
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(callable $callable, Validator $validator, mixed $input): void
    {
        self::assertValidInput(new After($callable, $validator), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(callable $callable, Validator $validator, mixed $input): void
    {
        self::assertInvalidInput(new After($callable, $validator), $input);
    }

    /** @return iterable<string, array{callable, Validator, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'callback true' => ['strtolower', new Equals('abc'), 'ABC'],
        ];
    }

    /** @return iterable<string, array{callable, Validator, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'callback false' => ['strtolower', new Equals('abc'), 'DEF'],
        ];
    }
}
