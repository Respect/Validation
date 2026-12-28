<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

use function uniqid;

#[Group('validator')]
#[CoversClass(Version::class)]
final class VersionTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Version(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Version(), $input);
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            '1.0.0' => ['1.0.0'],
            '1.0.0-alpha' => ['1.0.0-alpha'],
            '1.0.0-alpha.1' => ['1.0.0-alpha.1'],
            '1.0.0-0.3.7' => ['1.0.0-0.3.7'],
            '1.0.0-x.7.z.92' => ['1.0.0-x.7.z.92'],
            '1.3.7+build.2.b8f12d7' => ['1.3.7+build.2.b8f12d7'],
            '1.3.7-rc.1' => ['1.3.7-rc.1'],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'int' => [1],
            'float' => [1.2],
            'empty' => [''],
            '1.3.7--' => ['1.3.7--'],
            '1.3.7++' => ['1.3.7++'],
            'random string' => [uniqid()],
            '1.2.3.4' => ['1.2.3.4'],
            '1.2.3.4-beta' => ['1.2.3.4-beta'],
            'beta without version' => ['beta'],
            'version with trailing newline' => ["1.0.0\n"],
            'pre-release with trailing newline' => ["1.0.0-alpha\n"],
            'build metadata with trailing newline' => ["1.3.7+build.2.b8f12d7\n"],
            'build metadata consisting of a newline' => ["1.0.0+\n"],
            'pre-release consisting of a newline' => ["1.0.0-\n"],
        ];
    }
}
