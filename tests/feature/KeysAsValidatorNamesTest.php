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

use function date_default_timezone_set;

final class KeysAsValidatorNamesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        date_default_timezone_set('UTC');
    }

    #[Test]
    public function should_render_full_message_when_keys_are_used_as_validator_names(): void
    {
        $validator = v::named('User Subscription Form', v::init()
            ->key('username', v::length(v::between(2, 32)))
            ->key('birthdate', v::dateTime()));

        self::assertSame(
            <<<'FULL_MESSAGE'
            - User Subscription Form must pass all the rules
              - The length of `.username` must be between 2 and 32
              - `.birthdate` must be a date/time
            FULL_MESSAGE,
            self::catch(fn() => $validator->assert(['username' => '0', 'birthdate' => 'Whatever']))->getFullMessage(),
        );
    }
}
