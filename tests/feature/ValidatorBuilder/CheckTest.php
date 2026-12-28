<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\ValidatorBuilder;

use DomainException;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\ValidationException;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use RuntimeException;

final class CheckTest extends TestCase
{
    #[Test]
    public function should_not_throw_an_exception_when_a_single_validator_passes(): void
    {
        $this->expectNotToPerformAssertions();

        v::intType()->check(42);
    }

    #[Test]
    public function should_not_throw_an_exception_when_all_chained_validators_pass(): void
    {
        $this->expectNotToPerformAssertions();

        v::intType()->positive()->check(42);
    }

    #[Test]
    public function should_throw_an_exception_when_a_single_validator_fails(): void
    {
        self::assertSame(
            '"not an integer" must be an integer',
            self::catch(fn() => v::intType()->check('not an integer'))->getMessage(),
        );
    }

    #[Test]
    public function should_stop_at_the_first_failure_with_multiple_validators(): void
    {
        self::assertSame(
            '"not valid" must be an integer',
            self::catch(fn() => v::intType()->positive()->check('not valid'))->getMessage(),
        );
    }

    #[Test]
    public function should_report_the_second_validator_when_only_it_fails(): void
    {
        self::assertSame(
            '-5 must be a positive number',
            self::catch(fn() => v::intType()->positive()->check(-5))->getMessage(),
        );
    }

    #[Test]
    public function should_only_report_the_first_failing_key(): void
    {
        self::assertSame(
            '`.name` must be a string',
            self::catch(fn() => v::key('name', v::stringType())->key('age', v::intType())->check(['name' => 123, 'age' => 'old']))->getMessage(),
        );
    }

    #[Test]
    public function should_report_the_second_key_when_the_first_passes(): void
    {
        self::assertSame(
            '`.age` must be an integer',
            self::catch(fn() => v::key('name', v::stringType())->key('age', v::intType())->check(['name' => 'John', 'age' => 'old']))->getMessage(),
        );
    }

    #[Test]
    public function should_use_a_string_template_to_override_the_message(): void
    {
        self::assertSame(
            'The input must be a number',
            self::catch(fn() => v::intType()->check('test', 'The input must be a number'))->getMessage(),
        );
    }

    #[Test]
    public function should_use_an_array_template_to_override_specific_validator_messages(): void
    {
        self::assertSame(
            'Must be a whole number',
            self::catch(fn() => v::intType()->positive()->check('test', ['intType' => 'Must be a whole number']))->getMessage(),
        );
    }

    #[Test]
    public function should_throw_a_custom_throwable_when_provided_as_template(): void
    {
        $customException = new RuntimeException('Custom error');

        $exception = self::catch(
            fn() => v::intType()->check('test', $customException),
            RuntimeException::class,
        );

        self::assertSame('Custom error', $exception->getMessage());
    }

    #[Test]
    public function should_not_throw_a_custom_throwable_when_validation_passes(): void
    {
        $this->expectNotToPerformAssertions();

        v::intType()->check(42, new RuntimeException('Custom error'));
    }

    #[Test]
    public function should_use_a_callable_template_to_transform_the_exception(): void
    {
        $exception = self::catch(
            fn() => v::intType()->check('test', fn(ValidationException $e) => new DomainException($e->getMessage())),
            DomainException::class,
        );

        self::assertSame('"test" must be an integer', $exception->getMessage());
    }

    #[Test]
    public function should_provide_full_message_with_single_failure(): void
    {
        self::assertSame(
            '- "test" must be an integer',
            self::catch(fn() => v::intType()->check('test'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_provide_messages_array_with_single_failure(): void
    {
        self::assertSame(
            ['intType' => '"test" must be an integer'],
            self::catch(fn() => v::intType()->check('test'))->getMessages(),
        );
    }

    #[Test]
    public function should_provide_all_exception_details_on_short_circuited_failure(): void
    {
        $exception = self::catch(fn() => v::intType()->positive()->check('test'));

        self::assertSame('"test" must be an integer', $exception->getMessage());
        self::assertSame('- "test" must be an integer', $exception->getFullMessage());
        self::assertSame(['intType' => '"test" must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_not_throw_when_validating_a_present_key(): void
    {
        $this->expectNotToPerformAssertions();

        v::key('name', v::stringType())->check(['name' => 'John']);
    }

    #[Test]
    public function should_throw_when_a_required_key_is_missing(): void
    {
        self::assertSame(
            '`.name` must be present',
            self::catch(fn() => v::key('name', v::stringType())->check([]))->getMessage(),
        );
    }

    #[Test]
    public function should_work_with_named_validators(): void
    {
        self::assertSame(
            'user age must be an integer',
            self::catch(fn() => v::named('user age', v::intType())->check('old'))->getMessage(),
        );
    }

    #[Test]
    public function should_work_with_negated_validators(): void
    {
        self::assertSame(
            '42 must not be an integer',
            self::catch(fn() => v::not(v::intType())->check(42))->getMessage(),
        );
    }
}
