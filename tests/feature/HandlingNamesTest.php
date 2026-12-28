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

final class HandlingNamesTest extends TestCase
{
    #[Test]
    public function should_display_the_name_when_a_result_has_a_defined_name(): void
    {
        $input = ['email' => 'not an email'];

        self::assertSame(
            'Number must be an integer',
            self::catch(fn() => v::named('Number', v::intType())->assert($input))->getMessage(),
        );
    }

    #[Test]
    public function should_display_the_name_when_adjacent_results_are_defined(): void
    {
        $input = ['email' => 'not an email'];

        self::assertSame(
            'The length of Numbers must be greater than 2',
            self::catch(fn() => v::named('Numbers', v::length(v::greaterThan(2)))->assert($input))->getMessage(),
        );
    }

    #[Test]
    public function should_display_the_name_from_its_children_when_adjacent_children_results_are_defined(): void
    {
        $input = ['email' => 'not an email'];

        self::assertSame(
            'Numbers must be a positive number',
            self::catch(fn() => v::named('Numbers', v::positive()->intType()->greaterThan(5))->assert($input))->getMessage(),
        );
    }

    #[Test]
    public function should_not_overwrite_a_defined_name_with_another_name(): void
    {
        $input = ['email' => 'not an email'];

        self::assertSame(
            'Email must be an email address',
            self::catch(fn() => v::named('Foo', v::key('email', v::named('Email', v::email())))->assert($input))->getMessage(),
        );
    }

    #[Test]
    public function should_add_the_path_to_the_name_when_a_name_is_defined_for_a_result_with_a_path(): void
    {
        $input = ['email' => 'not an email'];

        self::assertSame(
            '`.email` (<- Email) must be an email address',
            self::catch(fn() => v::named('Email', v::key('email', v::email()))->assert($input))->getMessage(),
        );
    }

    #[Test]
    public function should_not_be_affected_by_a_path_when_a_result_has_a_defined_name(): void
    {
        $input = ['email' => 'not an email'];

        self::assertSame(
            'Email must be an email address',
            self::catch(fn() => v::key('email', v::named('Email', v::email()))->assert($input))->getMessage(),
        );
    }

    #[Test]
    public function should_display_the_path_when_no_name_is_defined_for_a_result_with_a_path(): void
    {
        $input = ['email' => 'not an email'];

        self::assertSame(
            '`.email` must be an email address',
            self::catch(fn() => v::key('email', v::email())->assert($input))->getMessage(),
        );
    }
}
