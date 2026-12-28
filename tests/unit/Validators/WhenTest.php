<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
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

use function rand;

#[Group('validator')]
#[CoversClass(When::class)]
final class WhenTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(Validator $when, Validator $then, mixed $input): void
    {
        self::assertValidInput(new When($when, $then), $input);
    }

    #[Test]
    #[DataProvider('providerForValidInputWithElse')]
    public function should_validate_valid_input_with_else(Validator $when, Validator $then, Validator $else, mixed $input): void
    {
        self::assertValidInput(new When($when, $then, $else), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(Validator $when, Validator $then, mixed $input): void
    {
        self::assertInvalidInput(new When($when, $then), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInputWithElse')]
    public function should_validate_invalid_input_with_else(Validator $when, Validator $then, Validator $else, mixed $input): void
    {
        self::assertInvalidInput(new When($when, $then, $else), $input);
    }

    /** @return array<array{Validator, Validator, mixed}> */
    public static function providerForValidInput(): array
    {
        return [
            'when fail, then pass' => [Stub::pass(1), Stub::pass(1), rand()],
        ];
    }

    /** @return array<array{Validator, Validator, Validator, mixed}> */
    public static function providerForValidInputWithElse(): array
    {
        return [
            'when pass, then pass, else daze' => [Stub::pass(1), Stub::pass(1), Stub::daze(), rand()],
            'when fail, then daze, else pass' => [Stub::fail(1), Stub::daze(), Stub::pass(1), rand()],
        ];
    }

    /** @return array<array{Validator, Validator, mixed}> */
    public static function providerForInvalidInput(): array
    {
        return [
            'when pass, then fail' => [Stub::pass(1), Stub::fail(1), rand()],
        ];
    }

    /** @return array<array{Validator, Validator, Validator, mixed}> */
    public static function providerForInvalidInputWithElse(): array
    {
        return [
            'when pass, then fail, else daze' => [Stub::pass(1), Stub::fail(1), Stub::daze(), rand()],
            'when fail, then daze, else fail' => [Stub::fail(1), Stub::daze(), Stub::fail(1), rand()],
        ];
    }
}
