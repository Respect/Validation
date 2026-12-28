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

final class Issue1033Test extends TestCase
{
    #[Test]
    public function should_render_a_message_for_every_item_when_each_item_does_not_match_the_rule(): void
    {
        $exception = self::catch(fn() => v::each(v::equals(1))->assert(['A', 'B', 'B']));

        self::assertSame('`.0` must be equal to 1', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `["A", "B", "B"]` must be valid
              - `.0` must be equal to 1
              - `.1` must be equal to 1
              - `.2` must be equal to 1
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            '__root__' => 'Each item in `["A", "B", "B"]` must be valid',
            0 => '`.0` must be equal to 1',
            1 => '`.1` must be equal to 1',
            2 => '`.2` must be equal to 1',
        ], $exception->getMessages());
    }
}
