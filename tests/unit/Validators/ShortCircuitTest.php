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

use function rand;

#[Group('validator')]
#[CoversClass(ShortCircuit::class)]
final class ShortCircuitTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForAnyValues')]
    public function should_validate_input_when_all_validators_validates_the_input(mixed $input): void
    {
        self::assertValidInput(new ShortCircuit(Stub::pass(1), Stub::pass(1)), $input);
    }

    #[Test]
    #[DataProvider('providerForFailingValidators')]
    public function should_execute_validators_in_sequence_until_one_fails(Stub ...$stub): void
    {
        $validator = new ShortCircuit(...$stub);

        self::assertInvalidInput($validator, rand());
    }

    #[Test]
    public function should_return_the_result_of_the_failing_rule(): void
    {
        $input = rand();

        $validator = new ShortCircuit(Stub::fail(1), Stub::daze());

        $actual = $validator->evaluate($input);
        $expected = Stub::fail(1)->evaluate($input);

        self::assertEquals($expected, $actual);
    }

    /** @return array<array<Stub>> */
    public static function providerForFailingValidators(): array
    {
        return [
            'first fails' => [Stub::fail(1), Stub::daze()],
            'second fails' => [Stub::pass(1), Stub::fail(1), Stub::daze()],
            'third fails' => [Stub::pass(1), Stub::fail(1), Stub::fail(1), Stub::daze(), Stub::daze()],
        ];
    }
}
