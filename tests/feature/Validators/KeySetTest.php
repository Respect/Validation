<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class KeySetTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_one_rule_fails(): void
    {
        $exception = self::catch(fn() => v::keySet(v::key('foo', v::intType()))->assert(['foo' => 'string']));

        self::assertSame('`.foo` must be an integer', $exception->getMessage());
        self::assertSame('- `.foo` must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_one_rule_has_a_missing_key(): void
    {
        $exception = self::catch(fn() => v::keySet(v::keyExists('foo'))->assert([]));

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame('- `.foo` must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_one_rule_has_an_extra_key(): void
    {
        $exception = self::catch(fn() => v::keySet(v::keyExists('foo'))->assert(['foo' => 42, 'bar' => 'string']));

        self::assertSame('`.bar` must not be present', $exception->getMessage());
        self::assertSame('- `.bar` must not be present', $exception->getFullMessage());
        self::assertSame(['bar' => '`.bar` must not be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_one_rule_has_an_extra_key_and_a_missing_key(): void
    {
        $exception = self::catch(fn() => v::keySet(v::keyExists('foo'))->assert(['bar' => true]));

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["bar": true]` contains both missing and extra keys
              - `.foo` must be present
              - `.bar` must not be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["bar": true]` contains both missing and extra keys',
                'foo' => '`.foo` must be present',
                'bar' => '`.bar` must not be present',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_one_rule_has_two_extra_keys(): void
    {
        $exception = self::catch(
            fn() => v::keySet(v::keyExists('foo'))->assert(['foo' => 42, 'bar' => 'string', 'baz' => true]),
        );

        self::assertSame('`.bar` must not be present', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["foo": 42, "bar": "string", "baz": true]` contains extra keys
              - `.bar` must not be present
              - `.baz` must not be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["foo": 42, "bar": "string", "baz": true]` contains extra keys',
                'bar' => '`.bar` must not be present',
                'baz' => '`.baz` must not be present',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_one_rule_has_more_than_ten_extra_keys(): void
    {
        $exception = self::catch(
            fn() => v::keySet(v::keyExists('foo'))->assert([
                'foo' => 42,
                'bar' => 'string',
                'baz' => true,
                'qux' => false,
                'quux' => 42,
                'corge' => 'string',
                'grault' => true,
                'garply' => false,
                'waldo' => 42,
                'fred' => 'string',
                'plugh' => true,
                'xyzzy' => false,
                'thud' => 42,
            ]),
        );

        self::assertSame('`.bar` must not be present', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["foo": 42, "bar": "string", "baz": true, "qux": false, "quux": 42, ...]` contains extra keys
              - `.bar` must not be present
              - `.baz` must not be present
              - `.qux` must not be present
              - `.quux` must not be present
              - `.corge` must not be present
              - `.grault` must not be present
              - `.garply` must not be present
              - `.waldo` must not be present
              - `.fred` must not be present
              - `.plugh` must not be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["foo": 42, "bar": "string", "baz": true, "qux": false, "quux": 42, ...]` contains extra keys',
                'bar' => '`.bar` must not be present',
                'baz' => '`.baz` must not be present',
                'qux' => '`.qux` must not be present',
                'quux' => '`.quux` must not be present',
                'corge' => '`.corge` must not be present',
                'grault' => '`.grault` must not be present',
                'garply' => '`.garply` must not be present',
                'waldo' => '`.waldo` must not be present',
                'fred' => '`.fred` must not be present',
                'plugh' => '`.plugh` must not be present',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_multiple_rules_and_one_fails(): void
    {
        $exception = self::catch(
            fn() => v::keySet(v::keyExists('foo'), v::keyExists('bar'))->assert(['foo' => 42]),
        );

        self::assertSame('`.bar` must be present', $exception->getMessage());
        self::assertSame('- `.bar` must be present', $exception->getFullMessage());
        self::assertSame(['bar' => '`.bar` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_multiple_rules_and_all_of_them_fail(): void
    {
        $exception = self::catch(
            fn() => v::keySet(v::keyExists('foo'), v::keyExists('bar'))->assert([]),
        );

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `[]` contains missing keys
              - `.foo` must be present
              - `.bar` must be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`[]` contains missing keys',
                'foo' => '`.foo` must be present',
                'bar' => '`.bar` must be present',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_multiple_rules_and_one_has_an_extra_key(): void
    {
        $exception = self::catch(
            fn() => v::keySet(
                v::keyExists('foo'),
                v::keyExists('bar'),
            )->assert(['foo' => 42, 'bar' => 'string', 'baz' => true]),
        );

        self::assertSame('`.baz` must not be present', $exception->getMessage());
        self::assertSame('- `.baz` must not be present', $exception->getFullMessage());
        self::assertSame(['baz' => '`.baz` must not be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_multiple_rules_have_an_extra_key_and_a_missing_key(): void
    {
        $exception = self::catch(
            fn() => v::keySet(
                v::keyExists('foo'),
                v::keyExists('bar'),
            )->assert(['bar' => 'string', 'baz' => true]),
        );

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["bar": "string", "baz": true]` contains both missing and extra keys
              - `.foo` must be present
              - `.baz` must not be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["bar": "string", "baz": true]` contains both missing and extra keys',
                'foo' => '`.foo` must be present',
                'baz' => '`.baz` must not be present',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_multiple_rules_have_two_extra_keys(): void
    {
        $exception = self::catch(
            fn() => v::keySet(
                v::keyExists('foo'),
                v::keyExists('bar'),
                v::keyOptional('qux', v::intType()),
            )->assert(['foo' => 42, 'bar' => 'string', 'baz' => true, 'qux' => false]),
        );

        self::assertSame('`.qux` must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["foo": 42, "bar": "string", "baz": true, "qux": false]` contains extra keys
              - `.qux` must be an integer
              - `.baz` must not be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["foo": 42, "bar": "string", "baz": true, "qux": false]` contains extra keys',
                'qux' => '`.qux` must be an integer',
                'baz' => '`.baz` must not be present',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_multiple_rules_and_all_of_them_fail_validation(): void
    {
        $exception = self::catch(
            fn() => v::keySet(
                v::key('foo', v::intType()),
                v::key('bar', v::intType()),
                v::key('baz', v::intType()),
            )->assert(['foo' => 42, 'bar' => 'string', 'baz' => true]),
        );

        self::assertSame('`.bar` must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["foo": 42, "bar": "string", "baz": true]` validation failed
              - `.bar` must be an integer
              - `.baz` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["foo": 42, "bar": "string", "baz": true]` validation failed',
                'bar' => '`.bar` must be an integer',
                'baz' => '`.baz` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_multiple_rules_have_a_missing_key_and_a_failed_validation(): void
    {
        $exception = self::catch(
            fn() => v::keySet(
                v::init()
                    ->key('foo', v::intType())
                    ->key('bar', v::intType())
                    ->key('baz', v::intType()),
            )->assert(['foo' => 42, 'bar' => 'string']),
        );

        self::assertSame('`.bar` must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `["foo": 42, "bar": "string"]` contains missing keys
              - `.bar` must be an integer
              - `.baz` must be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`["foo": 42, "bar": "string"]` contains missing keys',
                'bar' => '`.bar` must be an integer',
                'baz' => '`.baz` must be present',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_first_key_fails_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(
                v::keySet(
                    v::key('foo', v::intType()),
                    v::key('bar', v::intType()),
                ),
            )->assert(['foo' => 'string', 'bar' => 'string']),
        );

        self::assertSame('`.foo` must be an integer', $exception->getMessage());
        self::assertSame('- `.foo` must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_there_is_an_extra_key_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(v::keySet(v::keyExists('foo')))->assert(['foo' => 42, 'bar' => 'extra']),
        );

        self::assertSame('`.bar` must not be present', $exception->getMessage());
        self::assertSame('- `.bar` must not be present', $exception->getFullMessage());
        self::assertSame(['bar' => '`.bar` must not be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_input_is_not_an_array_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(v::keySet(v::keyExists('foo')))->assert('not-an-array'),
        );

        self::assertSame('"not-an-array" must be an array', $exception->getMessage());
        self::assertSame('- "not-an-array" must be an array', $exception->getFullMessage());
        self::assertSame(['arrayType' => '"not-an-array" must be an array'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_second_key_fails_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(
                v::keySet(
                    v::key('foo', v::intType()),
                    v::key('bar', v::intType()),
                    v::key('baz', v::intType()),
                ),
            )->assert(['foo' => 1, 'bar' => 'string', 'baz' => 3]),
        );

        self::assertSame('`.bar` must be an integer', $exception->getMessage());
        self::assertSame('- `.bar` must be an integer', $exception->getFullMessage());
        self::assertSame(['bar' => '`.bar` must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_third_key_fails_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(
                v::keySet(
                    v::key('foo', v::intType()),
                    v::key('bar', v::intType()),
                    v::key('baz', v::intType()),
                ),
            )->assert(['foo' => 1, 'bar' => 2, 'baz' => 'string']),
        );

        self::assertSame('`.baz` must be an integer', $exception->getMessage());
        self::assertSame('- `.baz` must be an integer', $exception->getFullMessage());
        self::assertSame(['baz' => '`.baz` must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_there_is_an_extra_key_before_the_third_key_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(
                v::keySet(
                    v::key('foo', v::intType()),
                    v::key('bar', v::intType()),
                ),
            )->assert(['foo' => 1, 'bar' => 2, 'baz' => 'extra']),
        );

        self::assertSame('`.baz` must not be present', $exception->getMessage());
        self::assertSame('- `.baz` must not be present', $exception->getFullMessage());
        self::assertSame(['baz' => '`.baz` must not be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_first_extra_key_fails_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(
                v::keySet(
                    v::keyExists('foo'),
                    v::keyExists('bar'),
                ),
            )->assert(['foo' => 1, 'bar' => 2, 'extra1' => 'value', 'extra2' => 'value']),
        );

        self::assertSame('`.extra1` must not be present', $exception->getMessage());
        self::assertSame('- `.extra1` must not be present', $exception->getFullMessage());
        self::assertSame(['extra1' => '`.extra1` must not be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_key_is_missing_before_the_extra_keys_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(v::keySet(v::keyExists('foo'), v::keyExists('bar')))->assert(['foo' => 1, 'extra' => 'value']),
        );

        self::assertSame('`.bar` must be present', $exception->getMessage());
        self::assertSame('- `.bar` must be present', $exception->getFullMessage());
        self::assertSame(['bar' => '`.bar` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_nested_key_set_fails_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(
                v::keySet(
                    v::key('user', v::keySet(
                        v::key('name', v::stringType()),
                        v::key('email', v::email()),
                    )),
                ),
            )->assert([
                'user' => [
                    'name' => 'John Doe',
                    'email' => 'invalid-email',
                ],
            ]),
        );

        self::assertSame('`.user.email` must be an email address', $exception->getMessage());
        self::assertSame('- `.user.email` must be an email address', $exception->getFullMessage());
        self::assertSame(['email' => '`.user.email` must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_key_optional_rule_fails_on_short_circuit(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(
                v::keySet(
                    v::key('foo', v::stringType()),
                    v::keyOptional('bar', v::intType()),
                ),
            )->assert(['foo' => 1, 'bar' => 'string']),
        );

        self::assertSame('`.foo` must be a string', $exception->getMessage());
        self::assertSame('- `.foo` must be a string', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be a string'], $exception->getMessages());
    }
}
