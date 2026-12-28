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

final class TemplatedTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::templated('Template in "Templated"', v::stringType())->assert(12));

        self::assertSame('Template in "Templated"', $exception->getMessage());
        self::assertSame('- Template in "Templated"', $exception->getFullMessage());
        self::assertSame(['stringType' => 'Template in "Templated"'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_parameters(): void
    {
        $exception = self::catch(
            fn() => v::templated('Template in {{source}}', v::stringType(), ['source' => 'Templated'])->assert(12),
        );

        self::assertSame('Template in "Templated"', $exception->getMessage());
        self::assertSame('- Template in "Templated"', $exception->getFullMessage());
        self::assertSame(['stringType' => 'Template in "Templated"'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::templated('Template in "Templated"', v::intType()))->assert(12));

        self::assertSame('Template in "Templated"', $exception->getMessage());
        self::assertSame('- Template in "Templated"', $exception->getFullMessage());
        self::assertSame(['notIntType' => 'Template in "Templated"'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_template_is_passed_to_assert(): void
    {
        $exception = self::catch(
            fn() => v::templated('Template in "Templated"', v::stringType())->assert(10, 'Template in "Validator::assert"'),
        );

        self::assertSame('Template in "Validator::assert"', $exception->getMessage());
        self::assertSame('- Template in "Validator::assert"', $exception->getFullMessage());
        self::assertSame(['stringType' => 'Template in "Validator::assert"'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_bound(): void
    {
        $exception = self::catch(fn() => v::templated('Template in "Templated"', v::attributes())->assert(null));

        self::assertSame('Template in "Templated"', $exception->getMessage());
        self::assertSame('- Template in "Templated"', $exception->getFullMessage());
        self::assertSame(['attributes' => 'Template in "Templated"'], $exception->getMessages());
    }
}
