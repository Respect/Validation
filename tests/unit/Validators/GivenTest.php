<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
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
#[CoversClass(Given::class)]
final class GivenTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(Validator $when, Validator $then, mixed $input): void
    {
        self::assertValidInput(new Given($when, $then), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(Validator $when, Validator $then, mixed $input): void
    {
        self::assertInvalidInput(new Given($when, $then), $input);
    }

    /** @return array<string, array{Validator, Validator, mixed}> */
    public static function providerForValidInput(): array
    {
        return [
            'when fail, then daze' => [Stub::fail(1), Stub::daze(), rand()],
            'when pass, then pass' => [Stub::pass(1), Stub::pass(1), rand()],
        ];
    }

    /** @return array<string, array{Validator, Validator, mixed}> */
    public static function providerForInvalidInput(): array
    {
        return [
            'when pass, then fail' => [Stub::pass(1), Stub::fail(1), rand()],
        ];
    }
}
