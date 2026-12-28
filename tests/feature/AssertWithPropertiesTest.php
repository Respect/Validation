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

use function json_decode;
use function json_encode;

final class AssertWithPropertiesTest extends TestCase
{
    #[Test]
    public function should_render_full_message_when_asserting_with_properties(): void
    {
        $validator = v::named('the given data', v::init()
            ->property(
                'mysql',
                v::init()
                    ->property('host', v::stringType())
                    ->property('user', v::stringType())
                    ->property('password', v::stringType())
                    ->property('schema', v::stringType()),
            )
            ->property(
                'postgresql',
                v::init()
                    ->property('host', v::stringType())
                    ->property('user', v::stringType())
                    ->property('password', v::stringType())
                    ->property('schema', v::stringType()),
            ));

        self::assertSame(
            <<<'FULL_MESSAGE'
            - the given data must pass all the rules
              - `.mysql.host` must be a string
              - `.postgresql.user` must be a string
            FULL_MESSAGE,
            self::catch(fn() => $validator->assert(json_decode((string) json_encode(['mysql' => ['host' => 42, 'user' => 'user', 'password' => 'password', 'schema' => 'schema'], 'postgresql' => ['host' => 'host', 'user' => 42, 'password' => 'password', 'schema' => 'schema']]))))->getFullMessage(),
        );
    }
}
