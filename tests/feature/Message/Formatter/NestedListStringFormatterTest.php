<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Message\Formatter;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class NestedListStringFormatterTest extends TestCase
{
    /**
     * Orphan Collapsing
     */
    #[Test]
    public function should_collapse_deep_single_child_chain_entirely_to_the_leaf_error(): void
    {
        $exception = self::catch(fn() => v::init()->key('email', v::email())->assert(['email' => 'not-an-email']));

        self::assertSame('`.email` must be an email address', $exception->getMessage());
        self::assertSame('- `.email` must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '`.email` must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_collapse_three_levels_of_nested_keys_to_the_leaf_error(): void
    {
        $validator = v::init()
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())));

        $exception = self::catch(fn() => $validator->assert(['server' => ['database' => ['host' => 123]]]));

        self::assertSame('`.server.database.host` must be a string', $exception->getMessage());
        self::assertSame('- `.server.database.host` must be a string', $exception->getFullMessage());
        self::assertSame(['host' => '`.server.database.host` must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_collapse_single_child_siblings_when_none_has_multiple_children(): void
    {
        $validator = v::init()
            ->key('email', v::email())
            ->key('age', v::intType());

        $exception = self::catch(fn() => $validator->assert(['email' => 'bad', 'age' => 'old']));

        self::assertSame('`.email` must be an email address', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["email": "bad", "age": "old"]` must pass all the rules
              - `.email` must be an email address
              - `.age` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["email": "bad", "age": "old"]` must pass all the rules',
                'email' => '`.email` must be an email address',
                'age' => '`.age` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_force_single_child_sibling_to_become_visible_when_a_sibling_has_multiple_failures(): void
    {
        $validator = v::init()
            ->key('username', v::alnum()->lengthBetween(3, 20))
            ->key('email', v::email());

        $exception = self::catch(fn() => $validator->assert(['username' => '!!', 'email' => 'invalid']));

        self::assertSame(
            '`.username` must consist only of letters (a-z) and digits (0-9)',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["username": "!!", "email": "invalid"]` must pass all the rules
              - `.username` must pass all the rules
                - `.username` must consist only of letters (a-z) and digits (0-9)
                - The length of `.username` must be between 3 and 20
              - `.email` must be an email address
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["username": "!!", "email": "invalid"]` must pass all the rules',
                'username' => [
                    '__root__' => '`.username` must pass all the rules',
                    0 => '`.username` must consist only of letters (a-z) and digits (0-9)',
                    1 => 'The length of `.username` must be between 3 and 20',
                ],
                'email' => '`.email` must be an email address',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_prevent_collapsing_when_the_wrapper_has_a_custom_template(): void
    {
        $validator = v::templated('Data validation failed', v::init()
            ->key('email', v::email())
            ->key('age', v::intType()));

        $exception = self::catch(fn() => $validator->assert(['email' => 'bad', 'age' => 'old']));

        self::assertSame('Data validation failed', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Data validation failed
              - `.email` must be an email address
              - `.age` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Data validation failed',
                'email' => '`.email` must be an email address',
                'age' => '`.age` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    /**
     * Deep Nesting
     */
    #[Test]
    public function should_collapse_four_levels_of_single_child_nesting_entirely(): void
    {
        $validator = v::init()
            ->key('app', v::init()
                ->key('server', v::init()
                    ->key('database', v::init()
                        ->key('host', v::stringType()))));

        $exception = self::catch(
            fn() => $validator->assert(['app' => ['server' => ['database' => ['host' => false]]]]),
        );

        self::assertSame('`.app.server.database.host` must be a string', $exception->getMessage());
        self::assertSame('- `.app.server.database.host` must be a string', $exception->getFullMessage());
        self::assertSame(['host' => '`.app.server.database.host` must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_mixed_depth_siblings_at_different_levels_in_full_message(): void
    {
        $validator = v::init()
            ->key('name', v::alpha())
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())));

        $exception = self::catch(
            fn() => $validator->assert(['name' => '123', 'server' => ['database' => ['host' => false]]]),
        );

        self::assertSame('`.name` must consist only of letters (a-z)', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["name": "123", "server": ["database": ["host": false]]]` must pass all the rules
              - `.name` must consist only of letters (a-z)
              - `.server.database.host` must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["name": "123", "server": ["database": ["host": false]]]` must pass all the rules',
                'name' => '`.name` must consist only of letters (a-z)',
                'host' => '`.server.database.host` must be a string',
            ],
            $exception->getMessages(),
        );
    }

    /**
     * Name Deduplication
     */
    #[Test]
    public function should_show_the_wrapper_name_once_and_use_raw_input_for_children(): void
    {
        $exception = self::catch(fn() => v::named('User Age', v::intType()->positive())->assert('old'));

        self::assertSame('User Age must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - User Age must pass all the rules
              - "old" must be an integer
              - "old" must be a positive number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'User Age must pass all the rules',
                'intType' => '"old" must be an integer',
                'positive' => '"old" must be a positive number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_preserve_the_name_of_a_differently_named_inner_validator(): void
    {
        $validator = v::named('Registration', v::init()->key('email', v::named('Email Address', v::email())));

        $exception = self::catch(fn() => $validator->assert(['email' => 'bad']));

        self::assertSame('Email Address must be an email address', $exception->getMessage());
        self::assertSame('- Email Address must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => 'Email Address must be an email address'], $exception->getMessages());
    }
}
