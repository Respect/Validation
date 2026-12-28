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

final class GetMessagesShouldIncludeAllValidationMessagesInAChainTest extends TestCase
{
    #[Test]
    public function should_return_all_validation_messages_in_a_chain(): void
    {
        date_default_timezone_set('UTC');

        $validator = v::init()
            ->key('username', v::lengthBetween(2, 32))->key('birthdate', v::dateTime())
            ->key('password', v::notBlank())
            ->key('email', v::email());

        self::assertSame(
            [
                '__root__' => '`["username": "u", "birthdate": "Not a date", "password": ""]` must pass all the rules',
                'username' => 'The length of `.username` must be between 2 and 32',
                'birthdate' => '`.birthdate` must be a date/time',
                'password' => '`.password` must not be blank',
                'email' => '`.email` must be present',
            ],
            self::catch(fn() => $validator->assert(['username' => 'u', 'birthdate' => 'Not a date', 'password' => '']))->getMessages(),
        );
    }
}
