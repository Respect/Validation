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

final class DomainTest extends TestCase
{
    #[Test]
    public function should_render_message_when_domain_is_invalid(): void
    {
        self::assertSame(
            '"batman" must be an internet domain',
            self::catch(fn() => v::domain()->assert('batman'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_domain_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"r--w.com" must not be an internet domain',
            self::catch(fn() => v::not(v::domain())->assert('r--w.com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_domain_is_invalid(): void
    {
        self::assertSame(
            '- "p-éz-.kk" must be an internet domain',
            self::catch(fn() => v::domain()->assert('p-éz-.kk'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_domain_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "github.com" must not be an internet domain',
            self::catch(fn() => v::not(v::domain())->assert('github.com'))->getFullMessage(),
        );
    }
}
