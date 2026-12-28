<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Dominick Johnson
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class EachTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_input_is_not_iterable(): void
    {
        $exception = self::catch(fn() => v::each(v::intType())->assert(null));

        self::assertSame(
            '`null` must be iterable',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `null` must be iterable',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['each' => '`null` must be iterable'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_invalid(): void
    {
        $exception = self::catch(fn() => v::each(v::intType())->assert(['a', 'b', 'c']));

        self::assertSame(
            '`.0` must be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `["a", "b", "c"]` must be valid
              - `.0` must be an integer
              - `.1` must be an integer
              - `.2` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in `["a", "b", "c"]` must be valid',
                0 => '`.0` must be an integer',
                1 => '`.1` must be an integer',
                2 => '`.2` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::each(v::intType()))->assert([1, 2, 3]));

        self::assertSame(
            '`.0` must not be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `[1, 2, 3]` must be invalid
              - `.0` must not be an integer
              - `.1` must not be an integer
              - `.2` must not be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in `[1, 2, 3]` must be invalid',
                0 => '`.0` must not be an integer',
                1 => '`.1` must not be an integer',
                2 => '`.2` must not be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_input_is_not_iterable_with_named_item(): void
    {
        $exception = self::catch(fn() => v::each(v::named('Wrapped', v::intType()))->assert(null));

        self::assertSame(
            '`null` must be iterable',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `null` must be iterable',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['each' => '`null` must be iterable'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_invalid_with_named_item(): void
    {
        $exception = self::catch(fn() => v::named('Outer', v::each(v::named('Inner', v::intType())))->assert(['a', 'b', 'c']));

        self::assertSame(
            '`.0` (<- Inner) must be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in Outer must be valid
              - `.0` (<- Inner) must be an integer
              - `.1` (<- Inner) must be an integer
              - `.2` (<- Inner) must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in Outer must be valid',
                0 => '`.0` (<- Inner) must be an integer',
                1 => '`.1` (<- Inner) must be an integer',
                2 => '`.2` (<- Inner) must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_valid_on_negated_rule_with_named_item(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::named('Outer', v::each(v::named('Inner', v::intType())))))->assert([1, 2, 3]));

        self::assertSame(
            '`.0` (<- Inner) must not be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in Outer must be invalid
              - `.0` (<- Inner) must not be an integer
              - `.1` (<- Inner) must not be an integer
              - `.2` (<- Inner) must not be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in Outer must be invalid',
                0 => '`.0` (<- Inner) must not be an integer',
                1 => '`.1` (<- Inner) must not be an integer',
                2 => '`.2` (<- Inner) must not be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_invalid_with_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::each(v::intType()))->assert(['a', 'b', 'c']));

        self::assertSame(
            '`.0` (<- Wrapper) must be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in Wrapper must be valid
              - `.0` must be an integer
              - `.1` must be an integer
              - `.2` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in Wrapper must be valid',
                0 => '`.0` must be an integer',
                1 => '`.1` must be an integer',
                2 => '`.2` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_valid_on_negated_rule_with_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::named('Wrapper', v::each(v::intType()))))->assert([1, 2, 3]));

        self::assertSame(
            '`.0` (<- Wrapper) must not be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in Wrapper must be invalid
              - `.0` must not be an integer
              - `.1` must not be an integer
              - `.2` must not be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in Wrapper must be invalid',
                0 => '`.0` must not be an integer',
                1 => '`.1` must not be an integer',
                2 => '`.2` must not be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_valid_on_negated_rule_with_not_name(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::each(v::intType())))->assert([1, 2, 3]));

        self::assertSame(
            '`.0` (<- Not) must not be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in Not must be invalid
              - `.0` must not be an integer
              - `.1` must not be an integer
              - `.2` must not be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in Not must be invalid',
                0 => '`.0` must not be an integer',
                1 => '`.1` must not be an integer',
                2 => '`.2` must not be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_input_is_not_iterable_with_template(): void
    {
        $exception = self::catch(fn() => v::templated('You should have passed an iterable', v::each(v::intType()))->assert(null));

        self::assertSame(
            'You should have passed an iterable',
            $exception->getMessage(),
        );
        self::assertSame(
            '- You should have passed an iterable',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['each' => 'You should have passed an iterable'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_invalid_with_template(): void
    {
        $exception = self::catch(fn() => v::templated('All items should have been integers', v::each(v::intType()))
        ->assert(['a', 'b', 'c']));

        self::assertSame(
            'All items should have been integers',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - All items should have been integers
              - `.0` must be an integer
              - `.1` must be an integer
              - `.2` must be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'All items should have been integers',
                0 => '`.0` must be an integer',
                1 => '`.1` must be an integer',
                2 => '`.2` must be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_valid_on_negated_rule_with_template(): void
    {
        $exception = self::catch(fn() => v::templated('All items should not have been integers', v::not(v::each(v::intType())))
        ->assert([1, 2, 3]));

        self::assertSame(
            'All items should not have been integers',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - All items should not have been integers
              - `.0` must not be an integer
              - `.1` must not be an integer
              - `.2` must not be an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'All items should not have been integers',
                0 => '`.0` must not be an integer',
                1 => '`.1` must not be an integer',
                2 => '`.2` must not be an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_invalid_with_array_template(): void
    {
        $exception = self::catch(fn() => v::each(v::intType())
        ->assert(['a', 'b', 'c'], [
            '__root__' => 'Here a sequence of items that did not pass the validation',
            0 => 'First item should have been an integer',
            1 => 'Second item should have been an integer',
            2 => 'Third item should have been an integer',
        ]));

        self::assertSame(
            'First item should have been an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Here a sequence of items that did not pass the validation
              - First item should have been an integer
              - Second item should have been an integer
              - Third item should have been an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Here a sequence of items that did not pass the validation',
                0 => 'First item should have been an integer',
                1 => 'Second item should have been an integer',
                2 => 'Third item should have been an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_is_invalid_with_array_template_and_name(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::each(v::named('Wrapped', v::intType())))
        ->assert(['a', 'b', 'c'], [
            '__root__' => 'Here a sequence of items that did not pass the validation',
            0 => 'First item should have been an integer',
            1 => 'Second item should have been an integer',
            2 => 'Third item should have been an integer',
        ]));

        self::assertSame(
            'First item should have been an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Here a sequence of items that did not pass the validation
              - First item should have been an integer
              - Second item should have been an integer
              - Third item should have been an integer
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Here a sequence of items that did not pass the validation',
                0 => 'First item should have been an integer',
                1 => 'Second item should have been an integer',
                2 => 'Third item should have been an integer',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_does_not_pass_the_rules(): void
    {
        $exception = self::catch(fn() => v::each(v::between(5, 7)->odd())->assert([2, 4]));

        self::assertSame(
            '`.0` must be between 5 and 7',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `[2, 4]` must be valid
              - `.0` must pass all the rules
                - `.0` must be between 5 and 7
                - `.0` must be an odd number
              - `.1` must pass all the rules
                - `.1` must be between 5 and 7
                - `.1` must be an odd number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in `[2, 4]` must be valid',
                0 => [
                    '__root__' => '`.0` must pass all the rules',
                    0 => '`.0` must be between 5 and 7',
                    1 => '`.0` must be an odd number',
                ],
                1 => [
                    '__root__' => '`.1` must pass all the rules',
                    0 => '`.1` must be between 5 and 7',
                    1 => '`.1` must be an odd number',
                ],
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_each_item_does_not_pass_multiple_nested_rules(): void
    {
        $exception = self::catch(fn() => v::each(v::arrayType()->key('my_int', v::intType()->odd())->length(v::equals(1)))->assert([['not_int' => 'wrong'], ['my_int' => 2], 'not an array']));

        self::assertSame(
            '`.0.my_int` must be present',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `[["not_int": "wrong"], ["my_int": 2], "not an array"]` must be valid
              - `.0` must pass the rules
                - `.0.my_int` must be present
              - `.1` must pass the rules
                - `.1.my_int` must be an odd number
              - `.2` must pass all the rules
                - `.2` must be an array
                - `.2.my_int` must be present
                - The length of `.2` must be equal to 1
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Each item in `[["not_int": "wrong"], ["my_int": 2], "not an array"]` must be valid',
                0 => '`.0.my_int` must be present',
                1 => '`.1.my_int` must be an odd number',
                2 => [
                    '__root__' => '`.2` must pass all the rules',
                    'arrayType' => '`.2` must be an array',
                    'my_int' => '`.2.my_int` must be present',
                    'lengthEquals' => 'The length of `.2` must be equal to 1',
                ],
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_first_item_fails_with_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::each(v::intType()))->assert(['a', 2, 3]));

        self::assertSame(
            '`.0` must be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `.0` must be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            [0 => '`.0` must be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_second_item_fails_with_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::each(v::intType()))->assert([1, 2.5, 3]));

        self::assertSame(
            '`.1` must be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `.1` must be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            [1 => '`.1` must be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_validate_when_all_items_pass_with_short_circuit(): void
    {
        $validator = v::shortCircuit(v::each(v::intType()));
        self::assertTrue($validator->isValid([1, 2, 3]));
    }

    #[Test]
    public function should_validate_when_array_is_empty_with_short_circuit(): void
    {
        $validator = v::shortCircuit(v::each(v::intType()));
        self::assertTrue($validator->isValid([]));
    }

    #[Test]
    public function should_render_all_messages_when_input_is_not_iterable_with_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::each(v::intType()))->assert(null));

        self::assertSame(
            '`null` must be iterable',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `null` must be iterable',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['each' => '`null` must be iterable'],
            $exception->getMessages(),
        );
    }
}
