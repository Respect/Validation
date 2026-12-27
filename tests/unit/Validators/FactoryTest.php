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
use Respect\Validation\Exceptions\ComponentException;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;

#[Group('validator')]
#[CoversClass(Factory::class)]
final class FactoryTest extends TestCase
{
    #[Test]
    public function should_throw_an_exception_when_rule_creator_does_not_return_rule(): void
    {
        // @phpstan-ignore-next-line
        $validator = new Factory(static fn() => null);

        $this->expectException(ComponentException::class);
        $this->expectExceptionMessage('Factory could not create validator');

        $validator->evaluate('something');
    }

    #[Test]
    #[DataProvider('providerForAnyValues')]
    public function should_invalid_input_when_created_rule_fails(mixed $input): void
    {
        self::assertInvalidInput(new Factory(static fn($creatorInput) => Stub::fail(1)), $input);
    }

    #[Test]
    #[DataProvider('providerForAnyValues')]
    public function should_valid_input_when_created_rule_passes(mixed $input): void
    {
        self::assertValidInput(new Factory(static fn($creatorInput) => Stub::pass(1)), $input);
    }

    #[Test]
    #[DataProvider('providerForAnyValues')]
    public function should_return_the_result_from_the_created_rule(mixed $input): void
    {
        $expected = Stub::fail(1)->evaluate($input);

        $validator = new Factory(static fn($creatorInput) => Stub::fail(1));
        $actual = $validator->evaluate($input);

        self::assertEquals($expected, $actual);
    }
}
