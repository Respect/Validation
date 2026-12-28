<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\Stubs\CyclicNode;
use Respect\Validation\Test\Stubs\NestedAddress;
use Respect\Validation\Test\Stubs\NestedWithAttributes;
use Respect\Validation\Test\Stubs\WithAttributes;
use Respect\Validation\Test\Stubs\WithCyclicAttributes;
use Respect\Validation\Test\Stubs\WithIntersectionTypeNested;
use Respect\Validation\Test\Stubs\WithNestedAttributes;
use Respect\Validation\Test\Stubs\WithUnionTypeNested;
use Respect\Validation\Test\Stubs\WithWrappedAttributesOnNested;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class AttributesTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_a_required_attribute_is_missing(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithAttributes('', '2024-06-23', 'john.doe@gmail.com')),
        );

        self::assertSame('`.name` must be defined', $exception->getMessage());
        self::assertSame('- `.name` must be defined', $exception->getFullMessage());
        self::assertSame(['name' => '`.name` must be defined'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_nullable_attribute_is_invalid(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithAttributes('John Doe', '2024-06-23', 'john.doe@gmail.com', '+1234567890')),
        );

        self::assertSame('`.phone` must be a phone number or must be null', $exception->getMessage());
        self::assertSame('- `.phone` must be a phone number or must be null', $exception->getFullMessage());
        self::assertSame(['phone' => '`.phone` must be a phone number or must be null'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_input_is_not_an_object(): void
    {
        $exception = self::catch(fn() => v::attributes()->assert([]));

        self::assertSame('`[]` must be an object', $exception->getMessage());
        self::assertSame('- `[]` must be an object', $exception->getFullMessage());
        self::assertSame(['attributes' => '`[]` must be an object'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_nullable_attribute_is_not_in_the_expected_format(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithAttributes('John Doe', '2024-06-23', 'john.doe@gmail.com', 'not a phone number')),
        );

        self::assertSame('`.phone` must be a phone number or must be null', $exception->getMessage());
        self::assertSame('- `.phone` must be a phone number or must be null', $exception->getFullMessage());
        self::assertSame(['phone' => '`.phone` must be a phone number or must be null'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_multiple_attributes_are_invalid(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithAttributes('', 'not a date', 'not an email', 'not a phone number')),
        );

        self::assertSame('`.name` must be defined', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `Respect\Validation\Test\Stubs\WithAttributes { +$name="" +$birthdate="not a date" #$phone="not a phone number" + ... }` must pass the rules
              - `.name` must be defined
              - `.birthdate` must pass all the rules
                - `.birthdate` must be a date in the "2005-12-30" format
                - For comparison with now, `.birthdate` must be a datetime
              - `.phone` must be a phone number or must be null
              - `.email` must be an email address or must be null
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`Respect\Validation\Test\Stubs\WithAttributes { +$name="" +$birthdate="not a date" #$phone="not a phone number" + ... }` must pass the rules',
                'name' => '`.name` must be defined',
                'birthdate' => [
                    '__root__' => '`.birthdate` must pass all the rules',
                    0 => '`.birthdate` must be a date in the "2005-12-30" format',
                    1 => 'For comparison with now, `.birthdate` must be a datetime',
                ],
                'phone' => '`.phone` must be a phone number or must be null',
                'email' => '`.email` must be an email address or must be null',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_attributes_of_the_class_are_invalid(): void
    {
        $exception = self::catch(fn() => v::attributes()->assert(new WithAttributes('John Doe', '2024-06-23')));

        self::assertSame('`.email` must be defined', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `Respect\Validation\Test\Stubs\WithAttributes { +$name="John Doe" +$birthdate="2024-06-23" #$phone=null +$address ... }` must pass at least one of the rules
              - `.email` must be defined
              - `.phone` must be defined
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                'anyOf' => [
                    '__root__' => '`Respect\Validation\Test\Stubs\WithAttributes { +$name="John Doe" +$birthdate="2024-06-23" #$phone=null +$address ... }` must pass at least one of the rules',
                    'email' => '`.email` must be defined',
                    'phone' => '`.phone` must be defined',
                ],
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_one_of_multiple_attributes_is_invalid(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithAttributes('John Doe', '22 years ago', 'john.doe@gmail.com')),
        );

        self::assertSame('`.birthdate` must be a date in the "2005-12-30" format', $exception->getMessage());
        self::assertSame('- `.birthdate` must be a date in the "2005-12-30" format', $exception->getFullMessage());
        self::assertSame(
            ['birthdate' => '`.birthdate` must be a date in the "2005-12-30" format'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_a_nested_object_property_is_invalid(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithNestedAttributes('John Doe', new NestedAddress('', 'Springfield'))),
        );

        self::assertSame('`.address.street` must be defined', $exception->getMessage());
        self::assertSame('- `.address.street` must be defined', $exception->getFullMessage());
        self::assertSame(['address' => '`.address.street` must be defined'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_nested_object_property_of_a_union_type_is_invalid(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithUnionTypeNested('John Doe', new NestedAddress('', 'Springfield'))),
        );

        self::assertSame('`.address.street` must be defined', $exception->getMessage());
        self::assertSame('- `.address.street` must be defined', $exception->getFullMessage());
        self::assertSame(['address' => '`.address.street` must be defined'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_nested_object_property_with_wrapped_attributes_is_invalid(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithWrappedAttributesOnNested(new NestedAddress('', 'Springfield'))),
        );

        self::assertSame('`.address.street` must be defined', $exception->getMessage());
        self::assertSame('- `.address.street` must be defined', $exception->getFullMessage());
        self::assertSame(['street' => '`.address.street` must be defined'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_nested_object_property_of_an_intersection_type_is_invalid(): void
    {
        $exception = self::catch(
            fn() => v::attributes()->assert(new WithIntersectionTypeNested('John Doe', new NestedWithAttributes('', 'Springfield'))),
        );

        self::assertSame('`.address.street` must be defined', $exception->getMessage());
        self::assertSame('- `.address.street` must be defined', $exception->getFullMessage());
        self::assertSame(['address' => '`.address.street` must be defined'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_circular_reference_is_found(): void
    {
        $exception = self::catch(function (): void {
            $node = new CyclicNode('hello');
            $node->next = $node;
            v::attributes()->assert(new WithCyclicAttributes('John Doe', $node));
        });

        self::assertSame(
            '`.next.next` must not contain a circular reference or must be null',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `.next.next` must not contain a circular reference or must be null',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['next' => '`.next.next` must not contain a circular reference or must be null'],
            $exception->getMessages(),
        );
    }
}
