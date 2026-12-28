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

final class PhoneTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::phone()->assert('123'));

        self::assertSame('"123" must be a phone number', $exception->getMessage());
        self::assertSame('- "123" must be a phone number', $exception->getFullMessage());
        self::assertSame(['phone' => '"123" must be a phone number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_country_is_specific(): void
    {
        $exception = self::catch(fn() => v::phone('BR')->assert('+1 650 253 00 00'));

        self::assertSame('"+1 650 253 00 00" must be a phone number for country Brazil', $exception->getMessage());
        self::assertSame(
            '- "+1 650 253 00 00" must be a phone number for country Brazil',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['phone' => '"+1 650 253 00 00" must be a phone number for country Brazil'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::phone())->assert('+55 11 91111 1111'));

        self::assertSame('"+55 11 91111 1111" must not be a phone number', $exception->getMessage());
        self::assertSame('- "+55 11 91111 1111" must not be a phone number', $exception->getFullMessage());
        self::assertSame(['notPhone' => '"+55 11 91111 1111" must not be a phone number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_name_is_used(): void
    {
        $exception = self::catch(fn() => v::named('Phone', v::phone())->assert('123'));

        self::assertSame('Phone must be a phone number', $exception->getMessage());
        self::assertSame('- Phone must be a phone number', $exception->getFullMessage());
        self::assertSame(['phone' => 'Phone must be a phone number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_country_is_specific_with_a_name(): void
    {
        $exception = self::catch(fn() => v::named('Phone', v::phone('US'))->assert('123'));

        self::assertSame('Phone must be a phone number for country United States', $exception->getMessage());
        self::assertSame('- Phone must be a phone number for country United States', $exception->getFullMessage());
        self::assertSame(
            ['phone' => 'Phone must be a phone number for country United States'],
            $exception->getMessages(),
        );
    }
}
