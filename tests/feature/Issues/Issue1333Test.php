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

final class Issue1333Test extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_a_named_rule_fails(): void
    {
        $exception = self::catch(fn() => v::named('User Email', v::notSpaced()->email())->assert('not email'));

        self::assertSame('User Email must not contain whitespace', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - User Email must pass all the rules
              - "not email" must not contain whitespace
              - "not email" must be an email address
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            '__root__' => 'User Email must pass all the rules',
            'notSpaced' => '"not email" must not contain whitespace',
            'email' => '"not email" must be an email address',
        ], $exception->getMessages());
    }
}
