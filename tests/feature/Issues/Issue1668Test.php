<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Issues;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class Issue1668Test extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_named_rules_fail(): void
    {
        $validator = v::allOf(
            v::named('alpha', v::allOf(
                v::contains('quick'),
                v::contains('fox'),
            )),
            v::named('zeta', v::allOf(
                v::contains('lorem'),
                v::contains('ipsum'),
            )),
        );

        $exception = self::catch(fn() => $validator->assert('foo bar baz'));

        self::assertSame('alpha must contain "quick"', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "foo bar baz" must pass all the rules
              - alpha must pass all the rules
                - "foo bar baz" must contain "quick"
                - "foo bar baz" must contain "fox"
              - zeta must pass all the rules
                - "foo bar baz" must contain "lorem"
                - "foo bar baz" must contain "ipsum"
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            '__root__' => '"foo bar baz" must pass all the rules',
            0 => [
                '__root__' => 'alpha must pass all the rules',
                0 => '"foo bar baz" must contain "quick"',
                1 => '"foo bar baz" must contain "fox"',
            ],
            1 => [
                '__root__' => 'zeta must pass all the rules',
                0 => '"foo bar baz" must contain "lorem"',
                1 => '"foo bar baz" must contain "ipsum"',
            ],
        ], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_nested_rules_fail(): void
    {
        $validator = v::allOf(
            v::allOf(
                v::contains('quick'),
                v::contains('fox'),
            ),
            v::allOf(
                v::contains('lorem'),
                v::contains('ipsum'),
            ),
        );

        $exception = self::catch(fn() => $validator->assert('foo bar baz'));

        self::assertSame('"foo bar baz" must contain "quick"', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "foo bar baz" must pass all the rules
              - "foo bar baz" must pass all the rules
                - "foo bar baz" must contain "quick"
                - "foo bar baz" must contain "fox"
              - "foo bar baz" must pass all the rules
                - "foo bar baz" must contain "lorem"
                - "foo bar baz" must contain "ipsum"
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            '__root__' => '"foo bar baz" must pass all the rules',
            0 => [
                '__root__' => '"foo bar baz" must pass all the rules',
                0 => '"foo bar baz" must contain "quick"',
                1 => '"foo bar baz" must contain "fox"',
            ],
            1 => [
                '__root__' => '"foo bar baz" must pass all the rules',
                0 => '"foo bar baz" must contain "lorem"',
                1 => '"foo bar baz" must contain "ipsum"',
            ],
        ], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_named_keys_fail(): void
    {
        $validator = v::named('match_making', v::allOf(
            v::key('couple', v::named('movies', v::allOf(
                v::key('she', v::named('vampire', v::contains('Twilight'))),
                v::key('he', v::named('heroes', v::contains('Avengers'))),
            ))),
            v::key('couple', v::named('food', v::allOf(
                v::key('she', v::named('comfort', v::contains('mac & cheese'))),
                v::key('he', v::named('junk', v::contains('nachos'))),
            ))),
        ));

        $input = ['couple' => ['she' => 'Gilmore Girls, soup', 'he' => 'Batman, pizza']];

        $templates = [
            'match_making' => 'Match Making',
            'movies' => 'Cinema',
            'food' => 'Cousine',
            'vampire' => 'She must like vampire movies',
            'heroes' => 'He must like hero movies',
            'comfort' => 'She must like comfort food',
            'junk' => 'He must like junk food',
        ];

        $exception = self::catch(fn() => $validator->assert($input, $templates));

        self::assertSame('She must like vampire movies', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Match Making
              - Cinema
                - She must like vampire movies
                - He must like hero movies
              - Cousine
                - She must like comfort food
                - He must like junk food
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            'couple' => [
                0 => [
                    '__root__' => 'Cinema',
                    'she' => 'She must like vampire movies',
                    'he' => 'He must like hero movies',
                ],
                1 => [
                    '__root__' => 'Cousine',
                    'she' => 'She must like comfort food',
                    'he' => 'He must like junk food',
                ],
            ],
        ], $exception->getMessages());
    }
}
