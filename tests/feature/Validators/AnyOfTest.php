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

final class AnyOfTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_any_of_fails_with_all_the_rules(): void
    {
        $exception = self::catch(fn() => v::anyOf(v::intType(), v::negative())->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass at least one of the rules
              - "string" must be an integer
              - "string" must be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass at least one of the rules',
                'intType' => '"string" must be an integer',
                'negative' => '"string" must be a negative number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_any_of_is_inverted_and_all_the_rules_pass(): void
    {
        $exception = self::catch(fn() => v::not(v::anyOf(v::intType(), v::negative()))->assert(-1));

        self::assertSame('-1 must not be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - -1 must pass at least one of the rules
              - -1 must not be an integer
              - -1 must not be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '-1 must pass at least one of the rules',
                'intType' => '-1 must not be an integer',
                'negative' => '-1 must not be a negative number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_any_of_is_inverted_and_multiple_rules_pass(): void
    {
        $exception = self::catch(fn() => v::not(v::anyOf(v::intType(), v::negative(), v::stringType()))->assert(-1));

        self::assertSame('-1 must not be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - -1 must pass at least one of the rules
              - -1 must not be an integer
              - -1 must not be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '-1 must pass at least one of the rules',
                'intType' => '-1 must not be an integer',
                'negative' => '-1 must not be a negative number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_first_validator_passes_on_short_circuit(): void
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
    public function should_render_all_messages_when_all_the_validators_fail_on_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::intType(), v::negative())->assert(5));

        self::assertSame('5 must be a negative number', $exception->getMessage());
        self::assertSame('- 5 must be a negative number', $exception->getFullMessage());
        self::assertSame(['negative' => '5 must be a negative number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_any_of_wrapped_by_short_circuit_stops_on_the_first_validator_fail(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(v::alwaysInvalid(), v::anyOf(v::stringType(), v::intType()))->assert('hello'),
        );

        self::assertSame('"hello" must be valid', $exception->getMessage());
        self::assertSame('- "hello" must be valid', $exception->getFullMessage());
        self::assertSame(['alwaysInvalid' => '"hello" must be valid'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_any_of_wrapped_by_short_circuit_passes_on_the_first_match(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::stringType(), v::anyOf(v::intType(), v::negative()))->assert(5));

        self::assertSame('5 must be a string', $exception->getMessage());
        self::assertSame('- 5 must be a string', $exception->getFullMessage());
        self::assertSame(['stringType' => '5 must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_any_of_wrapped_by_short_circuit_passes_on_the_second_match(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::stringType(), v::anyOf(v::intType(), v::negative()))->assert(-5));

        self::assertSame('-5 must be a string', $exception->getMessage());
        self::assertSame('- -5 must be a string', $exception->getFullMessage());
        self::assertSame(['stringType' => '-5 must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_any_of_wrapped_by_short_circuit_fails_when_all_the_rules_of_any_of_fail(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::stringType(), v::anyOf(v::intType(), v::negative()))->assert(3.14));

        self::assertSame('3.14 must be a string', $exception->getMessage());
        self::assertSame('- 3.14 must be a string', $exception->getFullMessage());
        self::assertSame(['stringType' => '3.14 must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_all_the_validators_pass_on_inverted_short_circuit(): void
    {
        $exception = self::catch(fn() => v::not(v::shortCircuit(v::anyOf(v::intType(), v::negative())))->assert(-1));

        self::assertSame('-1 must not be an integer', $exception->getMessage());
        self::assertSame('- -1 must not be an integer', $exception->getFullMessage());
        self::assertSame(['intType' => '-1 must not be an integer'], $exception->getMessages());
    }
}
