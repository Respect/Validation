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

final class Issue179Test extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_a_named_rule_fails(): void
    {
        $exception = self::catch(function (): void {
            $config = [
                'host' => 1,
                'password' => 'my_password',
                'schema' => 'my_schema',
            ];

            $validator = v::named(
                'Settings',
                v::arrayType()
                    ->key('host', v::stringType())
                    ->key('user', v::stringType())
                    ->key('password', v::stringType())
                    ->key('schema', v::stringType()),
            );
            $validator->assert($config);
        });

        self::assertSame('`.host` (<- Settings) must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Settings must pass the rules
              - `.host` must be a string
              - `.user` must be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            '__root__' => 'Settings must pass the rules',
            'host' => '`.host` must be a string',
            'user' => '`.user` must be present',
        ], $exception->getMessages());
    }
}
