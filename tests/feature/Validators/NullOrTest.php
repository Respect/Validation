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

final class NullOrTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::nullOr(v::alpha())->assert(1234));

        self::assertSame('1234 must consist only of letters (a-z) or must be null', $exception->getMessage());
        self::assertSame('- 1234 must consist only of letters (a-z) or must be null', $exception->getFullMessage());
        self::assertSame(
            ['nullOrAlpha' => '1234 must consist only of letters (a-z) or must be null'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_wrapper_is_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::nullOr(v::alpha()))->assert('alpha'));

        self::assertSame('"alpha" must not consist only of letters (a-z) and must not be null', $exception->getMessage());
        self::assertSame(
            '- "alpha" must not consist only of letters (a-z) and must not be null',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notNullOrAlpha' => '"alpha" must not consist only of letters (a-z) and must not be null'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_wrapped_validator_is_inverted(): void
    {
        $exception = self::catch(fn() => v::nullOr(v::not(v::alpha()))->assert('alpha'));

        self::assertSame('"alpha" must not consist only of letters (a-z) or must be null', $exception->getMessage());
        self::assertSame('- "alpha" must not consist only of letters (a-z) or must be null', $exception->getFullMessage());
        self::assertSame(
            ['nullOrNotAlpha' => '"alpha" must not consist only of letters (a-z) or must be null'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_null_is_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::nullOr(v::alpha()))->assert(null));

        self::assertSame('`null` must not consist only of letters (a-z) and must not be null', $exception->getMessage());
        self::assertSame(
            '- `null` must not consist only of letters (a-z) and must not be null',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notNullOrAlpha' => '`null` must not consist only of letters (a-z) and must not be null'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_null_is_inverted_with_wrapped_name(): void
    {
        $exception = self::catch(fn() => v::not(v::nullOr(v::named('Wrapped', v::alpha())))->assert(null));

        self::assertSame('Wrapped must not consist only of letters (a-z) and must not be null', $exception->getMessage());
        self::assertSame(
            '- Wrapped must not consist only of letters (a-z) and must not be null',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notNullOrAlpha' => 'Wrapped must not consist only of letters (a-z) and must not be null'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_null_is_inverted_with_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::not(v::named('Wrapper', v::nullOr(v::alpha())))->assert(null));

        self::assertSame('Wrapper must not consist only of letters (a-z) and must not be null', $exception->getMessage());
        self::assertSame(
            '- Wrapper must not consist only of letters (a-z) and must not be null',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notNullOrAlpha' => 'Wrapper must not consist only of letters (a-z) and must not be null'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_null_is_inverted_with_not_name(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::nullOr(v::alpha())))->assert(null));

        self::assertSame('Not must not consist only of letters (a-z) and must not be null', $exception->getMessage());
        self::assertSame('- Not must not consist only of letters (a-z) and must not be null', $exception->getFullMessage());
        self::assertSame(
            ['notNullOrAlpha' => 'Not must not consist only of letters (a-z) and must not be null'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_template(): void
    {
        $exception = self::catch(fn() => v::nullOr(v::alpha())->assert(123, 'Nine nimble numismatists near Naples'));

        self::assertSame('Nine nimble numismatists near Naples', $exception->getMessage());
        self::assertSame('- Nine nimble numismatists near Naples', $exception->getFullMessage());
        self::assertSame(['nullOrAlpha' => 'Nine nimble numismatists near Naples'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_array_template(): void
    {
        $exception = self::catch(
            fn() => v::nullOr(v::alpha())->assert(123, ['nullOrAlpha' => 'Next to nifty null notations']),
        );

        self::assertSame('Next to nifty null notations', $exception->getMessage());
        self::assertSame('- Next to nifty null notations', $exception->getFullMessage());
        self::assertSame(['nullOrAlpha' => 'Next to nifty null notations'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_null_is_inverted_with_template(): void
    {
        $exception = self::catch(
            fn() => v::not(v::nullOr(v::alpha()))->assert(null, ['notNullOrAlpha' => 'Next to nifty null notations']),
        );

        self::assertSame('Next to nifty null notations', $exception->getMessage());
        self::assertSame('- Next to nifty null notations', $exception->getFullMessage());
        self::assertSame(['notNullOrAlpha' => 'Next to nifty null notations'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_without_adjacent_result(): void
    {
        $exception = self::catch(fn() => v::nullOr(v::alpha()->stringType())->assert(1234));

        self::assertSame('1234 must consist only of letters (a-z) or must be null', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 1234 must pass all the rules
              - 1234 must consist only of letters (a-z) or must be null
              - 1234 must be a string or must be null
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '1234 must pass all the rules',
                'nullOrAlpha' => '1234 must consist only of letters (a-z) or must be null',
                'nullOrStringType' => '1234 must be a string or must be null',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_without_adjacent_result_with_templates(): void
    {
        $exception = self::catch(fn() => v::nullOr(v::alpha()->stringType())->assert(1234, [
            'nullOrAlpha' => 'Should be nul or alpha',
            'nullOrStringType' => 'Should be nul or string type',
        ]));

        self::assertSame('Should be nul or alpha', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 1234 must pass all the rules
              - Should be nul or alpha
              - Should be nul or string type
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '1234 must pass all the rules',
                'nullOrAlpha' => 'Should be nul or alpha',
                'nullOrStringType' => 'Should be nul or string type',
            ],
            $exception->getMessages(),
        );
    }
}
