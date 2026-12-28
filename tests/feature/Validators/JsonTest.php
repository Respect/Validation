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
use stdClass;

final class JsonTest extends TestCase
{
    #[Test]
    public function should_render_message_when_json_is_invalid(): void
    {
        self::assertSame(
            '`false` must be a JSON string',
            self::catch(fn() => v::json()->assert(false))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_json_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"{\"foo\": \"bar\", \"number\":1}" must not be a JSON string',
            self::catch(fn() => v::not(v::json())->assert('{"foo": "bar", "number":1}'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_json_is_invalid(): void
    {
        self::assertSame(
            '- `stdClass {}` must be a JSON string',
            self::catch(fn() => v::json()->assert(new stdClass()))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_json_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "{}" must not be a JSON string',
            self::catch(fn() => v::not(v::json())->assert('{}'))->getFullMessage(),
        );
    }
}
