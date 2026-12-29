<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Id;
use Respect\Validation\Test\Stubs\WithIdentifiedAttributes;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class IdentifiedTest extends TestCase
{
    #[Test]
    public function should_replace_the_id_of_the_wrapped_validator(): void
    {
        $exception = self::catch(fn() => v::identified('username', v::email())->assert('not an email'));

        self::assertSame('"not an email" must be an email address', $exception->getMessage());
        self::assertSame('- "not an email" must be an email address', $exception->getFullMessage());
        self::assertSame(['username' => '"not an email" must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_accept_an_id_instance(): void
    {
        $exception = self::catch(fn() => v::identified(new Id('username'), v::email())->assert('not an email'));

        self::assertSame('"not an email" must be an email address', $exception->getMessage());
        self::assertSame(['username' => '"not an email" must be an email address'], $exception->getMessages());
    }

    #[Test]
    public function should_prefix_the_custom_id_when_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::identified('username', v::intType()))->assert(12));

        self::assertSame('12 must not be an integer', $exception->getMessage());
        self::assertSame('- 12 must not be an integer', $exception->getFullMessage());
        self::assertSame(['notUsername' => '12 must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_supersede_the_not_prefix_when_wrapping_not(): void
    {
        $exception = self::catch(fn() => v::identified('evenNumber', v::not(v::intType()))->assert(12));

        self::assertSame('12 must not be an integer', $exception->getMessage());
        self::assertSame('- 12 must not be an integer', $exception->getFullMessage());
        self::assertSame(['evenNumber' => '12 must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_prefix_the_custom_id_when_used_within_null_or(): void
    {
        $exception = self::catch(fn() => v::nullOr(v::identified('username', v::stringType()))->assert(12));

        self::assertSame('12 must be a string or must be null', $exception->getMessage());
        self::assertSame(['nullOrUsername' => '12 must be a string or must be null'], $exception->getMessages());
    }

    #[Test]
    public function should_supersede_the_inner_id_when_wrapping_another_identified(): void
    {
        $exception = self::catch(fn() => v::identified('outer', v::identified('inner', v::stringType()))->assert(12));

        self::assertSame('12 must be a string', $exception->getMessage());
        self::assertSame('- 12 must be a string', $exception->getFullMessage());
        self::assertSame(['outer' => '12 must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_not_supersede_the_path_when_used_within_key(): void
    {
        $exception = self::catch(fn() => v::key('email', v::identified('username', v::stringType()))->assert(['email' => 12]));

        self::assertSame('`.email` must be a string', $exception->getMessage());
        self::assertSame('- `.email` must be a string', $exception->getFullMessage());
        self::assertSame(['email' => '`.email` must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_not_supersede_the_path_when_wrapping_a_key(): void
    {
        $exception = self::catch(fn() => v::identified('user', v::key('email', v::stringType()))->assert(['email' => 12]));

        self::assertSame('`.email` must be a string', $exception->getMessage());
        self::assertSame('- `.email` must be a string', $exception->getFullMessage());
        self::assertSame(['email' => '`.email` must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_not_supersede_the_path_when_used_within_property(): void
    {
        $exception = self::catch(
            fn() => v::property('email', v::identified('username', v::stringType()))->assert((object) ['email' => 12]),
        );

        self::assertSame('`.email` must be a string', $exception->getMessage());
        self::assertSame('- `.email` must be a string', $exception->getFullMessage());
        self::assertSame(['email' => '`.email` must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_not_supersede_the_path_when_wrapping_a_property(): void
    {
        $exception = self::catch(
            fn() => v::identified('user', v::property('email', v::stringType()))->assert((object) ['email' => 12]),
        );

        self::assertSame('`.email` must be a string', $exception->getMessage());
        self::assertSame('- `.email` must be a string', $exception->getFullMessage());
        self::assertSame(['email' => '`.email` must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_not_apply_the_custom_id_when_the_wrapped_validator_never_evaluated(): void
    {
        $exception = self::catch(fn() => v::key('email', v::identified('username', v::stringType()))->assert([]));

        self::assertSame('`.email` must be present', $exception->getMessage());
        self::assertSame(['email' => '`.email` must be present'], $exception->getMessages());
        self::assertNull(v::key('email', v::identified('username', v::stringType()))->validate([])->findById('username'));
    }

    #[Test]
    public function should_keep_the_ids_of_the_children_when_wrapping_multiple_validators(): void
    {
        $exception = self::catch(fn() => v::identified('user', v::init()->stringType()->email())->assert(123));

        self::assertSame('123 must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 123 must pass all the rules
              - 123 must be a string
              - 123 must be an email address
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '123 must pass all the rules',
                'stringType' => '123 must be a string',
                'email' => '123 must be an email address',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_target_templates_by_the_custom_id(): void
    {
        $exception = self::catch(
            fn() => v::identified('username', v::email())->assert(
                'not an email',
                ['username' => '{{subject}} is not a valid email address, sorry'],
            ),
        );

        self::assertSame('"not an email" is not a valid email address, sorry', $exception->getMessage());
        self::assertSame('- "not an email" is not a valid email address, sorry', $exception->getFullMessage());
        self::assertSame(
            ['username' => '"not an email" is not a valid email address, sorry'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_not_target_templates_by_the_id_of_the_wrapped_validator(): void
    {
        $exception = self::catch(
            fn() => v::identified('username', v::email())->assert(
                'not an email',
                ['email' => '{{subject}} is not a valid email address, sorry'],
            ),
        );

        self::assertSame('"not an email" must be an email address', $exception->getMessage());
    }

    #[Test]
    public function should_find_results_by_the_custom_id(): void
    {
        $query = v::identified('username', v::email())->validate('not an email');

        self::assertSame('"not an email" must be an email address', $query->findById('username')?->getMessage());
        self::assertNull($query->findById('email'));
    }

    #[Test]
    public function should_find_results_by_the_custom_id_when_used_within_key(): void
    {
        $query = v::key('email', v::identified('username', v::stringType()))->validate(['email' => 12]);

        self::assertSame('`.email` must be a string', $query->findById('username')?->getMessage());
        self::assertNull($query->findById('stringType'));
    }

    #[Test]
    public function should_keep_the_custom_id_of_property_validators_when_validating_attributes(): void
    {
        $input = new WithIdentifiedAttributes('not an email', 'not an integer');

        $query = v::attributes()->validate($input);

        self::assertSame('`.email` must be an email address', $query->findById('userEmail')?->getMessage());
    }

    #[Test]
    public function should_target_templates_by_the_custom_id_when_validating_attributes(): void
    {
        $input = new WithIdentifiedAttributes('not an email', 'not an integer');

        $exception = self::catch(
            fn() => v::attributes()->assert(
                $input,
                ['userEmail' => '{{subject}} is not a valid email address, sorry'],
            ),
        );

        self::assertSame('`.email` is not a valid email address, sorry', $exception->getMessage());
        self::assertSame(
            '`.email` is not a valid email address, sorry',
            $exception->getMessages()['email'],
        );
        self::assertSame('`.age` must be an integer', $exception->getMessages()['age']);
    }
}
