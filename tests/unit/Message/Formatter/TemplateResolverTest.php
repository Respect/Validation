<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Message\Formatter;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Message\TemplateRegistry;
use Respect\Validation\Path;
use Respect\Validation\Test\Builders\ResultBuilder;
use Respect\Validation\Test\TestCase;

#[CoversClass(TemplateResolver::class)]
final class TemplateResolverTest extends TestCase
{
    #[Test]
    public function should_return_result_with_template_when_key_exists(): void
    {
        $result = (new ResultBuilder())->path(new Path('foo-path'))->build();
        $templates = ['foo-path' => 'My custom template'];
        $sut = new TemplateResolver(new TemplateRegistry());
        $template = $sut->getGivenTemplate($result, $templates);

        self::assertSame('My custom template', $template);
    }
}
