<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('core')]
#[CoversClass(ContainerRegistry::class)]
final class ContainerRegistryTest extends TestCase
{
    #[Test]
    public function should_be_able_to_provide_an_instance_of_validator(): void
    {
        $container = ContainerRegistry::createContainer();

        self::assertNotNull($container->get(ValidatorBuilder::class));
    }

    #[Test]
    public function should_be_able_to_give_definitions_to_the_container(): void
    {
        $container = ContainerRegistry::createContainer(['foo' => 'bar']);

        self::assertSame('bar', $container->get('foo'));
    }

    #[Test]
    public function it_always_returns_the_same_instance_of_the_container(): void
    {
        self::assertSame(ContainerRegistry::getContainer(), ContainerRegistry::getContainer());
    }

    #[Test]
    public function it_allows_overwriting_the_container(): void
    {
        $newContainer = ContainerRegistry::createContainer();
        ContainerRegistry::setContainer($newContainer);

        self::assertSame($newContainer, ContainerRegistry::getContainer());
    }
}
