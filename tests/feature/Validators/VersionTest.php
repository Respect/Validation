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

final class VersionTest extends TestCase
{
    #[Test]
    public function should_render_message_when_version_is_invalid(): void
    {
        self::assertSame(
            '"1.3.7--" must be a version number',
            self::catch(fn() => v::version()->assert('1.3.7--'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_version_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"1.0.0-alpha" must not be a version number',
            self::catch(fn() => v::not(v::version())->assert('1.0.0-alpha'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_version_is_invalid(): void
    {
        self::assertSame(
            '- "1.2.3.4-beta" must be a version number',
            self::catch(fn() => v::version()->assert('1.2.3.4-beta'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_version_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "1.3.7-rc.1" must not be a version number',
            self::catch(fn() => v::not(v::version())->assert('1.3.7-rc.1'))->getFullMessage(),
        );
    }
}
