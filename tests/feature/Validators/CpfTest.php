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

final class CpfTest extends TestCase
{
    #[Test]
    public function should_render_message_when_cpf_is_invalid(): void
    {
        self::assertSame(
            '"this thing" must be a CPF',
            self::catch(fn() => v::cpf()->assert('this thing'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_cpf_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"276.865.775-11" must not be a CPF',
            self::catch(fn() => v::not(v::cpf())->assert('276.865.775-11'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_cpf_is_invalid(): void
    {
        self::assertSame(
            '- "your mother" must be a CPF',
            self::catch(fn() => v::cpf()->assert('your mother'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_cpf_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "61836182848" must not be a CPF',
            self::catch(fn() => v::not(v::cpf())->assert('61836182848'))->getFullMessage(),
        );
    }
}
