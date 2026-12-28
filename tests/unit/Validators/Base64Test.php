<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Jens Segers <segers.jens@gmail.com>
 * SPDX-FileContributor: William Espindola <oi@williamespindola.com.br>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

use function implode;

#[Group('validator')]
#[CoversClass(Base64::class)]
final class Base64Test extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Base64(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Base64(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        $lines = [
            'TWFuIGlzIGRpc3Rpbmd1aXNoZWQsIG5vdCBvbmx5IGJ5IGhpcyByZWFzb24sIGJ1dCBieSB0aGlz',
            'IHNpbmd1bGFyIHBhc3Npb24gZnJvbSBvdGhlciBhbmltYWxzLCB3aGljaCBpcyBhIGx1c3Qgb2Yg',
            'dGhlIG1pbmQsIHRoYXQgYnkgYSBwZXJzZXZlcmFuY2Ugb2YgZGVsaWdodCBpbiB0aGUgY29udGlu',
            'dWVkIGFuZCBpbmRlZmF0aWdhYmxlIGdlbmVyYXRpb24gb2Yga25vd2xlZGdlLCBleGNlZWRzIHRo',
            'ZSBzaG9ydCB2ZWhlbWVuY2Ugb2YgYW55IGNhcm5hbCBwbGVhc3VyZS4=',
        ];

        return [
            ['YW55IGNhcm5hbCBwbGVhc3VyZS4='],
            ['YW55IGNhcm5hbCBwbGVhc3VyZQ=='],
            ['YW55IGNhcm5hbCBwbGVhc3Vy'],
            ['YW55IGNhcm5hbCBwbGVhc3U='],
            ['YW55IGNhcm5hbCBwbGVhcw=='],
            ['cGxlYXN1cmUu'],
            ['bGVhc3VyZS4='],
            ['ZWFzdXJlLg=='],
            ['YXN1cmUu'],
            ['c3VyZS4='],
            ['WeJcFMQ/8+8QJ/w0hHh+0g=='],
            [implode("\n", $lines)],
            [implode("\r\n", $lines)],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [[]],
            [1.2],
            [false],
            [123],
            [null],
            [''],
            ['hello!'],
            ['=c3VyZS4'],
            ['YW55IGNhcm5hbCBwbGVhc3VyZ==='],
            ["QQ==\n"],
            ["QQ=\n"],
        ];
    }
}
