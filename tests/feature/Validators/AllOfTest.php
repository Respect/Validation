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

final class AllOfTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_all_of_fails_with_all_the_rules(): void
    {
        $exception = self::catch(fn() => v::allOf(v::intType(), v::negative())->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass all the rules
              - "string" must be an integer
              - "string" must be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass all the rules',
                'intType' => '"string" must be an integer',
                'negative' => '"string" must be a negative number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_all_of_fails_with_the_first_rule(): void
    {
        $exception = self::catch(fn() => v::allOf(v::intType(), v::stringType())->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame('- "string" must be an integer', $exception->getFullMessage());
        self::assertSame(['intType' => '"string" must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_all_of_fails_with_multiple_rules_and_passes_with_the_last_one(): void
    {
        $exception = self::catch(fn() => v::allOf(v::intType(), v::positive(), v::stringType())->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass the rules
              - "string" must be an integer
              - "string" must be a positive number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass the rules',
                'intType' => '"string" must be an integer',
                'positive' => '"string" must be a positive number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_all_of_is_inverted_and_all_the_rules_pass(): void
    {
        $exception = self::catch(fn() => v::not(v::allOf(v::intType(), v::negative()))->assert(-1));

        self::assertSame('-1 must not be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - -1 must pass the rules
              - -1 must not be an integer
              - -1 must not be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '-1 must pass the rules',
                'intType' => '-1 must not be an integer',
                'negative' => '-1 must not be a negative number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_all_of_is_not_inverted_and_multiple_rules_fail(): void
    {
        $exception = self::catch(fn() => v::allOf(v::intType(), v::alpha(), v::stringType())->assert(2));

        self::assertSame('2 must consist only of letters (a-z)', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 2 must pass the rules
              - 2 must consist only of letters (a-z)
              - 2 must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '2 must pass the rules',
                'alpha' => '2 must consist only of letters (a-z)',
                'stringType' => '2 must be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_a_rule_is_wrapped_with_not(): void
    {
        $exception = self::catch(fn() => v::allOf(v::not(v::intType()), v::greaterThan(2))->assert(4));

        self::assertSame('4 must not be an integer', $exception->getMessage());
        self::assertSame('- 4 must not be an integer', $exception->getFullMessage());
        self::assertSame(['notIntType' => '4 must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_single_template_is_used(): void
    {
        $exception = self::catch(fn() => v::allOf(v::stringType(), v::arrayType())->assert(5, 'This is a single template'));

        self::assertSame('This is a single template', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - This is a single template
              - 5 must be a string
              - 5 must be an array
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'This is a single template',
                'stringType' => '5 must be a string',
                'arrayType' => '5 must be an array',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_multiple_templates_are_used(): void
    {
        $validator = v::allOf(v::stringType(), v::uppercase());
        $exception = self::catch(fn() => $validator->assert(5, [
            '__root__' => 'Two things are wrong',
            'stringType' => 'Template for "stringType"',
            'uppercase' => 'Template for "uppercase"',
        ]));

        self::assertSame('Template for "stringType"', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Two things are wrong
              - Template for "stringType"
              - Template for "uppercase"
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Two things are wrong',
                'stringType' => 'Template for "stringType"',
                'uppercase' => 'Template for "uppercase"',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_first_validator_fails_on_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::intType(), v::negative(), v::greaterThan(10))->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame('- "string" must be an integer', $exception->getFullMessage());
        self::assertSame(['intType' => '"string" must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_second_validator_fails_on_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::intType(), v::negative(), v::greaterThan(10))->assert(5));

        self::assertSame('5 must be a negative number', $exception->getMessage());
        self::assertSame('- 5 must be a negative number', $exception->getFullMessage());
        self::assertSame(['negative' => '5 must be a negative number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_all_the_validators_pass_on_inverted_short_circuit(): void
    {
        $exception = self::catch(fn() => v::not(v::shortCircuit(v::allOf(v::intType(), v::negative())))->assert(-1));

        self::assertSame('-1 must not be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - -1 must pass all the rules
              - -1 must not be an integer
              - -1 must not be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '-1 must pass all the rules',
                'intType' => '-1 must not be an integer',
                'negative' => '-1 must not be a negative number',
            ],
            $exception->getMessages(),
        );
    }
}
