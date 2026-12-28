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

final class NestedArrayFormatterTest extends TestCase
{
    /**
     * String Key Detection
     */
    #[Test]
    public function should_propagate_string_keys_to_messages_output(): void
    {
        $exception = self::catch(fn() => v::each(v::intType())->assert(['id' => 'John', 'age' => 'thirty']));

        self::assertSame('`.id` must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `["id": "John", "age": "thirty"]` must be valid
              - `.id` must be an integer
              - `.age` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in `["id": "John", "age": "thirty"]` must be valid',
                'id' => '`.id` must be an integer',
                'age' => '`.age` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_renumber_sparse_failures_to_sequential_keys_in_messages_output(): void
    {
        $exception = self::catch(fn() => v::each(v::intType())->assert([1, 'two', 3, 'four']));

        self::assertSame('`.1` must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `[1, "two", 3, "four"]` must be valid
              - `.1` must be an integer
              - `.3` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in `[1, "two", 3, "four"]` must be valid',
                0 => '`.1` must be an integer',
                1 => '`.3` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    /**
     * __root__ Key and Nesting
     */
    #[Test]
    public function should_omit_root_key_when_only_one_child_message_exists(): void
    {
        $exception = self::catch(fn() => v::init()->key('email', v::email())->assert(['email' => 'bad']));

        self::assertSame('`.email` must be an email address', $exception->getMessage());
        self::assertSame('- `.email` must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '`.email` must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_place_root_key_at_each_nesting_level_with_multiple_children(): void
    {
        $validator = v::init()
            ->key('database', v::init()->key('host', v::stringType())->key('port', v::intType()));

        $exception = self::catch(fn() => $validator->assert(['database' => ['host' => 123, 'port' => 'wrong']]));

        self::assertSame('`.database.host` must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `.database` must pass all the rules
              - `.database.host` must be a string
              - `.database.port` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`.database` must pass all the rules',
                'host' => '`.database.host` must be a string',
                'port' => '`.database.port` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_flatten_single_child_paths_across_nesting_in_messages_output(): void
    {
        $validator = v::init()
            ->key('database', v::init()->key('host', v::stringType()))
            ->key('cache', v::init()->key('driver', v::in(['redis', 'memcached'])));

        $exception = self::catch(
            fn() => $validator->assert(['database' => ['host' => false], 'cache' => ['driver' => 'sqlite']]),
        );

        self::assertSame('`.database.host` must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["database": ["host": false], "cache": ["driver": "sqlite"]]` must pass all the rules
              - `.database.host` must be a string
              - `.cache.driver` must be in `["redis", "memcached"]`
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["database": ["host": false], "cache": ["driver": "sqlite"]]` must pass all the rules',
                'host' => '`.database.host` must be a string',
                'driver' => '`.cache.driver` must be in `["redis", "memcached"]`',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_create_indexed_array_for_same_path_collisions(): void
    {
        $validator = v::init()
            ->key('password', v::stringType()->alnum()->lengthBetween(8, 100));

        $exception = self::catch(fn() => $validator->assert(['password' => '']));

        self::assertSame(
            '`.password` must consist only of letters (a-z) and digits (0-9)',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `.password` must pass the rules
              - `.password` must consist only of letters (a-z) and digits (0-9)
              - The length of `.password` must be between 8 and 100
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                'password' => [
                    0 => '`.password` must consist only of letters (a-z) and digits (0-9)',
                    1 => 'The length of `.password` must be between 8 and 100',
                ],
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_produce_separate_keyed_messages_for_mixed_key_presence_and_value_failures(): void
    {
        $validator = v::init()
            ->key('email', v::email())
            ->key('name', v::stringType());

        $exception = self::catch(fn() => $validator->assert(['email' => 'invalid-email']));

        self::assertSame('`.email` must be an email address', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["email": "invalid-email"]` must pass all the rules
              - `.email` must be an email address
              - `.name` must be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["email": "invalid-email"]` must pass all the rules',
                'email' => '`.email` must be an email address',
                'name' => '`.name` must be present',
            ],
            $exception->getMessages(),
        );
    }

    /**
     * Deep Nesting
     */
    #[Test]
    public function should_produce_correct_full_paths_in_messages_with_four_level_nesting(): void
    {
        $validator = v::init()
            ->key('app', v::init()
                ->key('server', v::init()
                    ->key('database', v::init()
                        ->key('host', v::stringType())
                        ->key('port', v::intType()))));

        $exception = self::catch(
            fn() => $validator->assert(['app' => ['server' => ['database' => ['host' => false, 'port' => 'bad']]]]),
        );

        self::assertSame('`.app.server.database.host` must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `.app.server.database` must pass all the rules
              - `.app.server.database.host` must be a string
              - `.app.server.database.port` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`.app.server.database` must pass all the rules',
                'host' => '`.app.server.database.host` must be a string',
                'port' => '`.app.server.database.port` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_produce_nested_array_for_deep_branch_when_siblings_have_different_depths(): void
    {
        $validator = v::init()
            ->key('name', v::alpha())
            ->key('config', v::init()
                ->key('db', v::init()
                    ->key('host', v::stringType())
                    ->key('port', v::intType())));

        $exception = self::catch(
            fn() => $validator->assert(['name' => '123', 'config' => ['db' => ['host' => false, 'port' => 'x']]]),
        );

        self::assertSame('`.name` must consist only of letters (a-z)', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["name": "123", "config": ["db": ["host": false, "port": "x"]]]` must pass all the rules
              - `.name` must consist only of letters (a-z)
              - `.config.db` must pass all the rules
                - `.config.db.host` must be a string
                - `.config.db.port` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["name": "123", "config": ["db": ["host": false, "port": "x"]]]` must pass all the rules',
                'name' => '`.name` must consist only of letters (a-z)',
                'db' => [
                    '__root__' => '`.config.db` must pass all the rules',
                    'host' => '`.config.db.host` must be a string',
                    'port' => '`.config.db.port` must be an integer',
                ],
            ],
            $exception->getMessages(),
        );
    }

    /**
     * Each with Nested Rules
     */
    #[Test]
    public function should_produce_nested_message_arrays_for_string_keyed_items_with_multi_failure_children(): void
    {
        $exception = self::catch(fn() => v::each(v::intType()->positive())->assert(['x' => -1, 'y' => 'abc']));

        self::assertSame('`.x` must be a positive number', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `["x": -1, "y": "abc"]` must be valid
              - `.x` must pass the rules
                - `.x` must be a positive number
              - `.y` must pass all the rules
                - `.y` must be an integer
                - `.y` must be a positive number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in `["x": -1, "y": "abc"]` must be valid',
                'x' => '`.x` must be a positive number',
                'y' => [
                    '__root__' => '`.y` must pass all the rules',
                    0 => '`.y` must be an integer',
                    1 => '`.y` must be a positive number',
                ],
            ],
            $exception->getMessages(),
        );
    }
}
