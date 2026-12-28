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
use Respect\Validation\Test\Stubs\CountableStub;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

use function parse_url;

final class Issue799Test extends TestCase
{
    private const string INPUT = 'http://www.google.com/search?q=respect.github.com';

    #[Test]
    public function should_render_all_messages_when_after_uses_a_countable_callback(): void
    {
        $validator = v::init()
            ->after(
                [new CountableStub(1), 'count'],
                v::arrayVal()->key('scheme', v::startsWith('https')),
            );

        $exception = self::catch(fn() => $validator->assert(self::INPUT));

        self::assertSame('1 must be an array', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 1 must pass all the rules
              - 1 must be an array
              - `.scheme` must be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            '__root__' => '1 must pass all the rules',
            'arrayVal' => '1 must be an array',
            'scheme' => '`.scheme` must be present',
        ], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_after_uses_a_closure_callback(): void
    {
        $validator = v::init()
            ->after(
                fn($url) => parse_url((string) $url),
                v::arrayVal()->key('scheme', v::startsWith('https')),
            );

        $exception = self::catch(fn() => $validator->assert(self::INPUT));

        self::assertSame('`.scheme` must start with "https"', $exception->getMessage());
        self::assertSame('- `.scheme` must start with "https"', $exception->getFullMessage());
        self::assertSame(['scheme' => '`.scheme` must start with "https"'], $exception->getMessages());
    }
}
