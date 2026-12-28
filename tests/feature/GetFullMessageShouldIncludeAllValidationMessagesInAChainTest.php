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

final class GetFullMessageShouldIncludeAllValidationMessagesInAChainTest extends TestCase
{
    #[Test]
    public function should_render_full_message_with_all_validation_messages_in_a_chain(): void
    {
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 0 must pass all the rules
              - 0 must be a string
              - 0 must be countable or a string
            FULL_MESSAGE,
            self::catch(fn() => ValidatorBuilder::stringType()->lengthBetween(2, 15)->assert(0))->getFullMessage(),
        );
    }
}
