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

final class ShortCircuitTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::alwaysValid(), v::trueVal())->assert(false));

        self::assertSame('`false` must evaluate to `true`', $exception->getMessage());
        self::assertSame('- `false` must evaluate to `true`', $exception->getFullMessage());
        self::assertSame(['trueVal' => '`false` must evaluate to `true`'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_rule_is_recursive(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::each(v::intType()))->assert([1, 2, '3', 4]));

        self::assertSame('`.2` must be an integer', $exception->getMessage());
        self::assertSame('- `.2` must be an integer', $exception->getFullMessage());
        self::assertSame([2 => '`.2` must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::shortCircuit(v::alwaysValid(), v::trueVal()))->assert(true));

        self::assertSame('`true` must not evaluate to `true`', $exception->getMessage());
        self::assertSame('- `true` must not evaluate to `true`', $exception->getFullMessage());
        self::assertSame(['notTrueVal' => '`true` must not evaluate to `true`'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_failing_rule_is_inverted(): void
    {
        $exception = self::catch(fn() => v::shortCircuit(v::alwaysValid(), v::not(v::trueVal()))->assert(true));

        self::assertSame('`true` must not evaluate to `true`', $exception->getMessage());
        self::assertSame('- `true` must not evaluate to `true`', $exception->getFullMessage());
        self::assertSame(['notTrueVal' => '`true` must not evaluate to `true`'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::shortCircuit(v::alwaysValid(), v::named('Wrapped', v::trueVal())))->assert(false),
        );

        self::assertSame('Wrapped must evaluate to `true`', $exception->getMessage());
        self::assertSame('- Wrapped must evaluate to `true`', $exception->getFullMessage());
        self::assertSame(['trueVal' => 'Wrapped must evaluate to `true`'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::shortCircuit(v::alwaysValid(), v::trueVal()))->assert(false),
        );

        self::assertSame('Wrapper must evaluate to `true`', $exception->getMessage());
        self::assertSame('- Wrapper must evaluate to `true`', $exception->getFullMessage());
        self::assertSame(['trueVal' => 'Wrapper must evaluate to `true`'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_the_name_set_in_the_wrapped_rule_of_an_inverted_failing_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::shortCircuit(v::alwaysValid(), v::named('Not', v::not(v::named('Wrapped', v::trueVal())))))->assert(true),
        );

        self::assertSame('Wrapped must not evaluate to `true`', $exception->getMessage());
        self::assertSame('- Wrapped must not evaluate to `true`', $exception->getFullMessage());
        self::assertSame(['notTrueVal' => 'Wrapped must not evaluate to `true`'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_the_name_set_in_an_inverted_failing_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::shortCircuit(v::alwaysValid(), v::named('Not', v::not(v::trueVal()))))->assert(true),
        );

        self::assertSame('Not must not evaluate to `true`', $exception->getMessage());
        self::assertSame('- Not must not evaluate to `true`', $exception->getFullMessage());
        self::assertSame(['notTrueVal' => 'Not must not evaluate to `true`'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_the_name_set_in_the_short_circuit_with_an_inverted_failing_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::shortCircuit(v::alwaysValid(), v::not(v::trueVal())))->assert(true),
        );

        self::assertSame('Wrapper must not evaluate to `true`', $exception->getMessage());
        self::assertSame('- Wrapper must not evaluate to `true`', $exception->getFullMessage());
        self::assertSame(['notTrueVal' => 'Wrapper must not evaluate to `true`'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_template(): void
    {
        $exception = self::catch(
            fn() => v::templated('ShortCircuit cool cats cunningly continuous cookies', v::shortCircuit(v::alwaysValid(), v::trueVal()))->assert(false),
        );

        self::assertSame('ShortCircuit cool cats cunningly continuous cookies', $exception->getMessage());
        self::assertSame('- ShortCircuit cool cats cunningly continuous cookies', $exception->getFullMessage());
        self::assertSame(
            ['trueVal' => 'ShortCircuit cool cats cunningly continuous cookies'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_multiple_templates(): void
    {
        $exception = self::catch(
            fn() => v::shortCircuit(v::alwaysValid(), v::trueVal())->assert(false, ['trueVal' => 'Clever clowns craft shortCircuit clever clocks']),
        );

        self::assertSame('Clever clowns craft shortCircuit clever clocks', $exception->getMessage());
        self::assertSame('- Clever clowns craft shortCircuit clever clocks', $exception->getFullMessage());
        self::assertSame(
            ['trueVal' => 'Clever clowns craft shortCircuit clever clocks'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_in_a_real_example(): void
    {
        $validator = v::shortCircuit(
            v::key('countyCode', v::countryCode()),
            v::factory(
                fn($input) => v::key('subdivisionCode', v::subdivisionCode($input['countyCode'])),
            ),
        );

        $exception = self::catch(fn() => $validator->assert(['countyCode' => 'BR', 'subdivisionCode' => 'CA']));

        self::assertSame('`.subdivisionCode` must be a subdivision code of Brazil', $exception->getMessage());
        self::assertSame('- `.subdivisionCode` must be a subdivision code of Brazil', $exception->getFullMessage());
        self::assertSame(
            ['subdivisionCode' => '`.subdivisionCode` must be a subdivision code of Brazil'],
            $exception->getMessages(),
        );
    }
}
