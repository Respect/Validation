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

final class Issue425Test extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_a_key_is_missing(): void
    {
        $exception = self::catch(function (): void {
            $validator = v::init()
                ->key('age', v::intType()->notBlank()->noneOf(v::stringType(), v::arrayType()))
                ->key('reference', v::stringType()->notBlank()->lengthBetween(1, 50));
            $validator->assert(['age' => 1]);
        });

        self::assertSame('`.reference` must be present', $exception->getMessage());
        self::assertSame('- `.reference` must be present', $exception->getFullMessage());
        self::assertSame(['reference' => '`.reference` must be present'], $exception->getMessages());
    }
}
