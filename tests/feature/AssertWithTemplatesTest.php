<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class AssertWithTemplatesTest extends TestCase
{
    #[Test]
    public function should_render_template_as_a_string_in_the_chain(): void
    {
        $exception = self::catch(fn() => v::templated('My string template in the chain', v::alwaysInvalid())->assert(1));

        self::assertSame('My string template in the chain', $exception->getMessage());
        self::assertSame('- My string template in the chain', $exception->getFullMessage());
        self::assertSame(['alwaysInvalid' => 'My string template in the chain'], $exception->getMessages());
    }

    #[Test]
    public function should_render_template_as_an_array_in_the_chain(): void
    {
        $exception = self::catch(fn() => v::alwaysInvalid()->assert(1, ['alwaysInvalid' => 'My array template in the chain']));

        self::assertSame('My array template in the chain', $exception->getMessage());
        self::assertSame('- My array template in the chain', $exception->getFullMessage());
        self::assertSame(['alwaysInvalid' => 'My array template in the chain'], $exception->getMessages());
    }

    #[Test]
    public function should_render_runtime_template_as_string(): void
    {
        $exception = self::catch(fn() => v::alwaysInvalid()->assert(1, 'My runtime template as string'));

        self::assertSame('My runtime template as string', $exception->getMessage());
        self::assertSame('- My runtime template as string', $exception->getFullMessage());
        self::assertSame(['alwaysInvalid' => 'My runtime template as string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_runtime_template_as_an_array(): void
    {
        $exception = self::catch(fn() => v::alwaysInvalid()->assert(1, ['alwaysInvalid' => 'My runtime template an array']));

        self::assertSame('My runtime template an array', $exception->getMessage());
        self::assertSame('- My runtime template an array', $exception->getFullMessage());
        self::assertSame(['alwaysInvalid' => 'My runtime template an array'], $exception->getMessages());
    }
}
