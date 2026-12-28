<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use SplObjectStorage;
use stdClass;

final class EachKeyTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_input_is_not_iterable(): void
    {
        $exception = self::catch(fn() => v::eachKey(v::stringType())->assert(null));

        self::assertSame(
            '`null` must be iterable',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `null` must be iterable',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['eachKey' => '`null` must be iterable'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_invalid(): void
    {
        $exception = self::catch(fn() => v::eachKey(v::stringType())->assert([0 => 'a', 1 => 'b', 2 => 'c']));

        self::assertSame(
            'Key `.0` must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each key of `["a", "b", "c"]` must be valid
              - Key `.0` must be a string
              - Key `.1` must be a string
              - Key `.2` must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each key of `["a", "b", "c"]` must be valid',
                0 => 'Key `.0` must be a string',
                1 => 'Key `.1` must be a string',
                2 => 'Key `.2` must be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::eachKey(v::stringType()))->assert(['a' => 1, 'b' => 2, 'c' => 3]));

        self::assertSame(
            'Key `.a` must not be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each key of `["a": 1, "b": 2, "c": 3]` must be invalid
              - Key `.a` must not be a string
              - Key `.b` must not be a string
              - Key `.c` must not be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each key of `["a": 1, "b": 2, "c": 3]` must be invalid',
                'a' => 'Key `.a` must not be a string',
                'b' => 'Key `.b` must not be a string',
                'c' => 'Key `.c` must not be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_invalid_with_named_validator(): void
    {
        $exception = self::catch(fn() => v::named('Outer', v::eachKey(v::named('Inner', v::stringType())))->assert([0 => 'a', 1 => 'b', 2 => 'c']));

        self::assertSame(
            'Key Inner must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each key of Outer must be valid
              - Key `.0` must be a string
              - Key `.1` must be a string
              - Key `.2` must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each key of Outer must be valid',
                0 => 'Key `.0` must be a string',
                1 => 'Key `.1` must be a string',
                2 => 'Key `.2` must be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_valid_on_negated_rule_with_named_validator(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::named('Outer', v::eachKey(v::named('Inner', v::stringType())))))->assert(['a' => 1, 'b' => 2, 'c' => 3]));

        self::assertSame(
            'Key Inner must not be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each key of Outer must be invalid
              - Key `.a` must not be a string
              - Key `.b` must not be a string
              - Key `.c` must not be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each key of Outer must be invalid',
                'a' => 'Key `.a` must not be a string',
                'b' => 'Key `.b` must not be a string',
                'c' => 'Key `.c` must not be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_invalid_with_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::eachKey(v::stringType()))->assert([0 => 'a', 1 => 'b', 2 => 'c']));

        self::assertSame(
            'Key `.0` (<- Wrapper) must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each key of Wrapper must be valid
              - Key `.0` must be a string
              - Key `.1` must be a string
              - Key `.2` must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each key of Wrapper must be valid',
                0 => 'Key `.0` must be a string',
                1 => 'Key `.1` must be a string',
                2 => 'Key `.2` must be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_valid_on_negated_rule_with_not_name(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::eachKey(v::stringType())))->assert(['a' => 1, 'b' => 2, 'c' => 3]));

        self::assertSame(
            'Key `.a` (<- Not) must not be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each key of Not must be invalid
              - Key `.a` must not be a string
              - Key `.b` must not be a string
              - Key `.c` must not be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each key of Not must be invalid',
                'a' => 'Key `.a` must not be a string',
                'b' => 'Key `.b` must not be a string',
                'c' => 'Key `.c` must not be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_input_is_not_iterable_with_template(): void
    {
        $exception = self::catch(fn() => v::templated('You should have passed an iterable', v::eachKey(v::stringType()))->assert(null));

        self::assertSame(
            'You should have passed an iterable',
            $exception->getMessage(),
        );
        self::assertSame(
            '- You should have passed an iterable',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['eachKey' => 'You should have passed an iterable'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_invalid_with_template(): void
    {
        $exception = self::catch(fn() => v::templated('All keys should have been strings', v::eachKey(v::stringType()))
        ->assert([0 => 'a', 1 => 'b', 2 => 'c']));

        self::assertSame(
            'All keys should have been strings',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - All keys should have been strings
              - Key `.0` must be a string
              - Key `.1` must be a string
              - Key `.2` must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'All keys should have been strings',
                0 => 'Key `.0` must be a string',
                1 => 'Key `.1` must be a string',
                2 => 'Key `.2` must be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_valid_on_negated_rule_with_template(): void
    {
        $exception = self::catch(fn() => v::templated('All keys should not have been strings', v::not(v::eachKey(v::stringType())))
        ->assert(['a' => 1, 'b' => 2, 'c' => 3]));

        self::assertSame(
            'All keys should not have been strings',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - All keys should not have been strings
              - Key `.a` must not be a string
              - Key `.b` must not be a string
              - Key `.c` must not be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'All keys should not have been strings',
                'a' => 'Key `.a` must not be a string',
                'b' => 'Key `.b` must not be a string',
                'c' => 'Key `.c` must not be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_key_is_invalid_with_array_template(): void
    {
        $exception = self::catch(fn() => v::eachKey(v::stringType())
        ->assert([0 => 'a', 1 => 'b', 2 => 'c'], [
            '__root__' => 'Here the keys that did not pass the validation',
            0 => 'First key should have been a string',
            1 => 'Second key should have been a string',
            2 => 'Third key should have been a string',
        ]));

        self::assertSame(
            'First key should have been a string',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Here the keys that did not pass the validation
              - First key should have been a string
              - Second key should have been a string
              - Third key should have been a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Here the keys that did not pass the validation',
                0 => 'First key should have been a string',
                1 => 'Second key should have been a string',
                2 => 'Third key should have been a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_first_key_fails_with_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::eachKey(v::stringType()))->assert([0 => 'a', 1 => 'b', 2 => 'c']));

        self::assertSame(
            'Key `.0` must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Key `.0` must be a string',
            $exception->getFullMessage(),
        );
        self::assertSame(
            [0 => 'Key `.0` must be a string'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_validate_when_all_keys_pass_with_short_circuit(): void
    {
        $validator = v::shortCircuit(v::eachKey(v::stringType()));
        self::assertTrue($validator->isValid(['a' => 1, 'b' => 2]));
    }

    #[Test]
    public function should_validate_when_array_is_empty_with_short_circuit(): void
    {
        $validator = v::shortCircuit(v::eachKey(v::stringType()));
        self::assertTrue($validator->isValid([]));
    }

    #[Test]
    public function should_render_all_messages_when_input_is_not_iterable_with_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::eachKey(v::stringType()))->assert(null));

        self::assertSame(
            '`null` must be iterable',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `null` must be iterable',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['eachKey' => '`null` must be iterable'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_first_key_fails_with_short_circuit_and_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::shortCircuit(v::eachKey(v::stringType())))->assert([0 => 'a', 1 => 'b', 2 => 'c']));

        self::assertSame(
            'Key `.0` (<- Wrapper) must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Key `.0` (<- Wrapper) must be a string',
            $exception->getFullMessage(),
        );
        self::assertSame(
            [0 => 'Key `.0` (<- Wrapper) must be a string'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_first_key_fails_with_short_circuit_and_inner_name(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::eachKey(v::named('Inner', v::stringType())))->assert([0 => 'a', 1 => 'b', 2 => 'c']));

        self::assertSame(
            'Key Inner must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Key Inner must be a string',
            $exception->getFullMessage(),
        );
        self::assertSame(
            [0 => 'Key Inner must be a string'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_first_key_fails_with_short_circuit_and_key_composition(): void
    {
        $exception = self::catch(fn() => v::key('data', v::shortCircuit(v::eachKey(v::stringType())))->assert(['data' => [0 => 'a', 1 => 'b']]));

        self::assertSame(
            'Key `.data.0` must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Key `.data.0` must be a string',
            $exception->getFullMessage(),
        );
        self::assertSame(
            [0 => 'Key `.data.0` must be a string'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_first_key_fails_with_short_circuit_and_spl_object_storage(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::eachKey(v::stringType()))->assert((function () {
            $storage = new SplObjectStorage();
            $storage[new stdClass()] = 'a';
            $storage[new stdClass()] = 'b';

            return $storage;
        })()));

        self::assertSame(
            'Key `.0` must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Key `.0` must be a string',
            $exception->getFullMessage(),
        );
        self::assertSame(
            [0 => 'Key `.0` must be a string'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_spl_object_storage_keys_are_integers(): void
    {
        $exception = self::catch(fn() => v::eachKey(v::stringType())->assert((function () {
            $storage = new SplObjectStorage();
            $storage[new stdClass()] = 'a';
            $storage[new stdClass()] = 'b';
            $storage[new stdClass()] = 'c';

            return $storage;
        })()));

        self::assertSame(
            'Key `.0` must be a string',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each key of `[stdClass {}, stdClass {}, stdClass {}]` must be valid
              - Key `.0` must be a string
              - Key `.1` must be a string
              - Key `.2` must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each key of `[stdClass {}, stdClass {}, stdClass {}]` must be valid',
                0 => 'Key `.0` must be a string',
                1 => 'Key `.1` must be a string',
                2 => 'Key `.2` must be a string',
            ],
            $exception->getMessages(),
        );
    }
}
