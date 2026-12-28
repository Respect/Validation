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

final class TemplateResolverTest extends TestCase
{
    #[Test]
    public function should_override_default_messages_for_each_key_with_path_based_templates(): void
    {
        $validator = v::init()
            ->key('email', v::email())
            ->key('age', v::intType());

        $exception = self::catch(fn() => $validator->assert(['email' => 'bad', 'age' => 'young'], ['email' => 'Please enter a valid email', 'age' => 'Age must be a number']));

        self::assertSame('Please enter a valid email', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["email": "bad", "age": "young"]` must pass all the rules
              - Please enter a valid email
              - Age must be a number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["email": "bad", "age": "young"]` must pass all the rules',
                'email' => 'Please enter a valid email',
                'age' => 'Age must be a number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_resolve_nested_path_based_templates_through_key_hierarchy(): void
    {
        $validator = v::init()
            ->key('address', v::init()->key('zip', v::digit()));

        $exception = self::catch(fn() => $validator->assert(['address' => ['zip' => 'invalid']], ['address' => ['zip' => 'Please enter a valid ZIP code']]));

        self::assertSame('Please enter a valid ZIP code', $exception->getMessage());
        self::assertSame('- Please enter a valid ZIP code', $exception->getFullMessage());
        self::assertSame(['zip' => 'Please enter a valid ZIP code'], $exception->getMessages());
    }

    #[Test]
    public function should_override_only_the_parent_composite_message_with_root_template(): void
    {
        $validator = v::init()
            ->key('email', v::email())
            ->key('age', v::intType());

        $exception = self::catch(fn() => $validator->assert(['email' => 'bad', 'age' => 'old'], ['__root__' => 'Registration data is invalid']));

        self::assertSame('`.email` must be an email address', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Registration data is invalid
              - `.email` must be an email address
              - `.age` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Registration data is invalid',
                'email' => '`.email` must be an email address',
                'age' => '`.age` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_target_only_the_inner_composite_with_nested_root_template(): void
    {
        $validator = v::init()
            ->key('address', v::init()->key('zip', v::digit())->key('city', v::alpha()));

        $exception = self::catch(fn() => $validator->assert(['address' => ['zip' => 'bad', 'city' => '123']], ['address' => ['__root__' => 'Address section has errors']]));

        self::assertSame('`.address.zip` must consist only of digits (0-9)', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Address section has errors
              - `.address.zip` must consist only of digits (0-9)
              - `.address.city` must consist only of letters (a-z)
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Address section has errors',
                'zip' => '`.address.zip` must consist only of digits (0-9)',
                'city' => '`.address.city` must consist only of letters (a-z)',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_not_cascade_root_to_non_path_children_in_flat_all_of(): void
    {
        $exception = self::catch(fn() => v::allOf(v::stringType(), v::arrayType())->assert(5, ['__root__' => 'Input is invalid']));

        self::assertSame('5 must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Input is invalid
              - 5 must be a string
              - 5 must be an array
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Input is invalid',
                'stringType' => '5 must be a string',
                'arrayType' => '5 must be an array',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_leave_unmatched_children_at_defaults_with_partial_child_templates(): void
    {
        $validator = v::init()
            ->key('email', v::email())
            ->key('name', v::stringType())
            ->key('age', v::intType());

        $exception = self::catch(fn() => $validator->assert(['email' => 'bad', 'name' => 123, 'age' => 'old'], ['__root__' => 'Form validation failed', 'email' => 'Please provide a valid email']));

        self::assertSame('Please provide a valid email', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Form validation failed
              - Please provide a valid email
              - `.name` must be a string
              - `.age` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Form validation failed',
                'email' => 'Please provide a valid email',
                'name' => '`.name` must be a string',
                'age' => '`.age` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_the_path_for_template_with_subject_placeholder(): void
    {
        $validator = v::init()
            ->key('email', v::email());

        $exception = self::catch(fn() => $validator->assert(['email' => 'bad'], ['email' => '{{subject}} is not a valid email address']));

        self::assertSame('`.email` is not a valid email address', $exception->getMessage());
        self::assertSame('- `.email` is not a valid email address', $exception->getFullMessage());
        self::assertSame(['email' => '`.email` is not a valid email address'], $exception->getMessages());
    }

    #[Test]
    public function should_resolve_three_level_deep_template_to_the_leaf_path(): void
    {
        $validator = v::init()
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())));

        $exception = self::catch(fn() => $validator->assert(['server' => ['database' => ['host' => 123]]], ['server' => ['database' => ['host' => 'Must be a hostname string']]]));

        self::assertSame('Must be a hostname string', $exception->getMessage());
        self::assertSame('- Must be a hostname string', $exception->getFullMessage());
        self::assertSame(['host' => 'Must be a hostname string'], $exception->getMessages());
    }

    #[Test]
    public function should_override_only_that_composite_with_string_template_at_intermediate_path(): void
    {
        $validator = v::init()
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())
                    ->key('port', v::intType())));

        $exception = self::catch(fn() => $validator->assert(['server' => ['database' => ['host' => 123, 'port' => 'wrong']]], ['server' => ['database' => 'Database configuration is invalid']]));

        self::assertSame('`.server.database.host` must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Database configuration is invalid
              - `.server.database.host` must be a string
              - `.server.database.port` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Database configuration is invalid',
                'host' => '`.server.database.host` must be a string',
                'port' => '`.server.database.port` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_override_matched_children_and_keep_defaults_for_siblings_with_partial_deep_templates(): void
    {
        $validator = v::init()
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())
                    ->key('port', v::intType())));

        $exception = self::catch(fn() => $validator->assert(['server' => ['database' => ['host' => 123, 'port' => 'wrong']]], ['server' => ['database' => ['host' => 'Host must be a string']]]));

        self::assertSame('Host must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `.server.database` must pass all the rules
              - Host must be a string
              - `.server.database.port` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`.server.database` must pass all the rules',
                'host' => 'Host must be a string',
                'port' => '`.server.database.port` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_apply_deep_templates_for_all_siblings_at_the_same_level(): void
    {
        $validator = v::init()
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())
                    ->key('port', v::intType())));

        $exception = self::catch(fn() => $validator->assert(['server' => ['database' => ['host' => 123, 'port' => 'bad']]], ['server' => ['database' => ['host' => 'Host must be a string', 'port' => 'Port must be an integer']]]));

        self::assertSame('Host must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `.server.database` must pass all the rules
              - Host must be a string
              - Port must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`.server.database` must pass all the rules',
                'host' => 'Host must be a string',
                'port' => 'Port must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_target_each_composite_independently_with_root_at_multiple_nesting_levels(): void
    {
        $validator = v::init()
            ->key('email', v::email())
            ->key('address', v::init()->key('zip', v::digit())->key('city', v::alpha()));

        $exception = self::catch(fn() => $validator->assert(['email' => 'bad', 'address' => ['zip' => '!!', 'city' => '123']], ['__root__' => 'Validation failed', 'address' => ['__root__' => 'Address is invalid']]));

        self::assertSame('`.email` must be an email address', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Validation failed
              - `.email` must be an email address
              - Address is invalid
                - `.address.zip` must consist only of digits (0-9)
                - `.address.city` must consist only of letters (a-z)
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Validation failed',
                'email' => '`.email` must be an email address',
                'address' => [
                    '__root__' => 'Address is invalid',
                    'zip' => '`.address.zip` must consist only of digits (0-9)',
                    'city' => '`.address.city` must consist only of letters (a-z)',
                ],
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_scope_to_that_composite_only_with_root_at_deepest_nested_level(): void
    {
        $validator = v::init()
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())
                    ->key('port', v::intType())));

        $exception = self::catch(fn() => $validator->assert(['server' => ['database' => ['host' => 123, 'port' => 'bad']]], ['server' => ['database' => ['__root__' => 'Database config is invalid']]]));

        self::assertSame('`.server.database.host` must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Database config is invalid
              - `.server.database.host` must be a string
              - `.server.database.port` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Database config is invalid',
                'host' => '`.server.database.host` must be a string',
                'port' => '`.server.database.port` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_resolve_subject_placeholder_at_three_level_deep_path(): void
    {
        $validator = v::init()
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())));

        $exception = self::catch(fn() => $validator->assert(['server' => ['database' => ['host' => 123]]], ['server' => ['database' => ['host' => '{{subject}} is not a valid hostname']]]));

        self::assertSame('`.server.database.host` is not a valid hostname', $exception->getMessage());
        self::assertSame('- `.server.database.host` is not a valid hostname', $exception->getFullMessage());
        self::assertSame(['host' => '`.server.database.host` is not a valid hostname'], $exception->getMessages());
    }

    #[Test]
    public function should_match_flat_template_key_by_leaf_path_value_regardless_of_nesting_depth(): void
    {
        $validator = v::init()
            ->key('server', v::init()
                ->key('database', v::init()
                    ->key('host', v::stringType())));

        $exception = self::catch(fn() => $validator->assert(['server' => ['database' => ['host' => 123]]], ['host' => 'Hostname must be a string']));

        self::assertSame('Hostname must be a string', $exception->getMessage());
        self::assertSame('- Hostname must be a string', $exception->getFullMessage());
        self::assertSame(['host' => 'Hostname must be a string'], $exception->getMessages());
    }
}
