<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Issues;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use Respect\Validation\Validators\Core\Simple;

final class Issue1477Test extends TestCase
{
    #[Test]
    public function should_render_the_custom_template_when_a_custom_rule_fails(): void
    {
        $validator = v::key(
            'Address',
            v::templated(
                '{{subject}} is not good!',
                new class extends Simple {
                    public function isValid(mixed $input): bool
                    {
                        return false;
                    }
                },
            ),
        );

        $exception = self::catch(fn() => $validator->assert(['Address' => 'cvejvn']));

        self::assertSame('`.Address` is not good!', $exception->getMessage());
        self::assertSame('- `.Address` is not good!', $exception->getFullMessage());
        self::assertSame(['Address' => '`.Address` is not good!'], $exception->getMessages());
    }
}
