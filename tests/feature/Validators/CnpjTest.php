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

final class CnpjTest extends TestCase
{
    #[Test]
    public function should_render_message_when_cnpj_is_invalid(): void
    {
        self::assertSame(
            '"não cnpj" must be a CNPJ',
            self::catch(fn() => v::cnpj()->assert('não cnpj'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_cnpj_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"65.150.175/0001-20" must not be a CNPJ',
            self::catch(fn() => v::not(v::cnpj())->assert('65.150.175/0001-20'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_cnpj_is_invalid(): void
    {
        self::assertSame(
            '- "test" must be a CNPJ',
            self::catch(fn() => v::cnpj()->assert('test'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_cnpj_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "65.150.175/0001-20" must not be a CNPJ',
            self::catch(fn() => v::not(v::cnpj())->assert('65.150.175/0001-20'))->getFullMessage(),
        );
    }
}
