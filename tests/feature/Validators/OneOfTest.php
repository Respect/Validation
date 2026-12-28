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

final class OneOfTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_all_the_validators_fail(): void
    {
        $exception = self::catch(fn() => v::oneOf(v::intType(), v::negative())->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass one of the rules
              - "string" must be an integer
              - "string" must be a negative number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass one of the rules',
                'intType' => '"string" must be an integer',
                'negative' => '"string" must be a negative number',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_first_validator_fails(): void
    {
        $exception = self::catch(fn() => v::oneOf(v::intType(), v::stringType(), v::alpha())->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass only one of the rules
              - "string" must be an integer
              - "string" must be a string
              - "string" must consist only of letters (a-z)
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass only one of the rules',
                'intType' => '"string" must be an integer',
                'stringType' => '"string" must be a string',
                'alpha' => '"string" must consist only of letters (a-z)',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_second_validator_fails(): void
    {
        $exception = self::catch(fn() => v::oneOf(v::stringType(), v::intType(), v::alpha())->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass only one of the rules
              - "string" must be an integer
              - "string" must be a string
              - "string" must consist only of letters (a-z)
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass only one of the rules',
                'intType' => '"string" must be an integer',
                'stringType' => '"string" must be a string',
                'alpha' => '"string" must consist only of letters (a-z)',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_third_validator_fails(): void
    {
        $exception = self::catch(fn() => v::oneOf(v::stringType(), v::alpha(), v::intType())->assert('string'));

        self::assertSame('"string" must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "string" must pass only one of the rules
              - "string" must be an integer
              - "string" must be a string
              - "string" must consist only of letters (a-z)
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"string" must pass only one of the rules',
                'intType' => '"string" must be an integer',
                'stringType' => '"string" must be a string',
                'alpha' => '"string" must consist only of letters (a-z)',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_rule_is_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::oneOf(v::intType(), v::positive()))->assert(-1));

        self::assertSame('-1 must not be an integer', $exception->getMessage());
        self::assertSame('- -1 must not be an integer', $exception->getFullMessage());
        self::assertSame(['intType' => '-1 must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_multiple_validators_fail_on_the_inverted_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::oneOf(v::stringType(), v::alpha(), v::negative()))->assert(-1));

        self::assertSame('-1 must not be a negative number', $exception->getMessage());
        self::assertSame('- -1 must not be a negative number', $exception->getFullMessage());
        self::assertSame(['negative' => '-1 must not be a negative number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_one_validator_passes_on_inverted_short_circuit(): void
    {
        $exception = self::catch(fn() => v::not(v::shortCircuit(v::oneOf(v::stringType(), v::intType())))->assert(5));

        self::assertSame('5 must not be an integer', $exception->getMessage());
        self::assertSame('- 5 must not be an integer', $exception->getFullMessage());
        self::assertSame(['intType' => '5 must not be an integer'], $exception->getMessages());
    }
}
