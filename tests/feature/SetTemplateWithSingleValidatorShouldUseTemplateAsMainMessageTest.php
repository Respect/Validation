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
use Respect\Validation\ValidatorBuilder;

final class SetTemplateWithSingleValidatorShouldUseTemplateAsMainMessageTest extends TestCase
{
    #[Test]
    public function should_use_the_template_as_the_main_message_when_a_single_validator_fails(): void
    {
        self::assertSame(
            '"something" is not tasty',
            self::catch(fn() => ValidatorBuilder::templated('{{subject}} is not tasty', ValidatorBuilder::satisfies('is_int'))->assert('something'))->getMessage(),
        );
    }
}
