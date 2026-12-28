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

final class Issue1334Test extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_nested_keys_fail(): void
    {
        $validator = v::notBlank()->iterableType()->each(
            v::key('street', v::stringType()->notBlank())
                ->key('region', v::stringType()->notBlank())
                ->key('country', v::stringType()->notBlank())
                ->keyOptional('other', v::nullOr(v::notBlank()->stringType())),
        );

        $input = [
            ['region' => 'Oregon', 'country' => 'USA', 'other' => 123],
            ['street' => '', 'region' => 'Oregon', 'country' => 'USA'],
            ['street' => 123, 'region' => 'Oregon', 'country' => 'USA'],
        ];

        $exception = self::catch(fn() => $validator->assert($input));

        self::assertSame('`.0.street` must be present', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `[["region": "Oregon", "country": "USA", "other": 123], ["street": "", "region": "Oregon", "country": "USA"], ["s ... ]` must be valid
              - `.0` must pass the rules
                - `.0.street` must be present
                - `.0.other` must pass the rules
                  - `.0.other` must be a string or must be null
              - `.1` must pass the rules
                - `.1.street` must not be blank
              - `.2` must pass the rules
                - `.2.street` must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            'each' => [
                '__root__' => 'Each item in `[["region": "Oregon", "country": "USA", "other": 123], ["street": "", "region": "Oregon", "country": "USA"], ["s ... ]` must be valid',
                0 => [
                    '__root__' => '`.0` must pass the rules',
                    'street' => '`.0.street` must be present',
                    'other' => '`.0.other` must be a string or must be null',
                ],
                1 => '`.1.street` must not be blank',
                2 => '`.2.street` must be a string',
            ],
        ], $exception->getMessages());
    }
}
