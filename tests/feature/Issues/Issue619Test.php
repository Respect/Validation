<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Issues;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use stdClass;

final class Issue619Test extends TestCase
{
    #[Test]
    public function should_render_the_custom_template_when_the_instance_rule_fails(): void
    {
        $exception = self::catch(fn() => v::templated('invalid object', v::instance(stdClass::class))->assert('test'));

        self::assertSame('invalid object', $exception->getMessage());
        self::assertSame('- invalid object', $exception->getFullMessage());
        self::assertSame(['instance' => 'invalid object'], $exception->getMessages());
    }
}
