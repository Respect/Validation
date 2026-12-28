<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Transformers;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

use function date_default_timezone_set;

final class PrefixTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        date_default_timezone_set('UTC');
    }

    #[Test]
    public function should_render_all_messages_with_all_prefix(): void
    {
        $exception = self::catch(fn() => v::allStringType()->assert(['foo', 12, 'bar']));

        self::assertSame('Every item in `["foo", 12, "bar"]` must be a string', $exception->getMessage());
        self::assertSame('- Every item in `["foo", 12, "bar"]` must be a string', $exception->getFullMessage());
        self::assertSame(
            ['allStringType' => 'Every item in `["foo", 12, "bar"]` must be a string'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_key_prefix(): void
    {
        $exception = self::catch(fn() => v::keyEquals('foo', 12)->assert(['foo' => 10]));

        self::assertSame('`.foo` must be equal to 12', $exception->getMessage());
        self::assertSame('- `.foo` must be equal to 12', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be equal to 12'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_length_prefix(): void
    {
        $exception = self::catch(fn() => v::lengthGreaterThan(3)->assert('foo'));

        self::assertSame('The length of "foo" must be greater than 3', $exception->getMessage());
        self::assertSame('- The length of "foo" must be greater than 3', $exception->getFullMessage());
        self::assertSame(
            ['lengthGreaterThan' => 'The length of "foo" must be greater than 3'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_max_prefix(): void
    {
        $exception = self::catch(fn() => v::maxOdd()->assert([1, 2, 3, 4]));

        self::assertSame('The maximum of `[1, 2, 3, 4]` must be an odd number', $exception->getMessage());
        self::assertSame('- The maximum of `[1, 2, 3, 4]` must be an odd number', $exception->getFullMessage());
        self::assertSame(
            ['maxOdd' => 'The maximum of `[1, 2, 3, 4]` must be an odd number'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_min_prefix(): void
    {
        $exception = self::catch(fn() => v::minEven()->assert([1, 2, 3]));

        self::assertSame('The minimum of `[1, 2, 3]` must be an even number', $exception->getMessage());
        self::assertSame('- The minimum of `[1, 2, 3]` must be an even number', $exception->getFullMessage());
        self::assertSame(
            ['minEven' => 'The minimum of `[1, 2, 3]` must be an even number'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_not_prefix(): void
    {
        $exception = self::catch(fn() => v::notBetween(1, 3)->assert(2));

        self::assertSame('2 must not be between 1 and 3', $exception->getMessage());
        self::assertSame('- 2 must not be between 1 and 3', $exception->getFullMessage());
        self::assertSame(['notBetween' => '2 must not be between 1 and 3'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_null_or_prefix(): void
    {
        $exception = self::catch(fn() => v::nullOrBoolType()->assert('string'));

        self::assertSame('"string" must be a boolean or must be null', $exception->getMessage());
        self::assertSame('- "string" must be a boolean or must be null', $exception->getFullMessage());
        self::assertSame(
            ['nullOrBoolType' => '"string" must be a boolean or must be null'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_property_prefix(): void
    {
        $exception = self::catch(fn() => v::propertyBetween('foo', 1, 3)->assert((object) ['foo' => 5]));

        self::assertSame('`.foo` must be between 1 and 3', $exception->getMessage());
        self::assertSame('- `.foo` must be between 1 and 3', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be between 1 and 3'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_undef_or_prefix(): void
    {
        $exception = self::catch(fn() => v::undefOrUrl()->assert('string'));

        self::assertSame('"string" must be a URL or must be undefined', $exception->getMessage());
        self::assertSame('- "string" must be a URL or must be undefined', $exception->getFullMessage());
        self::assertSame(
            ['undefOrUrl' => '"string" must be a URL or must be undefined'],
            $exception->getMessages(),
        );
    }
}
