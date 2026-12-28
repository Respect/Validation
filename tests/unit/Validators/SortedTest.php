<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Mikhail Vyrtsev <reeywhaar@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('rules')]
#[CoversClass(Sorted::class)]
final class SortedTest extends TestCase
{
    #[Test]
    public function should_not_accept_wrong_sorting_direction(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('Direction should be either "ASC" or "DESC"');

        new Sorted('something');
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $direction, mixed $input): void
    {
        self::assertValidInput(new Sorted($direction), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $direction, mixed $input): void
    {
        self::assertInvalidInput(new Sorted($direction), $input);
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'empty' => ['ASC', []],
            'one item' => ['ASC', [1]],
            'one character' => ['ASC', 'z'],
            'ASC array-sequence' => ['ASC', [1, 3, 5]],
            'ASC sequence in associative array' => ['ASC', ['foo' => 1, 'bar' => 3, 'baz' => 5]],
            'ASC string-sequence' => ['ASC', 'ABCD'],
            'DESC array-sequence ' => ['DESC', [10, 9, 8]],
            'DESC string-sequence ' => ['DESC', 'zyx'],
        ];
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'duplicate' => ['ASC', [1, 1, 1]],
            'wrong ASC array-sequence' => ['ASC', [1, 3, 2]],
            'wrong ASC string-sequence' => ['ASC', 'xzy'],
            'wrong DESC array-sequence' => ['DESC', [1, 3, 2]],
            'wrong DESC string-sequence' => ['DESC', 'jml'],
            'DESC array-sequence with ASC validation' => ['ASC', [3, 2, 1]],
            'DESC string-sequence with ASC validation' => ['ASC', '321'],
            'ASC array-sequence with DESC validation' => ['DESC', [1, 2, 3]],
            'ASC string-sequence with DESC validation' => ['DESC', 'abc'],
            'unsupported value (integer)' => ['DESC', 1 ],
            'unsupported value (float)' => ['DESC', 1.2 ],
            'unsupported value (bool)' => ['DESC', true ],
            'unsupported value (object)' => ['DESC', new stdClass() ],
        ];
    }
}
