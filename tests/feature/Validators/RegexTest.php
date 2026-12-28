<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use stdClass;

final class RegexTest extends TestCase
{
    #[Test]
    public function should_render_message_when_regex_is_invalid(): void
    {
        self::assertSame(
            '"w poiur" must match the `/^w+$/` pattern',
            self::catch(fn() => v::regex('/^w+$/')->assert('w poiur'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_regex_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"wpoiur" must not match the `/^[a-z]+$/` pattern',
            self::catch(fn() => v::not(v::regex('/^[a-z]+$/'))->assert('wpoiur'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_regex_is_invalid(): void
    {
        self::assertSame(
            '- `stdClass {}` must match the `/^w+$/` pattern',
            self::catch(fn() => v::regex('/^w+$/')->assert(new stdClass()))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_regex_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "wPoiur" must not match the `/^[a-z]+$/i` pattern',
            self::catch(fn() => v::not(v::regex('/^[a-z]+$/i'))->assert('wPoiur'))->getFullMessage(),
        );
    }
}
