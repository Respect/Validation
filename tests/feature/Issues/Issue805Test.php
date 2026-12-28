<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Issues;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class Issue805Test extends TestCase
{
    #[Test]
    public function should_render_the_custom_template_when_a_key_rule_fails(): void
    {
        $exception = self::catch(fn() => v::key('email', v::templated('WRONG EMAIL!!!!!!', v::email()))->assert(['email' => 'qwe']));

        self::assertSame('WRONG EMAIL!!!!!!', $exception->getMessage());
        self::assertSame('- WRONG EMAIL!!!!!!', $exception->getFullMessage());
        self::assertSame(['email' => 'WRONG EMAIL!!!!!!'], $exception->getMessages());
    }
}
