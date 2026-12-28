<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Caio César Tavares <caiotava@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Id;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;
use Respect\Validation\Validator;

#[Group('validator')]
#[CoversClass(Not::class)]
final class NotTest extends TestCase
{
    #[Test]
    public function should_invert_the_result_of_wrapped_rule(): void
    {
        $wrapped = Stub::fail(2);

        $validator = new Not($wrapped);

        self::assertEquals(
            $validator->evaluate('input'),
            $wrapped->evaluate('input')->withId(new Id('notStub'))->withToggledModeAndValidation(),
        );
    }

    #[Test]
    public function should_pass_on_indeterminate_results(): void
    {
        $validator = new Not(new All(new IntVal()));
        $validator->evaluate([]);
        self::assertTrue($validator->evaluate([])->hasPassed);
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(Validator $wrapped, mixed $input): void
    {
        self::assertValidInput(new Not($wrapped), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(Validator $wrapped, mixed $input): void
    {
        self::assertInvalidInput(new Not($wrapped), $input);
    }

    /** @return iterable<string, array{Validator, mixed}> */
    public static function providerForValidInput(): iterable
    {
        yield 'invert fail' => [Stub::fail(1), []];
        yield 'invert success x2' => [new Not(Stub::pass(1)), []];
    }

    /** @return iterable<string, array{Validator, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        yield 'invert pass' => [Stub::pass(1), []];
        yield 'invert fail x2' => [new Not(Stub::fail(1)), []];
    }
}
