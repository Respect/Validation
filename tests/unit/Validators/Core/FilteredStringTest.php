<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators\Core;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Core\ConcreteFilteredString;

use function implode;

#[Group('core')]
#[CoversClass(FilteredString::class)]
final class FilteredStringTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForNonScalarValues')]
    public function should_always_invalidate_non_scalar_values(mixed $input): void
    {
        $validator = new ConcreteFilteredString();

        self::assertInvalidInput($validator, $input);
    }

    #[Test]
    #[DataProvider('providerForEmptyScalarValues')]
    public function should_always_invalidate_empty_strings(mixed $input): void
    {
        $validator = new ConcreteFilteredString();

        self::assertInvalidInput($validator, $input);
    }

    #[Test]
    #[DataProvider('providerForNonScalarValues')]
    public function should_pass_standard_template_and_empty_parameters_when_input_is_non_scalar(mixed $input): void
    {
        $validator = new ConcreteFilteredString();
        $result = $validator->evaluate($input);

        self::assertEmpty($result->parameters);
        self::assertEquals(ConcreteFilteredString::TEMPLATE_STANDARD, $result->template);
    }

    #[Test]
    #[DataProvider('providerForEmptyScalarValues')]
    public function should_pass_standard_template_and_empty_parameters_when_input_is_an_empty_strings(mixed $input): void
    {
        $validator = new ConcreteFilteredString();

        self::assertInvalidInput($validator, $input);
    }

    #[Test]
    #[DataProvider('providerForNonScalarValues')]
    public function should_pass_extra_template_and_non_empty_parameters_when_input_is_non_scalar(mixed $input): void
    {
        $additionalChars = ['a', 'b', 'c'];

        $validator = new ConcreteFilteredString(...$additionalChars);
        $result = $validator->evaluate($input);

        self::assertEquals(['additionalChars' => implode($additionalChars)], $result->parameters);
        self::assertEquals(ConcreteFilteredString::TEMPLATE_EXTRA, $result->template);
    }

    #[Test]
    #[DataProvider('providerForEmptyScalarValues')]
    public function should_pass_extra_template_and_non_empty_parameters_when_input_is_an_empty_strings(mixed $input): void
    {
        $additionalChars = ['a', 'b', 'c'];

        $validator = new ConcreteFilteredString(...$additionalChars);
        $result = $validator->evaluate($input);

        self::assertEquals(['additionalChars' => implode($additionalChars)], $result->parameters);
        self::assertEquals(ConcreteFilteredString::TEMPLATE_EXTRA, $result->template);
    }

    #[Test]
    #[DataProvider('providerForNonEmptyStringTypes')]
    public function should_filter_nothing_when_has_no_additional_characters(string $input): void
    {
        $validator = new ConcreteFilteredString();
        $validator->evaluate($input);

        self::assertSame($input, $validator->lastFilteredInput);
    }

    #[Test]
    public function should_always_validate_all_characters_are_removed_from_input(): void
    {
        $input = 'abc';
        $validator = new ConcreteFilteredString($input);

        self::assertValidInput($validator, $input);
    }

    #[Test]
    #[DataProvider('providerForAdditionalCharsAndInput')]
    public function should_filter_additional_characters_when_validating_input(
        string $additionalChars,
        string $input,
        string $expectedInput,
    ): void {
        $validator = new ConcreteFilteredString($additionalChars);
        $validator->evaluate($input);

        self::assertSame($expectedInput, $validator->lastFilteredInput);
    }

    /** @return array<array<string>> */
    public static function providerForAdditionalCharsAndInput(): array
    {
        return [
            ['a', 'abc', 'bc'],
            ['b', 'abc', 'ac'],
            ['c', 'abc', 'ab'],
        ];
    }
}
