<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\AlwaysInvalid;

#[CoversClass(Id::class)]
final class IdTest extends TestCase
{
    #[Test]
    public function should_create_instance_with_value(): void
    {
        $id = new Id('test');

        self::assertSame('test', $id->value);
    }

    #[Test]
    public function should_create_id_from_simple_validator(): void
    {
        $validator = new AlwaysInvalid();
        $id = Id::fromValidator($validator);

        self::assertSame('alwaysInvalid', $id->value);
    }

    #[Test]
    public function should_create_id_from_nested_validator_builder(): void
    {
        $validator = ValidatorBuilder::stringType();

        $id = Id::fromValidator($validator);

        self::assertSame('stringType', $id->value);
    }

    #[Test]
    public function should_create_id_from_multiple_validators_in_builder(): void
    {
        $validator = ValidatorBuilder::stringType()->intType();

        $id = Id::fromValidator($validator);

        self::assertSame('validatorBuilder', $id->value);
    }

    #[Test]
    public function should_add_prefix_to_value(): void
    {
        $id = new Id('test');
        $prefixed = $id->withPrefix('my');

        self::assertSame('myTest', $prefixed->value);
        self::assertNotSame($id, $prefixed);
    }

    #[Test]
    public function should_handle_empty_value_with_prefix(): void
    {
        $id = new Id('');
        $prefixed = $id->withPrefix('prefix');

        self::assertSame('prefix', $prefixed->value);
    }

    #[Test]
    public function should_handle_multiple_recursion_in_from_validator(): void
    {
        $validator = ValidatorBuilder::init(ValidatorBuilder::stringType());

        $id = Id::fromValidator($validator);

        self::assertSame('stringType', $id->value);
    }
}
