<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;
use Respect\Validation\Validator;

use function array_map;
use function iterator_to_array;

#[Group('validator')]
#[CoversClass(DateTimeDiff::class)]
final class DateTimeDiffTest extends TestCase
{
    #[Test]
    public function is_should_throw_an_exception_when_type_is_not_valid(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessageMatches('/"invalid" is not a valid type of age \(Available: .+\)/');

        // @phpstan-ignore-next-line
        new DateTimeDiff('invalid', Stub::daze());
    }

    /** @param 'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds' $type */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $type, Validator $validator, mixed $input): void
    {
        self::assertValidInput(new DateTimeDiff($type, $validator), $input);
    }

    /** @param 'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds' $type */
    #[Test]
    #[DataProvider('providerForValidInputWithFormat')]
    public function should_validate_valid_input_with_format(string $type, Validator $validator, string $format, mixed $input): void
    {
        self::assertValidInput(new DateTimeDiff($type, $validator, $format), $input);
    }

    /** @param 'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds' $type */
    #[Test]
    #[DataProvider('providerForValidInputWithNow')]
    public function should_validate_valid_input_with_now(string $type, Validator $validator, DateTimeImmutable $now, mixed $input): void
    {
        self::assertValidInput(new DateTimeDiff($type, $validator, null, $now), $input);
    }

    /** @param 'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds' $type */
    #[Test]
    #[DataProvider('providerForValidInputWithFormatAndNow')]
    public function should_validate_valid_input_with_format_and_now(string $type, Validator $validator, string $format, DateTimeImmutable $now, mixed $input): void
    {
        self::assertValidInput(new DateTimeDiff($type, $validator, $format, $now), $input);
    }

    /** @param 'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds' $type */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $type, Validator $validator, mixed $input): void
    {
        self::assertInvalidInput(new DateTimeDiff($type, $validator), $input);
    }

    /** @param 'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds' $type */
    #[Test]
    #[DataProvider('providerForInvalidInputWithFormat')]
    public function should_validate_invalid_input_with_format(string $type, Validator $validator, string $format, mixed $input): void
    {
        self::assertInvalidInput(new DateTimeDiff($type, $validator, $format), $input);
    }

    /** @return array<string, array{'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds', Validator, mixed}> */
    public static function providerForValidInput(): array
    {
        return [
            'years + DateTime' => ['years', Stub::pass(1), new DateTimeImmutable()],
            'years + string' => ['years', Stub::pass(1), '2020-01-01'],
            'months + DateTime' => ['months', Stub::pass(1), new DateTimeImmutable()],
            'days + DateTime' => ['days', Stub::pass(1), new DateTimeImmutable()],
            'hours + DateTime' => ['hours', Stub::pass(1), new DateTimeImmutable()],
            'minutes + DateTime' => ['minutes', Stub::pass(1), new DateTimeImmutable()],
            'seconds + DateTime' => ['seconds', Stub::pass(1), new DateTimeImmutable()],
            'microseconds + DateTime' => ['microseconds', Stub::pass(1), new DateTimeImmutable()],
        ];
    }

    /** @return array<string, array{'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds', Validator, string, mixed}> */
    public static function providerForValidInputWithFormat(): array
    {
        return [
            'years + string + format' => ['years', Stub::pass(1), 'Y-m-d', '2020-01-01'],
            'years + leap day + format' => ['years', Stub::pass(1), 'Y-m-d', '2024-02-29'],
            'years + string + exceptional format' => [
                'years',
                Stub::pass(1),
                'c',
                '2020-01-01T00:00:00+00:00',
            ],
            'years + partial date + format' => ['years', Stub::pass(1), 'd/m', '15/03'],
        ];
    }

    /** @return array<string, array{'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds', Validator, DateTimeImmutable, mixed}> */
    public static function providerForValidInputWithNow(): array
    {
        return [
            'years + string + now' => ['years', Stub::pass(1), new DateTimeImmutable(), '2020-01-01'],
            'years + DateTime + now' => [
                'years',
                Stub::pass(1),
                new DateTimeImmutable(),
                new DateTimeImmutable(),
            ],
        ];
    }

    /** @return array<string, array{'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds', Validator, string, DateTimeImmutable, mixed}> */
    public static function providerForValidInputWithFormatAndNow(): array
    {
        return [
            'years + string + format + now' => [
                'years',
                Stub::pass(1),
                'Y-m-d',
                new DateTimeImmutable(),
                '2020-01-01',
            ],
        ];
    }

    /** @return array<string, array{'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds', Validator, mixed}> */
    public static function providerForInvalidInput(): array
    {
        return [
            'valid date, with failing rule' => [
                'years',
                Stub::fail(1),
                new DateTimeImmutable(),
            ],
        ] + array_map(
            static fn(array $args): array => ['years', Stub::fail(1), new DateTimeImmutable()],
            iterator_to_array(self::providerForNonScalarValues()),
        );
    }

    /** @return array<string, array{'years'|'months'|'days'|'hours'|'minutes'|'seconds'|'microseconds', Validator, string, mixed}> */
    public static function providerForInvalidInputWithFormat(): array
    {
        return [
            'invalid date, with passing rule' => [
                'years',
                Stub::pass(1),
                'Y-m-d',
                'invalid date',
            ],
            'invalid date, with failing rule' => [
                'years',
                Stub::fail(1),
                'Y-m-d',
                'invalid date',
            ],
            'impossible date, with passing rule' => [
                'years',
                Stub::pass(1),
                'Y-m-d',
                '2023-02-30',
            ],
            'impossible date in exceptional format, with passing rule' => [
                'years',
                Stub::pass(1),
                'c',
                '2023-02-30T00:00:00+00:00',
            ],
        ];
    }
}
