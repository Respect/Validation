<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\ComponentException;
use Respect\Validation\Test\Stubs\WithNotBlank;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use Respect\Validation\Validators\Blank;
use Respect\Validation\Validators\Not;
use Respect\Validation\Validators\NotBlank;

final class NotBlankTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_not_blank_is_invalid(): void
    {
        $exception = self::catch(fn() => v::notBlank()->assert(''));

        self::assertSame('"" must not be blank', $exception->getMessage());
        self::assertSame('- "" must not be blank', $exception->getFullMessage());
        self::assertSame(['notBlank' => '"" must not be blank'], $exception->getMessages());
    }

    #[Test]
    public function should_reject_values_that_blank_accepts(): void
    {
        $notBlank = v::notBlank();

        self::assertInvalidInput($notBlank, null);
        self::assertInvalidInput($notBlank, '');
        self::assertInvalidInput($notBlank, ' ');
        self::assertInvalidInput($notBlank, 0);
        self::assertInvalidInput($notBlank, '0');
        self::assertInvalidInput($notBlank, false);
        self::assertInvalidInput($notBlank, []);
    }

    #[Test]
    public function should_accept_values_that_blank_rejects(): void
    {
        $notBlank = v::notBlank();

        self::assertValidInput($notBlank, 'foo');
        self::assertValidInput($notBlank, 42);
        self::assertValidInput($notBlank, -1);
        self::assertValidInput($notBlank, ['foo']);
    }

    #[Test]
    public function should_evaluate_the_same_way_as_the_composition_it_names(): void
    {
        $composition = new Not(new Blank());
        $notBlank = new NotBlank();

        self::assertEquals($composition->evaluate('foo'), $notBlank->evaluate('foo'));
        self::assertEquals($composition->evaluate(''), $notBlank->evaluate(''));
    }

    #[Test]
    public function should_keep_the_id_and_mode_from_the_composition(): void
    {
        $result = (new NotBlank())->evaluate('');

        self::assertSame('notBlank', $result->id->value);
        self::assertTrue($result->hasInvertedMode);
    }

    #[Test]
    public function should_render_all_messages_when_a_required_property_is_blank(): void
    {
        $exception = self::catch(fn() => v::attributes()->assert(new WithNotBlank('')));

        self::assertSame('`.username` must not be blank', $exception->getMessage());
        self::assertSame('- `.username` must not be blank', $exception->getFullMessage());
        self::assertSame(['username' => '`.username` must not be blank'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_nullable_property_is_blank(): void
    {
        $exception = self::catch(fn() => v::attributes()->assert(new WithNotBlank('henrique', '')));

        self::assertSame('`.nickname` must not be blank or must be null', $exception->getMessage());
        self::assertSame('- `.nickname` must not be blank or must be null', $exception->getFullMessage());
        self::assertSame(['nickname' => '`.nickname` must not be blank or must be null'], $exception->getMessages());
    }

    #[Test]
    public function should_allow_a_nullable_property_to_be_null(): void
    {
        self::assertTrue(v::attributes()->isValid(new WithNotBlank('henrique')));
    }

    #[Test]
    public function should_not_resolve_when_prefixed_by_not(): void
    {
        $exception = self::catch(
            // @phpstan-ignore-next-line
            fn() => v::notNotBlank(),
            ComponentException::class,
        );

        self::assertSame('"notNotBlank" is not a valid rule name', $exception->getMessage());
    }
}
