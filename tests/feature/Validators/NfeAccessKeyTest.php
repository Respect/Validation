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

final class NfeAccessKeyTest extends TestCase
{
    #[Test]
    public function should_render_message_when_nfe_access_key_is_invalid(): void
    {
        self::assertSame(
            '"31841136830118868211870485416765268625116906" must be a NFe access key',
            self::catch(fn() => v::nfeAccessKey()->assert('31841136830118868211870485416765268625116906'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_nfe_access_key_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"52060433009911002506550120000007800267301615" must not be a NFe access key',
            self::catch(fn() => v::not(v::nfeAccessKey())->assert('52060433009911002506550120000007800267301615'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_nfe_access_key_is_invalid(): void
    {
        self::assertSame(
            '- "31841136830118868211870485416765268625116906" must be a NFe access key',
            self::catch(fn() => v::nfeAccessKey()->assert('31841136830118868211870485416765268625116906'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_nfe_access_key_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "52060433009911002506550120000007800267301615" must not be a NFe access key',
            self::catch(fn() => v::not(v::nfeAccessKey())->assert('52060433009911002506550120000007800267301615'))->getFullMessage(),
        );
    }
}
