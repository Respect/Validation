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

final class UndefOrTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::undefOr(v::alpha())->assert(1234));

        self::assertSame('1234 must consist only of letters (a-z) or must be undefined', $exception->getMessage());
        self::assertSame(
            '- 1234 must consist only of letters (a-z) or must be undefined',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['undefOrAlpha' => '1234 must consist only of letters (a-z) or must be undefined'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_wrapper_is_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::undefOr(v::alpha()))->assert('alpha'));

        self::assertSame(
            '"alpha" must not consist only of letters (a-z) and must not be undefined',
            $exception->getMessage(),
        );
        self::assertSame(
            '- "alpha" must not consist only of letters (a-z) and must not be undefined',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notUndefOrAlpha' => '"alpha" must not consist only of letters (a-z) and must not be undefined'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_wrapped_validator_is_inverted(): void
    {
        $exception = self::catch(fn() => v::undefOr(v::not(v::alpha()))->assert('alpha'));

        self::assertSame(
            '"alpha" must not consist only of letters (a-z) or must be undefined',
            $exception->getMessage(),
        );
        self::assertSame(
            '- "alpha" must not consist only of letters (a-z) or must be undefined',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['undefOrNotAlpha' => '"alpha" must not consist only of letters (a-z) or must be undefined'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_undefined_value_is_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::undefOr(v::alpha()))->assert(null));

        self::assertSame(
            '`null` must not consist only of letters (a-z) and must not be undefined',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `null` must not consist only of letters (a-z) and must not be undefined',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notUndefOrAlpha' => '`null` must not consist only of letters (a-z) and must not be undefined'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_inverted_undefined_value_has_a_wrapped_name(): void
    {
        $exception = self::catch(fn() => v::not(v::undefOr(v::named('Wrapped', v::alpha())))->assert(null));

        self::assertSame(
            'Wrapped must not consist only of letters (a-z) and must not be undefined',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Wrapped must not consist only of letters (a-z) and must not be undefined',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notUndefOrAlpha' => 'Wrapped must not consist only of letters (a-z) and must not be undefined'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_inverted_undefined_value_has_a_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::not(v::named('Wrapper', v::undefOr(v::alpha())))->assert(null));

        self::assertSame(
            'Wrapper must not consist only of letters (a-z) and must not be undefined',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Wrapper must not consist only of letters (a-z) and must not be undefined',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notUndefOrAlpha' => 'Wrapper must not consist only of letters (a-z) and must not be undefined'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_inverted_undefined_value_has_a_not_name(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::undefOr(v::alpha())))->assert(null));

        self::assertSame(
            'Not must not consist only of letters (a-z) and must not be undefined',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Not must not consist only of letters (a-z) and must not be undefined',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notUndefOrAlpha' => 'Not must not consist only of letters (a-z) and must not be undefined'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_template(): void
    {
        $exception = self::catch(fn() => v::undefOr(v::alpha())->assert(123, 'Underneath the undulating umbrella'));

        self::assertSame('Underneath the undulating umbrella', $exception->getMessage());
        self::assertSame('- Underneath the undulating umbrella', $exception->getFullMessage());
        self::assertSame(
            ['undefOrAlpha' => 'Underneath the undulating umbrella'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_array_template(): void
    {
        $exception = self::catch(
            fn() => v::undefOr(v::alpha())->assert(123, ['undefOrAlpha' => 'Undefined number of unique unicorns']),
        );

        self::assertSame('Undefined number of unique unicorns', $exception->getMessage());
        self::assertSame('- Undefined number of unique unicorns', $exception->getFullMessage());
        self::assertSame(
            ['undefOrAlpha' => 'Undefined number of unique unicorns'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_template_when_undefined_value_is_inverted(): void
    {
        $exception = self::catch(
            fn() => v::not(v::undefOr(v::alpha()))->assert('', ['notUndefOrAlpha' => 'Should not be undefined or alpha']),
        );

        self::assertSame('Should not be undefined or alpha', $exception->getMessage());
        self::assertSame('- Should not be undefined or alpha', $exception->getFullMessage());
        self::assertSame(
            ['notUndefOrAlpha' => 'Should not be undefined or alpha'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_without_adjacent_result(): void
    {
        $exception = self::catch(fn() => v::undefOr(v::alpha()->stringType())->assert(1234));

        self::assertSame('1234 must consist only of letters (a-z) or must be undefined', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 1234 must pass all the rules
              - 1234 must consist only of letters (a-z) or must be undefined
              - 1234 must be a string or must be undefined
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '1234 must pass all the rules',
                'undefOrAlpha' => '1234 must consist only of letters (a-z) or must be undefined',
                'undefOrStringType' => '1234 must be a string or must be undefined',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_without_adjacent_result_with_templates(): void
    {
        $exception = self::catch(
            fn() => v::undefOr(v::alpha()->stringType())->assert(1234, [
                'undefOrAlpha' => 'Should be nul or alpha',
                'undefOrStringType' => 'Should be nul or string type',
            ]),
        );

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
                'undefOrAlpha' => 'Should be nul or alpha',
                'undefOrStringType' => 'Should be nul or string type',
            ],
            $exception->getMessages(),
        );
    }
}
