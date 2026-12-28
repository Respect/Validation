<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Result;
use Respect\Validation\Test\Stubs\NestedAddress;
use Respect\Validation\Test\Stubs\WithNestedAttributes;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

use function array_map;

final class ResultQueryTest extends TestCase
{
    #[Test]
    public function should_find_by_path_with_nested_keys(): void
    {
        $validator = v::key('user', v::key('email', v::email()))
            ->key('items', v::each(v::positive()));

        $result = $validator->validate([
            'user' => ['email' => 'invalid'],
            'items' => [10, -5, 20],
        ]);

        $emailResult = $result->findByPath('user.email');

        self::assertNotNull($emailResult);
        self::assertTrue($emailResult->hasFailed());
        self::assertSame('`.user.email` must be an email address', $emailResult->getMessage());
    }

    #[Test]
    public function should_find_by_path_with_array_index(): void
    {
        $validator = v::key('items', v::each(v::positive()));

        $result = $validator->validate([
            'items' => [10, -5, 20],
        ]);

        $itemResult = $result->findByPath('items.1');

        self::assertNotNull($itemResult);
        self::assertTrue($itemResult->hasFailed());
        self::assertSame('`.items.1` must be a positive number', $itemResult->getMessage());
    }

    #[Test]
    public function should_find_by_name_with_named_validator(): void
    {
        $result = v::named('User Email', v::email())->validate('bad');

        $namedResult = $result->findByName('User Email');

        self::assertNotNull($namedResult);
        self::assertTrue($namedResult->hasFailed());
        self::assertSame('User Email must be an email address', $namedResult->getMessage());
    }

    #[Test]
    public function should_find_by_id_with_validator_id(): void
    {
        $result = v::stringType()->email()->validate(123);

        $stringResult = $result->findById('stringType');

        self::assertNotNull($stringResult);
        self::assertTrue($stringResult->hasFailed());
        self::assertSame('123 must be a string', $stringResult->getMessage());
    }

    #[Test]
    public function should_return_null_when_finding_by_path_that_does_not_exist(): void
    {
        $result = v::key('user', v::email())->validate(['user' => 'bad']);

        self::assertNull($result->findByPath('nonexistent'));
    }

    #[Test]
    public function should_return_null_when_finding_by_name_that_does_not_exist(): void
    {
        $result = v::email()->validate('bad');

        self::assertNull($result->findByName('Nonexistent'));
    }

    #[Test]
    public function should_return_null_when_finding_by_id_that_does_not_exist(): void
    {
        $result = v::email()->validate('bad');

        self::assertNull($result->findById('nonexistent'));
    }

    #[Test]
    public function should_find_by_path_with_wildcard_matching_the_first_item(): void
    {
        $validator = v::key('items', v::each(v::stringType()));

        $result = $validator->validate([
            'items' => ['valid', 123, 'also-valid'],
        ]);

        $firstMatch = $result->findByPath('items.*');

        self::assertSame('`.items.1` must be a string', $firstMatch?->getMessage());
    }

    #[Test]
    public function should_find_by_path_with_wildcard_at_the_start_matching_the_prefix(): void
    {
        $validator = v::key('user', v::key('email', v::email()))
            ->key('admin', v::key('email', v::email()));

        $result = $validator->validate([
            'user' => ['email' => 'invalid'],
            'admin' => ['email' => 'bad'],
        ]);

        $firstMatch = $result->findByPath('*.email');

        self::assertSame('`.user.email` must be an email address', $firstMatch?->getMessage());
    }

    #[Test]
    public function should_find_by_path_with_wildcard_in_the_middle_of_the_path(): void
    {
        $validator = v::key('data', v::key('items', v::each(v::positive())));

        $result = $validator->validate([
            'data' => ['items' => [10, -5, 20]],
        ]);

        $firstMatch = $result->findByPath('data.items.*');

        self::assertSame('`.data.items.1` must be a positive number', $firstMatch?->getMessage());
    }

    #[Test]
    public function should_find_by_path_with_nested_wildcards(): void
    {
        $validator = v::key('groups', v::each(v::key('items', v::each(v::stringType()))));

        $result = $validator->validate([
            'groups' => [
                ['items' => ['valid', 123]],
                ['items' => ['ok', 456]],
            ],
        ]);

        $firstMatch = $result->findByPath('groups.*.*');

        self::assertSame('`.groups.0.items.1` must be a string', $firstMatch?->getMessage());
    }

    #[Test]
    public function should_return_null_when_finding_by_path_with_a_wildcard_and_no_matches(): void
    {
        $result = v::key('user', v::email())->validate(['user' => 'bad']);

        self::assertNull($result->findByPath('nonexistent.*'));
    }

    #[Test]
    public function should_expose_the_result_through_the_validation_exception(): void
    {
        $input = new WithNestedAttributes('', new NestedAddress('', 'City'));

        $exception = self::catch(static fn() => v::attributes()->assert($input));

        $result = $exception->resultQuery->result;
        $paths = array_map(static fn(Result $child) => $child->path?->value, $result->children);

        self::assertSame($input, $result->input);
        self::assertSame(['name', 'address'], $paths);
    }
}
