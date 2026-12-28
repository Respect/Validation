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

final class Issue1244Test extends TestCase
{
    #[Test]
    public function should_render_the_named_message_when_a_named_key_is_missing(): void
    {
        $exception = self::catch(fn() => v::key('firstname', v::named('First Name', v::notBlank()))->assert([]));

        self::assertSame('First Name must be present', $exception->getMessage());
        self::assertSame('- First Name must be present', $exception->getFullMessage());
        self::assertSame(['firstname' => 'First Name must be present'], $exception->getMessages());
    }
}
