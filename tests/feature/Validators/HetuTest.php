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

final class HetuTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_hetu_is_invalid(): void
    {
        $exception = self::catch(fn() => v::hetu()->assert('010106A901O'));

        self::assertSame('"010106A901O" must be a Finnish personal identity code', $exception->getMessage());
        self::assertSame('- "010106A901O" must be a Finnish personal identity code', $exception->getFullMessage());
        self::assertSame(['hetu' => '"010106A901O" must be a Finnish personal identity code'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_hetu_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::hetu())->assert('010106A9012'));

        self::assertSame('"010106A9012" must not be a Finnish personal identity code', $exception->getMessage());
        self::assertSame('- "010106A9012" must not be a Finnish personal identity code', $exception->getFullMessage());
        self::assertSame(['notHetu' => '"010106A9012" must not be a Finnish personal identity code'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_hetu_is_invalid_with_template(): void
    {
        $exception = self::catch(fn() => v::hetu()->assert('010106A901O', 'That is not a HETU'));

        self::assertSame('That is not a HETU', $exception->getMessage());
        self::assertSame('- That is not a HETU', $exception->getFullMessage());
        self::assertSame(['hetu' => 'That is not a HETU'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_hetu_is_invalid_with_name(): void
    {
        $exception = self::catch(fn() => v::named('Hetu', v::hetu())->assert('010106A901O'));

        self::assertSame('Hetu must be a Finnish personal identity code', $exception->getMessage());
        self::assertSame('- Hetu must be a Finnish personal identity code', $exception->getFullMessage());
        self::assertSame(['hetu' => 'Hetu must be a Finnish personal identity code'], $exception->getMessages());
    }
}
