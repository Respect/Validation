<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Luís Otávio Cobucci Oblonczyk <lcobucci@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\TestCase;

use function extension_loaded;

use const FILTER_FLAG_IPV6;
use const FILTER_FLAG_NO_PRIV_RANGE;

#[Group('validator')]
#[CoversClass(Ip::class)]
final class IpTest extends TestCase
{
    protected function setUp(): void
    {
        if (extension_loaded('bcmath')) {
            return;
        }

        $this->markTestSkipped('You need bcmath to execute this test');
    }

    #[Test]
    #[DataProvider('providerForInvalidRanges')]
    public function invalid_range_should_raise_exception(string $range): void
    {
        $this->expectException(InvalidValidatorException::class);

        new Ip($range);
    }

    /** @return string[][] */
    public static function providerForInvalidRanges(): array
    {
        return [
            ['192.168'],
            ['asd'],
            ['-'],
            ['192.168.0.0-192.168.0.256'],
            ['192.168.0.0-192.168.0.1/4'],
            ['192.168.0/1'],
            ['192.168.2.0/256.256.256.256'],
            ['192.168.2.0/8.256.256.256'],
        ];
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $range, mixed $input): void
    {
        self::assertValidInput(new Ip($range), $input);
    }

    #[Test]
    #[DataProvider('providerForValidInputWithOptions')]
    public function should_validate_valid_input_with_options(string $range, int $options, mixed $input): void
    {
        self::assertValidInput(new Ip($range, $options), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $range, mixed $input): void
    {
        self::assertInvalidInput(new Ip($range), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInputWithDefaultRange')]
    public function should_validate_invalid_input_with_default_range(mixed $input): void
    {
        self::assertInvalidInput(new Ip(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInputWithOptions')]
    public function should_validate_invalid_input_with_options(string $range, int $options, mixed $input): void
    {
        self::assertInvalidInput(new Ip($range, $options), $input);
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['127.*', '127.0.0.1'],
            ['127.0.*', '127.0.0.1'],
            ['127.0.0.*', '127.0.0.1'],
            ['192.168.*.6', '192.168.2.6'],
            ['192.*.2.6', '192.168.2.6'],
            ['*.168.2.6', '10.168.2.6'],
            ['192.168.*.*', '192.168.2.6'],
            ['192.*.*.*', '192.168.2.6'],
            ['*', '192.168.255.156'],
            ['*.*.*.*', '192.168.255.156'],
            ['127.0.0.0-127.0.0.255', '127.0.0.1'],
            ['192.168.0.0-192.168.255.255', '192.168.2.6'],
            ['192.0.0.0-192.255.255.255', '192.168.2.6'],
            ['0.0.0.0-255.255.255.255', '192.168.2.6'],
            ['220.78.168/21', '220.78.173.2'],
            ['220.78.168.0/21', '220.78.173.2'],
            ['220.78.168.0/255.255.248.0', '220.78.173.2'],
            ['127.0.0.1-127.0.0.5', '127.0.0.2'],
        ];
    }

    /** @return iterable<array{string, int, mixed}> */
    public static function providerForValidInputWithOptions(): iterable
    {
        return [
            ['*', FILTER_FLAG_IPV6, '2001:0db8:85a3:08d3:1319:8a2e:0370:7334'],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['127.*', '192.0.1.0'],
            ['127.0.1.*', '127.0.0.1'],
            ['192.163.*.*', '192.168.2.6'],
            ['193.*.*.*', '192.10.2.6'],
            ['127.0.1.0-127.0.1.255', '127.0.0.1'],
            ['192.163.0.0-192.163.255.255', '192.168.2.6'],
            ['193.168.0.0-193.255.255.255', '192.10.2.6'],
            ['220.78.168/21', '220.78.176.1'],
            ['220.78.168.0/21', '220.78.176.2'],
            ['127.0.0.1-127.0.0.5', '127.0.0.10'],
            ['220.78.168.0/255.255.248.0', '220.78.176.3'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInputWithDefaultRange(): iterable
    {
        return [
            [''],
            [null],
            ['j'],
            [' '],
            ['Foo'],
        ];
    }

    /** @return iterable<array{string, int, mixed}> */
    public static function providerForInvalidInputWithOptions(): iterable
    {
        return [
            ['*', FILTER_FLAG_NO_PRIV_RANGE, '192.168.0.1'],
        ];
    }
}
