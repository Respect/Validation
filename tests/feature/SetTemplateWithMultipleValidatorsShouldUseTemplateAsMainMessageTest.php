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

final class SetTemplateWithMultipleValidatorsShouldUseTemplateAsMainMessageTest extends TestCase
{
    #[Test]
    public function should_use_template_as_main_message_with_multiple_validators(): void
    {
        self::assertSame(
            '"something" is not tasty',
            self::catch(fn() => v::templated('{{subject}} is not tasty', v::satisfies('is_int')->between(1, 2))->assert('something'))->getMessage(),
        );
    }
}
