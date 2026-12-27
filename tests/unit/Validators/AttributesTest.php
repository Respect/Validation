<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Config\Container;
use Respect\Parameter\ContainerResolver;
use Respect\Validation\Test\Stubs\CyclicNode;
use Respect\Validation\Test\Stubs\EnvelopeAttributes;
use Respect\Validation\Test\Stubs\NestedAddress;
use Respect\Validation\Test\Stubs\NestedPassThrough;
use Respect\Validation\Test\Stubs\NestedValidated;
use Respect\Validation\Test\Stubs\NestedWithAttributes;
use Respect\Validation\Test\Stubs\NestedWithoutAttributes;
use Respect\Validation\Test\Stubs\ResolvedDependency;
use Respect\Validation\Test\Stubs\WithArrayValidator;
use Respect\Validation\Test\Stubs\WithAttributes;
use Respect\Validation\Test\Stubs\WithAttributesNotLastOnNested;
use Respect\Validation\Test\Stubs\WithCyclicAttributes;
use Respect\Validation\Test\Stubs\WithCyclicValidator;
use Respect\Validation\Test\Stubs\WithDeeplyNestedAttributes;
use Respect\Validation\Test\Stubs\WithDnfUnionTypeNested;
use Respect\Validation\Test\Stubs\WithEnvelopeAttributesOnNested;
use Respect\Validation\Test\Stubs\WithExplicitAttributesOnNested;
use Respect\Validation\Test\Stubs\WithIntersectionTypeNested;
use Respect\Validation\Test\Stubs\WithNestedArrayValidator;
use Respect\Validation\Test\Stubs\WithNestedAttributes;
use Respect\Validation\Test\Stubs\WithNestedWithoutAttributes;
use Respect\Validation\Test\Stubs\WithNullableNestedAttributes;
use Respect\Validation\Test\Stubs\WithOverlappingUnionTypeNested;
use Respect\Validation\Test\Stubs\WithResolvedValidator;
use Respect\Validation\Test\Stubs\WithSharedNested;
use Respect\Validation\Test\Stubs\WithUnionTypeNested;
use Respect\Validation\Test\Stubs\WithWrappedAttributesOnNested;
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group(' rule')]
#[CoversClass(Attributes::class)]
final class AttributesTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForNonObjectTypes')]
    public function should_not_evaluate_non_objects(mixed $input): void
    {
        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    #[DataProvider('providerForObjectTypesWithoutAttributes')]
    public function should_evaluate_objects_without_php_attributes(object $input): void
    {
        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    #[DataProvider('providerForObjectsWithValidPropertyValues')]
    public function should_not_evaluate_objects_with_valid_property_values(object $input): void
    {
        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    #[DataProvider('providerForObjectsWithInvalidPropertyValues')]
    public function should_not_evaluate_objects_with_invalid_property_values(object $input): void
    {
        self::assertInvalidInput(new Attributes(), $input);
    }

    /** @return array<string, array{object}> */
    public static function providerForObjectsWithValidPropertyValues(): array
    {
        return [
            'All' => [
                new WithAttributes(
                    'John Doe',
                    '2020-06-23',
                    'john.doe@gmail.com',
                    '+31206241111',
                    'Amstel 1 1011 PN AMSTERDAM Noord-Holland',
                ),
            ],
            'Only required' => [new WithAttributes('Jane Doe', '2017-11-30', 'janedoe@yahoo.com')],
        ];
    }

    /** @return array<array{object}> */
    public static function providerForObjectsWithInvalidPropertyValues(): array
    {
        return [
            [new WithAttributes('Jane Doe', '2017-11-30')],
            [new WithAttributes('', 'not a date', 'not an email', 'not a phone number')],
            [new WithAttributes('', '1912-06-23', 'john.doe@gmail.com', '+1234567890')],
            [new WithAttributes('John Doe', '1912-06-23', 'not an email', '+1234567890')],
            [new WithAttributes('John Doe', 'not a date', 'john.doe@gmail.com', '+1234567890')],
            [new WithAttributes('John Doe', '1912-06-23', 'john.doe@gmail.com', 'not a phone number')],
        ];
    }

    #[Test]
    public function should_recursively_validate_nested_objects_with_attributes(): void
    {
        $validAddress = new NestedAddress('123 Main St', 'Springfield');
        $input = new WithNestedAttributes('John Doe', $validAddress);

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_recursively_validate_nested_objects_with_invalid_values(): void
    {
        $invalidAddress = new NestedAddress('', 'not a city');
        $input = new WithNestedAttributes('John Doe', $invalidAddress);

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_recursively_validate_nested_object_property_fails(): void
    {
        $invalidAddress = new NestedAddress('123 Main St', '');
        $input = new WithNestedAttributes('John Doe', $invalidAddress);

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_not_recursively_validate_nested_objects_without_attributes(): void
    {
        $nested = new NestedWithoutAttributes('anything');
        $input = new WithNestedWithoutAttributes('John Doe', $nested);

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_handle_nullable_nested_objects_when_null(): void
    {
        $input = new WithNullableNestedAttributes('John Doe', null);

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_handle_nullable_nested_objects_when_valid(): void
    {
        $validAddress = new NestedAddress('123 Main St', 'Springfield');
        $input = new WithNullableNestedAttributes('John Doe', $validAddress);

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_handle_nullable_nested_objects_when_invalid(): void
    {
        $invalidAddress = new NestedAddress('', '');
        $input = new WithNullableNestedAttributes('John Doe', $invalidAddress);

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_validate_deeply_nested_skipping_empty_levels(): void
    {
        $leaf = new NestedValidated('hello');
        $middle = new NestedPassThrough($leaf);
        $top = new NestedPassThrough($middle);
        $input = new WithDeeplyNestedAttributes('John Doe', $top);

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_invalidate_deeply_nested_skipping_empty_levels(): void
    {
        $leaf = new NestedValidated('');
        $middle = new NestedPassThrough($leaf);
        $top = new NestedPassThrough($middle);
        $input = new WithDeeplyNestedAttributes('John Doe', $top);

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_recursively_validate_union_type_nested_when_valid(): void
    {
        $input = new WithUnionTypeNested('John Doe', '123 Main St');

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_recursively_validate_union_type_nested_when_valid_nested_attributes(): void
    {
        $validAddress = new NestedAddress('123 Main St', 'Springfield');
        $input = new WithUnionTypeNested('John Doe', $validAddress);

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_recursively_validate_union_type_nested_when_invalid(): void
    {
        $invalidAddress = new NestedAddress('', '');
        $input = new WithUnionTypeNested('John Doe', $invalidAddress);

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_recursively_validate_dnf_union_type_nested_when_valid(): void
    {
        $input = new WithDnfUnionTypeNested(new NestedAddress('123 Main St', 'Springfield'));

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_recursively_validate_dnf_union_type_nested_when_invalid(): void
    {
        $input = new WithDnfUnionTypeNested(new NestedWithAttributes('', 'Springfield'));

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_not_recursively_validate_builtin_union_types(): void
    {
        $input = new class {
            #[StringType]
            public string|int $value = 42;
        };

        $result = (new Attributes())->evaluate($input);

        self::assertFalse($result->hasPassed);
        self::assertInstanceOf(StringType::class, $result->validator);
    }

    #[Test]
    public function should_not_recursively_validate_untyped_properties(): void
    {
        $input = new stdClass();
        $input->value = 'anything';

        $result = (new Attributes())->evaluate($input);

        self::assertTrue($result->hasPassed);
        self::assertInstanceOf(AlwaysValid::class, $result->validator);
    }

    #[Test]
    public function should_recursively_validate_intersection_type_nested_when_valid(): void
    {
        $validAddress = new NestedWithAttributes('123 Main St', 'Springfield');
        $input = new WithIntersectionTypeNested('John Doe', $validAddress);

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_recursively_validate_intersection_type_nested_when_invalid(): void
    {
        $invalidAddress = new NestedWithAttributes('', '');
        $input = new WithIntersectionTypeNested('John Doe', $invalidAddress);

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_validate_nested_object_with_explicit_attributes_when_valid(): void
    {
        $validAddress = new NestedAddress('123 Main St', 'Springfield');
        $input = new WithExplicitAttributesOnNested('John Doe', $validAddress);

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_validate_nested_object_with_explicit_attributes_when_invalid(): void
    {
        $invalidAddress = new NestedAddress('', '');
        $input = new WithExplicitAttributesOnNested('John Doe', $invalidAddress);

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_not_duplicate_attributes_when_not_the_last_attribute_on_nested_property(): void
    {
        $input = new WithAttributesNotLastOnNested(new NestedAddress('123 Main St', 'Springfield'));

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_not_duplicate_attributes_when_wrapped_on_nested_property(): void
    {
        $input = new WithWrappedAttributesOnNested(new NestedAddress('123 Main St', 'Springfield'));

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_not_duplicate_attributes_when_wrapped_by_an_ancestor(): void
    {
        $input = new WithEnvelopeAttributesOnNested(new NestedAddress('', 'Springfield'));
        $result = (new Attributes())->evaluate($input);

        self::assertFalse($result->hasPassed);
        self::assertInstanceOf(EnvelopeAttributes::class, $result->validator);
    }

    #[Test]
    public function should_not_duplicate_attributes_wrapped_by_cyclic_validator(): void
    {
        self::assertValidInput(new Attributes(), new WithCyclicValidator(new NestedAddress('', '')));
    }

    #[Test]
    public function should_not_duplicate_attributes_wrapped_in_nested_validator_arrays(): void
    {
        self::assertValidInput(new Attributes(), new WithNestedArrayValidator(new NestedAddress('', '')));
    }

    #[Test]
    public function should_recursively_validate_through_self_referential_validator_arrays(): void
    {
        self::assertInvalidInput(new Attributes(), new WithArrayValidator(new NestedAddress('', '')));
    }

    #[Test]
    public function should_not_duplicate_attributes_when_union_types_overlap(): void
    {
        $input = new WithOverlappingUnionTypeNested(new NestedWithAttributes('123 Main St', 'Springfield'));

        self::assertValidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_not_treat_shared_references_as_circular(): void
    {
        $address = new NestedAddress('123 Main St', 'Springfield');

        self::assertValidInput(new Attributes(), new WithSharedNested($address, $address));
    }

    #[Test]
    public function should_be_reusable_across_evaluations(): void
    {
        $rule = new Attributes();
        $input = new WithNestedAttributes('John Doe', new NestedAddress('123 Main St', 'Springfield'));

        self::assertValidInput($rule, $input);
        self::assertValidInput($rule, $input);
    }

    #[Test]
    public function should_instantiate_attributes_with_the_given_resolver(): void
    {
        $resolver = new ContainerResolver(
            new Container([ResolvedDependency::class => new ResolvedDependency('expected')]),
        );

        self::assertInvalidInput(new Attributes(), new WithResolvedValidator('expected'));
        self::assertValidInput(new Attributes($resolver), new WithResolvedValidator('expected'));
    }

    #[Test]
    public function should_reject_self_referencing_cyclic_object_graph(): void
    {
        $node = new CyclicNode('hello');
        $node->next = $node;

        $input = new WithCyclicAttributes('John Doe', $node);

        self::assertInvalidInput(new Attributes(), $input);
    }

    #[Test]
    public function should_reject_mutual_cyclic_object_graph(): void
    {
        $nodeA = new CyclicNode('hello');
        $nodeB = new CyclicNode('world');
        $nodeA->next = $nodeB;
        $nodeB->next = $nodeA;

        $input = new WithCyclicAttributes('John Doe', $nodeA);

        self::assertInvalidInput(new Attributes(), $input);
    }
}
