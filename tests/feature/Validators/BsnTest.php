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

final class BsnTest extends TestCase
{
    #[Test]
    public function should_render_message_when_bsn_is_invalid(): void
    {
        self::assertSame(
            '"acb" must be a BSN',
            self::catch(fn() => v::bsn()->assert('acb'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_bsn_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"612890053" must not be a BSN',
            self::catch(fn() => v::not(v::bsn())->assert('612890053'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_bsn_is_invalid(): void
    {
        self::assertSame(
            '- "abc" must be a BSN',
            self::catch(fn() => v::bsn()->assert('abc'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_bsn_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "612890053" must not be a BSN',
            self::catch(fn() => v::not(v::bsn())->assert('612890053'))->getFullMessage(),
        );
    }
}
