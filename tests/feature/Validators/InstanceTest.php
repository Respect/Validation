<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use ArrayIterator;
use ArrayObject;
use DateTime;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use stdClass;
use Traversable;

final class InstanceTest extends TestCase
{
    #[Test]
    public function should_render_message_when_instance_is_invalid(): void
    {
        self::assertSame(
            '"" must be an instance of `DateTime`',
            self::catch(fn() => v::instance(DateTime::class)->assert(''))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_instance_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`ArrayObject { getArrayCopy() => [] }` must not be an instance of `Traversable`',
            self::catch(fn() => v::not(v::instance(Traversable::class))->assert(new ArrayObject()))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_instance_is_invalid(): void
    {
        self::assertSame(
            '- `stdClass {}` must be an instance of `ArrayIterator`',
            self::catch(fn() => v::instance(ArrayIterator::class)->assert(new stdClass()))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_instance_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `stdClass {}` must not be an instance of `stdClass`',
            self::catch(fn() => v::not(v::instance(stdClass::class))->assert(new stdClass()))->getFullMessage(),
        );
    }
}
