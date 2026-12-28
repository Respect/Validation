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
use Respect\Validation\Exceptions\ValidationException;
use Respect\Validation\ResultQuery;
use Respect\Validation\Test\Builders\ResultBuilder;
use Respect\Validation\Test\Message\TestingArrayFormatter;
use Respect\Validation\Test\Message\TestingMessageRenderer;
use Respect\Validation\Test\Message\TestingStringFormatter;
use Respect\Validation\Test\Stubs\MyValidator;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

use function array_filter;
use function array_map;
use function array_unique;
use function debug_backtrace;

use const DEBUG_BACKTRACE_IGNORE_ARGS;

final class ValidationExceptionStackTraceTest extends TestCase
{
    #[Test]
    public function should_overwrite_file_and_line_in_the_validator_class(): void
    {
        try {
            v::intType()->assert('string');
        } catch (ValidationException $exception) {
            self::assertSame(__FILE__, $exception->getFile());
            self::assertSame(__LINE__ - 3, $exception->getLine());
        }
    }

    #[Test]
    public function should_overwrite_file_and_line_in_validation_exception(): void
    {
        try {
            MyValidator::assertIntType('string');
        } catch (ValidationException $exception) {
            self::assertSame(__FILE__, $exception->getFile());
            self::assertSame(__LINE__ - 3, $exception->getLine());
        }
    }

    #[Test]
    public function should_not_overwrite_file_and_line_when_created_manually(): void
    {
        try {
            throw new ValidationException('message', self::resultQuery());
        } catch (ValidationException $exception) {
            self::assertSame(__FILE__, $exception->getFile());
            self::assertSame(__LINE__ - 3, $exception->getLine());
        }
    }

    #[Test]
    public function should_not_overwrite_file_and_line_when_file_cannot_be_ever_traced(): void
    {
        try {
            throw new ValidationException('message', self::resultQuery(), '/tmp/unknown');
        } catch (ValidationException $exception) {
            self::assertSame(__FILE__, $exception->getFile());
            self::assertSame(__LINE__ - 3, $exception->getLine());
        }
    }

    #[Test]
    public function should_not_overwrite_file_and_line_when_it_runs_out_of_choices(): void
    {
        try {
            $trace = array_unique(
                array_filter(
                    array_map(
                        fn($trace) => $trace['file'] ?? null,
                        debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS),
                    ),
                ),
            );
            $trace[] = __FILE__;

            throw new ValidationException('message', self::resultQuery(), ...$trace);
        } catch (ValidationException $exception) {
            self::assertSame(__FILE__, $exception->getFile());
            self::assertSame(__LINE__ - 3, $exception->getLine());
        }
    }

    private static function resultQuery(): ResultQuery
    {
        return new ResultQuery(
            (new ResultBuilder())->build(),
            new TestingMessageRenderer(),
            new TestingStringFormatter(),
            new TestingStringFormatter(),
            new TestingArrayFormatter(),
            [],
        );
    }
}
