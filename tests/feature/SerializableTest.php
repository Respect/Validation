<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\SmokeTestProvider;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validator;

use function serialize;
use function unserialize;

final class SerializableTest extends TestCase
{
    use SmokeTestProvider;

    #[Test]
    #[DataProvider('provideValidatorInput')]
    public function should_evaluate_the_same_input_after_unserialization(Validator $validator, mixed $input): void
    {
        self::assertTrue(unserialize(serialize($validator))->evaluate($input)->hasPassed);
    }
}
