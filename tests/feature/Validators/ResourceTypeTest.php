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

use function tmpfile;

final class ResourceTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_resource_type_is_invalid(): void
    {
        self::assertSame(
            '"test" must be an internal resource',
            self::catch(fn() => v::resourceType()->assert('test'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_resource_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`resource <stream>` must not be an internal resource',
            self::catch(fn() => v::not(v::resourceType())->assert(tmpfile()))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_resource_type_is_invalid(): void
    {
        self::assertSame(
            '- `[]` must be an internal resource',
            self::catch(fn() => v::resourceType()->assert([]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_resource_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `resource <stream>` must not be an internal resource',
            self::catch(fn() => v::not(v::resourceType())->assert(tmpfile()))->getFullMessage(),
        );
    }
}
