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

final class NoneOfTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_all_the_validators_fail(): void
    {
        $exception = self::catch(fn() => v::noneOf(v::intType(), v::negative())->assert(-1));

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

    #[Test]
    public function should_render_all_messages_when_the_first_validator_passes(): void
    {
        $exception = self::catch(fn() => v::noneOf(v::intType(), v::stringType())->assert('string'));

        self::assertSame('"string" must not be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must not be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(['stringType' => '"string" must not be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_only_the_first_validator_passes(): void
    {
        $exception = self::catch(fn() => v::noneOf(v::intType(), v::alpha(), v::stringType())->assert('string'));

        self::assertSame('"string" must not consist only of letters (a-z)', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass the rules
              - "string" must not consist only of letters (a-z)
              - "string" must not be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass the rules',
                'alpha' => '"string" must not consist only of letters (a-z)',
                'stringType' => '"string" must not be a string',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_rule_is_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::noneOf(v::intType(), v::negative()))->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass the rules
              - "string" must be an integer
              - "string" must be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass the rules',
                'intType' => '"string" must be an integer',
                'negative' => '"string" must be a negative number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_first_validator_passes_on_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::noneOf(v::intType(), v::negative(), v::greaterThan(10)))->assert(5));

        self::assertSame('5 must not be an integer', $exception->getMessage());
        self::assertSame('- 5 must not be an integer', $exception->getFullMessage());
        self::assertSame(['intType' => '5 must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_second_validator_passes_on_short_circuit(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::noneOf(v::intType(), v::negative(), v::greaterThan(10)))->assert('-5'));

        self::assertSame('"-5" must not be a negative number', $exception->getMessage());
        self::assertSame('- "-5" must not be a negative number', $exception->getFullMessage());
        self::assertSame(['negative' => '"-5" must not be a negative number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_second_validator_passes_on_short_circuit_with_none_of(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::noneOf(v::intType(), v::negative()))->assert('-1'));

        self::assertSame('"-1" must not be a negative number', $exception->getMessage());
        self::assertSame('- "-1" must not be a negative number', $exception->getFullMessage());
        self::assertSame(['negative' => '"-1" must not be a negative number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_all_the_validators_pass_on_inverted_short_circuit(): void
    {
        $exception = self::catch(fn() => v::not(v::shortCircuit(v::noneOf(v::intType(), v::negative())))->assert(1.9));

        self::assertSame('1.9 must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 1.9 must pass all the rules
              - 1.9 must be an integer
              - 1.9 must be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '1.9 must pass all the rules',
                'intType' => '1.9 must be an integer',
                'negative' => '1.9 must be a negative number',
            ],
            $exception->getMessages(),
        );
    }
}
