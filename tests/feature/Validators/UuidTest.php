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

final class UuidTest extends TestCase
{
    #[Test]
    public function should_render_message_when_uuid_is_invalid(): void
    {
        self::assertSame(
            '"g71a18f4-3a13-11e7-a919-92ebcb67fe33" must be a UUID',
            self::catch(fn() => v::uuid()->assert('g71a18f4-3a13-11e7-a919-92ebcb67fe33'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_uuid_v1_is_invalid(): void
    {
        self::assertSame(
            '"e0b5ffb9-9caf-2a34-9673-8fc91db78be6" must be a UUID v1',
            self::catch(fn() => v::uuid(1)->assert('e0b5ffb9-9caf-2a34-9673-8fc91db78be6'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_uuid_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"fb3a7909-8034-59f5-8f38-21adbc168db7" must not be a UUID',
            self::catch(fn() => v::not(v::uuid())->assert('fb3a7909-8034-59f5-8f38-21adbc168db7'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_uuid_v3_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"11a38b9a-b3da-360f-9353-a5a725514269" must not be a UUID v3',
            self::catch(fn() => v::not(v::uuid(3))->assert('11a38b9a-b3da-360f-9353-a5a725514269'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_uuid_is_invalid(): void
    {
        self::assertSame(
            '- "g71a18f4-3a13-11e7-a919-92ebcb67fe33" must be a UUID',
            self::catch(fn() => v::uuid()->assert('g71a18f4-3a13-11e7-a919-92ebcb67fe33'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_uuid_v4_is_invalid(): void
    {
        self::assertSame(
            '- "a71a18f4-3a13-11e7-a919-92ebcb67fe33" must be a UUID v4',
            self::catch(fn() => v::uuid(4)->assert('a71a18f4-3a13-11e7-a919-92ebcb67fe33'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_uuid_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "e0b5ffb9-9caf-4a34-9673-8fc91db78be6" must not be a UUID',
            self::catch(fn() => v::not(v::uuid())->assert('e0b5ffb9-9caf-4a34-9673-8fc91db78be6'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_uuid_v5_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "c4a760a8-dbcf-5254-a0d9-6a4474bd1b62" must not be a UUID v5',
            self::catch(fn() => v::not(v::uuid(5))->assert('c4a760a8-dbcf-5254-a0d9-6a4474bd1b62'))->getFullMessage(),
        );
    }
}
