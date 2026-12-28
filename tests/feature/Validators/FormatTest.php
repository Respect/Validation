<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\StringFormatter\FormatterBuilder as f;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class FormatTest extends TestCase
{
    #[Test]
    public function should_render_message_when_string_is_not_in_the_expected_format(): void
    {
        self::assertSame(
            '"42.33" must be formatted as "42-33"',
            self::catch(fn() => v::format(f::pattern('00-00'))->assert('42.33'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_mask_was_not_previously_applied(): void
    {
        self::assertSame(
            '"alganet@gmail.com" must be formatted as "*******@gmail.com"',
            self::catch(fn() => v::format(f::mask('1-@'))->assert('alganet@gmail.com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_string_is_in_the_expected_format_on_negated_rule(): void
    {
        self::assertSame(
            '"42-33" must not be formatted as "42-33"',
            self::catch(fn() => v::not(v::format(f::pattern('00-00')))->assert('42-33'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_mask_was_previously_applied_on_negated_rule(): void
    {
        self::assertSame(
            '"*******@gmail.com" must not be formatted as "*******@gmail.com"',
            self::catch(fn() => v::not(v::format(f::mask('1-@')))->assert('*******@gmail.com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_validator_is_named(): void
    {
        self::assertSame(
            'Vanity plate must be formatted as "DAD-8008"',
            self::catch(fn() => v::named('Vanity plate', v::format(f::pattern('AAA-0000')))->assert('DAD8008'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_validator_is_named_on_negated_rule(): void
    {
        self::assertSame(
            'Vanity plate must not be formatted as "DAD 8008"',
            self::catch(fn() => v::named('Vanity plate', v::not(v::format(f::pattern('AAA 0000'))))->assert('DAD 8008'))->getMessage(),
        );
    }
}
