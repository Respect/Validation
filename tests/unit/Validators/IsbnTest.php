<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Moritz <moritzgitfromm@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('validator')]
#[CoversClass(Isbn::class)]
final class IsbnTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Isbn(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Isbn(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['ISBN-13: 978-0-596-52068-7'],
            ['978 0 596 52068 7'],
            ['9780596520687'],
            ['0-596-52068-9'],
            ['0 512 52068 9'],
            ['ISBN-10 0-596-52068-9'],
            ['ISBN-10: 0-596-52068-9'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [[]],
            [null],
            [new stdClass()],
            ['ISBN 11978-0-596-52068-7'],
            ['ISBN-12: 978-0-596-52068-7'],
            ['978 10 596 52068 7'],
            ['119780596520687'],
            ['0-5961-52068-9'],
            ['11 5122 52068 9'],
            ['ISBN-11 0-596-52068-9'],
            ['ISBN-10- 0-596-52068-9'],
            ['Defiatly no ISBN'],
            ['Neither ISBN-13: 978-0-596-52068-7'],
            ["978-0-596-52068-7\n"],
            ["ISBN-13: 978-0-596-52068-7\n"],
        ];
    }
}
