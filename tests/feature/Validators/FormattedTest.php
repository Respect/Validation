<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\StringFormatter\FormatterBuilder as f;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use stdClass;

final class FormattedTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_input_is_not_a_string(): void
    {
        $exception = self::catch(fn() => v::formatted(f::mask('1-'), v::alnum())->assert(new stdClass()));

        self::assertSame('`stdClass {}` must be a string', $exception->getMessage());
        self::assertSame('- `stdClass {}` must be a string', $exception->getFullMessage());
        self::assertSame(['alnum' => '`stdClass {}` must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_masked_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::mask('1-4'), v::email())->assert('not an email'));

        self::assertSame('"****an email" must be an email address', $exception->getMessage());
        self::assertSame('- "****an email" must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '"****an email" must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_pattern_formatted_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::pattern('#### #### #### ####'), v::creditCard())->assert('1234123412341234'));

        self::assertSame('"1234 1234 1234 1234" must be a credit card number', $exception->getMessage());
        self::assertSame('- "1234 1234 1234 1234" must be a credit card number', $exception->getFullMessage());
        self::assertSame(['creditCard' => '"1234 1234 1234 1234" must be a credit card number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_uppercase_formatted_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::uppercase(), v::email())->assert('not an email'));

        self::assertSame('"NOT AN EMAIL" must be an email address', $exception->getMessage());
        self::assertSame('- "NOT AN EMAIL" must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '"NOT AN EMAIL" must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_lowercase_formatted_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::lowercase(), v::email())->assert('NOT AN EMAIL'));

        self::assertSame('"not an email" must be an email address', $exception->getMessage());
        self::assertSame('- "not an email" must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '"not an email" must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_trimmed_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::trim('both', null), v::email())->assert('  not-email  '));

        self::assertSame('"not-email" must be an email address', $exception->getMessage());
        self::assertSame('- "not-email" must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '"not-email" must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_number_formatted_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::number(2, '.', ','), v::email())->assert('1234567.89'));

        self::assertSame('"1,234,567.89" must be an email address', $exception->getMessage());
        self::assertSame('- "1,234,567.89" must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '"1,234,567.89" must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_date_formatted_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::date('d/m/Y'), v::email())->assert('2024-01-15'));

        self::assertSame('"15/01/2024" must be an email address', $exception->getMessage());
        self::assertSame('- "15/01/2024" must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '"15/01/2024" must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_credit_card_formatted_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::creditCard(), v::creditCard())->assert('1234567890123456'));

        self::assertSame('"1234 5678 9012 3456" must be a credit card number', $exception->getMessage());
        self::assertSame('- "1234 5678 9012 3456" must be a credit card number', $exception->getFullMessage());
        self::assertSame(['creditCard' => '"1234 5678 9012 3456" must be a credit card number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_secure_credit_card_formatted_input(): void
    {
        $exception = self::catch(fn() => v::formatted(f::secureCreditCard(), v::creditCard())->assert('1234567890123456'));

        self::assertSame('"1234 **** **** 3456" must be a credit card number', $exception->getMessage());
        self::assertSame('- "1234 **** **** 3456" must be a credit card number', $exception->getFullMessage());
        self::assertSame(['creditCard' => '"1234 **** **** 3456" must be a credit card number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_failed_validator_with_chained_formatters(): void
    {
        $exception = self::catch(fn() => v::formatted(f::trim('both', null)->uppercase(), v::email())->assert('  not an email  '));

        self::assertSame('"NOT AN EMAIL" must be an email address', $exception->getMessage());
        self::assertSame('- "NOT AN EMAIL" must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '"NOT AN EMAIL" must be an email address'], $exception->getMessages());
    }
}
