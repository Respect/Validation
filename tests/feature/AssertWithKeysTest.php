<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class AssertWithKeysTest extends TestCase
{
    #[Test]
    public function should_render_full_message_when_asserting_with_keys(): void
    {
        $validator = v::named('the given data', v::init()
            ->key(
                'mysql',
                v::init()
                    ->key('host', v::stringType())
                    ->key('user', v::stringType())
                    ->key('password', v::stringType())
                    ->key('schema', v::stringType()),
            )
            ->key(
                'postgresql',
                v::init()
                    ->key('host', v::stringType())
                    ->key('user', v::stringType())
                    ->key('password', v::stringType())
                    ->key('schema', v::stringType()),
            ));

        // This is failing because the paths now have name.
        // the name should not be displayed on the children if the parent is being displayed.
        self::assertSame(
            <<<'FULL_MESSAGE'
            - the given data must pass all the rules
              - `.mysql` must pass all the rules
                - `.mysql.host` must be a string
                - `.mysql.user` must be present
                - `.mysql.password` must be present
                - `.mysql.schema` must be a string
              - `.postgresql` must pass all the rules
                - `.postgresql.host` must be present
                - `.postgresql.user` must be a string
                - `.postgresql.password` must be a string
                - `.postgresql.schema` must be present
            FULL_MESSAGE,
            self::catch(fn() => $validator->assert(['mysql' => ['host' => 42, 'schema' => 42], 'postgresql' => ['user' => 42, 'password' => 42]]))->getFullMessage(),
        );
    }
}
