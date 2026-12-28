<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class FormatterModifierTest extends TestCase
{
    #[Test]
    public function should_render_message_with_uppercase_modifier(): void
    {
        self::assertSame(
            'NOT AN EMAIL is not valid',
            self::catch(fn() => v::templated('{{input|uppercase}} is not valid', v::email())->assert('not an email'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_lowercase_modifier(): void
    {
        self::assertSame(
            'not an email is not valid',
            self::catch(fn() => v::templated('{{input|lowercase}} is not valid', v::email())->assert('NOT AN EMAIL'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_mask_modifier(): void
    {
        self::assertSame(
            '****et is masked',
            self::catch(fn() => v::templated('{{input|mask:1-4}} is masked', v::alwaysInvalid())->assert('secret'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_mask_modifier_and_custom_replacement(): void
    {
        self::assertSame(
            'XXXXet is masked',
            self::catch(fn() => v::templated('{{input|mask:1-4:X}} is masked', v::alwaysInvalid())->assert('secret'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_pattern_modifier(): void
    {
        self::assertSame(
            'Formatted: 123-4567',
            self::catch(fn() => v::templated('Formatted: {{input|pattern:###-####}}', v::alwaysInvalid())->assert('1234567'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_date_modifier(): void
    {
        self::assertSame(
            'Date: 15/01/2024',
            self::catch(fn() => v::templated('Date: {{input|date:d/m/Y}}', v::alwaysInvalid())->assert('2024-01-15'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_number_modifier(): void
    {
        self::assertSame(
            'Value: 1,234,567.89',
            self::catch(fn() => v::templated('Value: {{input|number:2}}', v::alwaysInvalid())->assert('1234567.89'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_credit_card_modifier(): void
    {
        self::assertSame(
            'Card: 4532 0151 1283 0366',
            self::catch(fn() => v::templated('Card: {{input|creditCard}}', v::alwaysInvalid())->assert('4532015112830366'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_secure_credit_card_modifier(): void
    {
        self::assertSame(
            'Card: 4532 **** **** 0366',
            self::catch(fn() => v::templated('Card: {{input|secureCreditCard}}', v::alwaysInvalid())->assert('4532015112830366'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_trim_modifier(): void
    {
        self::assertSame(
            'not-email is not valid',
            self::catch(fn() => v::templated('{{input|trim}} is not valid', v::email())->assert('  not-email  '))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_metric_modifier(): void
    {
        self::assertSame(
            'Distance: 5m',
            self::catch(fn() => v::templated('Distance: {{input|metric:mm}}', v::alwaysInvalid())->assert('5000'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_custom_parameter_and_modifier(): void
    {
        self::assertSame(
            'Name: JOHN',
            self::catch(fn() => v::templated('Name: {{name|uppercase}}', v::alwaysInvalid(), ['name' => 'john'])->assert(1))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_chained_modifiers(): void
    {
        self::assertSame(
            '****ET',
            self::catch(fn() => v::templated('{{input|mask:1-4|uppercase}}', v::alwaysInvalid())->assert('secret'))->getMessage(),
        );
    }
}
