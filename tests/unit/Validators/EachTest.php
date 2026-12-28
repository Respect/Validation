<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: William Espindola <oi@williamespindola.com.br>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use ArrayIterator;
use ArrayObject;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;
use Respect\Validation\Validator;
use stdClass;

#[Group('validator')]
#[CoversClass(Each::class)]
final class EachTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(Validator $wrapped, mixed $input): void
    {
        self::assertValidInput(new Each($wrapped), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(Validator $wrapped, mixed $input): void
    {
        self::assertInvalidInput(new Each($wrapped), $input);
    }

    #[Test]
    public function should_pass_on_indeterminate_result_when_negated(): void
    {
        self::assertValidInput(new Not(new Each(Stub::daze())), []);
    }

    /** @return iterable<array{Validator, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [Stub::daze(), []],
            [Stub::pass(5), [1, 2, 3, 4, 5]],
            [Stub::pass(5), new ArrayObject([1, 2, 3, 4, 5])],
        ];
    }

    /** @return iterable<array{Validator, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [Stub::daze(), new stdClass()],
            [Stub::daze(), 123],
            [Stub::daze(), ''],
            [Stub::daze(), null],
            [Stub::daze(), false],
            [Stub::fail(5), ['', 2, 3, 4, 5]],
            [Stub::fail(5), ['a', 2, 3, 4, 5]],
            [Stub::fail(5), new ArrayObject([1, 2, 3, 4, 5])],
            [Stub::fail(5), (object) ['foo' => true]],
        ];
    }

    #[Test]
    public function should_short_circuit_on_first_failure(): void
    {
        $stub = new Stub(true, false, true, true, true);
        $validator = new Each($stub);

        $result = $validator->evaluateShortCircuit([1, 2, 3, 4, 5]);

        TestCase::assertFalse($result->hasPassed);
        TestCase::assertCount(2, $stub->inputs);
    }

    #[Test]
    public function should_short_circuit_pass_when_all_items_pass(): void
    {
        $stub = Stub::pass(5);
        $validator = new Each($stub);

        $result = $validator->evaluateShortCircuit([1, 2, 3, 4, 5]);

        TestCase::assertTrue($result->hasPassed);
        TestCase::assertCount(5, $stub->inputs);
    }

    #[Test]
    public function should_short_circuit_fail_for_non_iterable_input(): void
    {
        $stub = Stub::daze();
        $validator = new Each($stub);

        $result = $validator->evaluateShortCircuit('not an array');

        TestCase::assertFalse($result->hasPassed);
    }

    #[Test]
    public function should_short_circuit_return_passed_for_empty_array(): void
    {
        $stub = Stub::daze();
        $validator = new Each($stub);

        $result = $validator->evaluateShortCircuit([]);

        TestCase::assertTrue($result->hasPassed);
    }

    #[Test]
    public function should_short_circuit_work_with_iterator(): void
    {
        $stub = new Stub(true, false, true, true, true);
        $validator = new Each($stub);

        $result = $validator->evaluateShortCircuit(new ArrayIterator([1, 2, 3, 4, 5]));

        TestCase::assertFalse($result->hasPassed);
        TestCase::assertCount(2, $stub->inputs);
    }

    #[Test]
    public function should_short_circuit_include_path_on_failure(): void
    {
        $stub = new Stub(true, false, true, true, true);
        $validator = new Each($stub);

        $result = $validator->evaluateShortCircuit([1, 2, 3, 4, 5]);

        TestCase::assertFalse($result->hasPassed);
        TestCase::assertSame(1, $result->path?->value);
    }

    #[Test]
    public function should_short_circuit_work_with_named_keys(): void
    {
        $stub = new Stub(true, false, true);
        $validator = new Each($stub);

        $result = $validator->evaluateShortCircuit(['a' => 1, 'b' => 2, 'c' => 3]);

        TestCase::assertFalse($result->hasPassed);
        TestCase::assertSame('b', $result->path?->value);
    }
}
