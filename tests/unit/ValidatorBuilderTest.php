<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Nick Lombard <github@jigsoft.co.za>
 */

declare(strict_types=1);

namespace Respect\Validation;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\ComponentException;
use Respect\Validation\Exceptions\ValidationException;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;

use function sprintf;
use function uniqid;

#[CoversClass(ValidatorBuilder::class)]
final class ValidatorBuilderTest extends TestCase
{
    #[Test]
    public function invalid_rule_class_should_throw_component_exception(): void
    {
        $this->expectException(ComponentException::class);

        // @phpstan-ignore-next-line
        ValidatorBuilder::iDoNotExistSoIShouldThrowException();
    }

    #[Test]
    public function should_throw_component_exception_when_the_name_is_a_forbidden_composition(): void
    {
        $this->expectException(ComponentException::class);
        $this->expectExceptionMessage('"nullOrBlank" is not a valid rule name');

        // @phpstan-ignore-next-line
        ValidatorBuilder::nullOrBlank();
    }

    #[Test]
    public function should_return_validator_instance_when_the_not_rule_is_called_with_arguments(): void
    {
        $validator = ValidatorBuilder::init();

        // @phpstan-ignore-next-line
        self::assertNotSame($validator, $validator->not($validator->falsy()));
    }

    #[Test]
    public function should_proxy_result_with_the_is_valid_method(): void
    {
        $validator = ValidatorBuilder::init(Stub::fail(1));

        self::assertFalse($validator->isValid('whatever'));
    }

    #[Test]
    #[DoesNotPerformAssertions]
    public function should_assert_and_not_throw_an_exception_when_validator_passes(): void
    {
        $validator = ValidatorBuilder::init(Stub::pass(1));
        $validator->assert('whatever');
    }

    #[Test]
    public function should_assert_and_throw_an_exception_when_validator_fails(): void
    {
        $this->expectException(ValidationException::class);

        $validator = ValidatorBuilder::init(Stub::fail(1));
        $validator->assert('whatever');
    }

    #[Test]
    public function should_assert_using_the_giving_string_template(): void
    {
        $template = 'This is my new template';

        $this->expectExceptionMessage($template);

        $validator = ValidatorBuilder::init(Stub::fail(1));
        $validator->assert('whatever', $template);
    }

    #[Test]
    public function should_validate_and_return_valid_result_query_when_validation_passes(): void
    {
        $validator = ValidatorBuilder::init(Stub::pass(1));

        $resultQuery = $validator->validate('whatever');

        self::assertFalse($resultQuery->hasFailed());
    }

    #[Test]
    public function should_validate_and_return_invalid_result_query_when_validation_fails(): void
    {
        $validator = ValidatorBuilder::init(Stub::fail(1));

        $resultQuery = $validator->validate('whatever');

        self::assertTrue($resultQuery->hasFailed());
    }

    #[Test]
    public function should_validate_using_string_template_when_provided(): void
    {
        $template = uniqid();

        $validator = ValidatorBuilder::init(Stub::fail(1));

        $resultQuery = $validator->validate('whatever', $template);

        self::assertSame($template, $resultQuery->getMessage());
    }

    #[Test]
    public function should_validate_using_array_templates_when_provided(): void
    {
        $template = uniqid();

        $validator = ValidatorBuilder::init(Stub::fail(1));

        $resultQuery = $validator->validate('whatever', ['stub' => $template]);

        self::assertSame($template, $resultQuery->getMessage());
    }

    #[Test]
    public function should_evaluate_and_throw_exception_when_no_validators_are_added(): void
    {
        $this->expectException(ComponentException::class);
        $this->expectExceptionMessage('No validators have been added.');

        $validator = ValidatorBuilder::init();
        $validator->evaluate('whatever');
    }

    #[Test]
    public function should_evaluate_and_return_result_when_one_rule_is_added(): void
    {
        $validator = ValidatorBuilder::init(Stub::pass(1));

        $result = $validator->evaluate('whatever');

        self::assertTrue($result->hasPassed);
    }

    #[Test]
    public function should_evaluate_and_return_result_when_multiple_validators_are_added(): void
    {
        $validator = ValidatorBuilder::init(Stub::pass(1), Stub::fail(2));

        $result = $validator->evaluate('whatever');

        self::assertFalse($result->hasPassed);
    }

    #[Test]
    public function should_evaluate_and_return_result_when_single_failing_rule_is_added(): void
    {
        $validator = ValidatorBuilder::init(Stub::fail(1));

        $result = $validator->evaluate('whatever');

        self::assertFalse($result->hasPassed);
    }

    #[Test]
    public function should_throw_custom_exception_when_passed_to_assert_method(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Custom exception message');

        ValidatorBuilder::init(Stub::fail(1))
            ->assert('whatever', new InvalidArgumentException('Custom exception message'));
    }

    #[Test]
    public function should_throw_custom_exception_when_callable_used_in_assert_method(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Got: "whatever"');

        ValidatorBuilder::init(Stub::fail(1))
            ->assert('whatever', static fn($e) => new InvalidArgumentException(
                sprintf('Got: %s', $e->getMessage()),
            ));
    }
}
