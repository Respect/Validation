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

final class SetTemplateWithMultipleValidatorsShouldUseTemplateAsFullMessageHeaderTest extends TestCase
{
    #[Test]
    public function should_use_the_template_as_the_full_message_header_when_multiple_validators_fail(): void
    {
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "something" is not tasty
              - "something" must be between 1 and 2
            FULL_MESSAGE,
            self::catch(fn() => v::templated('{{subject}} is not tasty', v::satisfies('is_string')->between(1, 2))->assert('something'))->getFullMessage(),
        );
    }
}
