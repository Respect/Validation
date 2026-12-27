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
use Respect\Validation\Test\Builders\ResultBuilder;
use Respect\Validation\Test\Message\TestingArrayFormatter;
use Respect\Validation\Test\Message\TestingMessageRenderer;
use Respect\Validation\Test\Message\TestingStringFormatter;
use Respect\Validation\Test\TestCase;

use function uniqid;

#[Group('core')]
#[CoversClass(ResultQuery::class)]
final class ResultQueryTest extends TestCase
{
    #[Test]
    public function should_return_true_when_result_has_passed(): void
    {
        $result = (new ResultBuilder())->hasPassed(true)->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertFalse($resultQuery->hasFailed());
    }

    #[Test]
    public function should_return_false_when_result_has_not_passed(): void
    {
        $result = (new ResultBuilder())->hasPassed(false)->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertTrue($resultQuery->hasFailed());
    }

    #[Test]
    public function should_return_empty_message_when_result_has_passed(): void
    {
        $result = (new ResultBuilder())->hasPassed(true)->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertSame('', $resultQuery->getMessage());
    }

    #[Test]
    public function should_return_formatted_message_when_result_has_not_passed(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $result = (new ResultBuilder())->hasPassed(false)->build();

        $resultQuery = $this->createResultQuery($result, renderer: $renderer, messageFormatter: $formatter);

        self::assertSame($formatter->format($result, $renderer, []), $resultQuery->getMessage());
    }

    #[Test]
    public function should_return_empty_full_message_when_result_has_passed(): void
    {
        $result = (new ResultBuilder())->hasPassed(true)->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertSame('', $resultQuery->getFullMessage());
    }

    #[Test]
    public function should_return_formatted_full_message_when_result_has_not_passed(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $result = (new ResultBuilder())->hasPassed(false)->build();

        $resultQuery = $this->createResultQuery($result, renderer: $renderer, fullMessageFormatter: $formatter);

        self::assertSame($formatter->format($result, $renderer, []), $resultQuery->getFullMessage());
    }

    #[Test]
    public function should_return_empty_array_when_result_has_passed(): void
    {
        $result = (new ResultBuilder())->hasPassed(true)->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertSame([], $resultQuery->getMessages());
    }

    #[Test]
    public function should_return_formatted_array_when_result_has_not_passed(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingArrayFormatter();

        $result = (new ResultBuilder())->hasPassed(false)->build();

        $resultQuery = $this->createResultQuery($result, renderer: $renderer, messagesFormatter: $formatter);

        self::assertSame($formatter->format($result, $renderer, []), $resultQuery->getMessages());
    }

    #[Test]
    public function should_convert_to_string_using_message(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $result = (new ResultBuilder())->hasPassed(false)->build();

        $resultQuery = $this->createResultQuery($result, renderer: $renderer, messageFormatter: $formatter);

        self::assertSame($formatter->format($result, $renderer, []), (string) $resultQuery);
    }

    #[Test]
    public function should_convert_to_empty_string_when_result_has_passed(): void
    {
        $result = (new ResultBuilder())->hasPassed(true)->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertSame('', (string) $resultQuery);
    }

    #[Test]
    public function should_find_by_id_when_id_matches_current_result(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $id = uniqid();
        $result = (new ResultBuilder())
            ->id($id)
            ->hasPassed(false)
            ->build();

        $resultQuery = $this->createResultQuery($result, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findById($id);

        self::assertNotNull($found);
        self::assertSame($formatter->format($result, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_find_by_id_in_direct_children(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $childId = uniqid();
        $child = (new ResultBuilder())
            ->id($childId)
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->id(uniqid())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findById($childId);

        self::assertNotNull($found);
        self::assertSame($formatter->format($child, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_find_by_id_in_nested_children(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $grandchildId = uniqid();
        $grandchild = (new ResultBuilder())
            ->id($grandchildId)
            ->hasPassed(false)
            ->build();

        $child = (new ResultBuilder())
            ->id(uniqid())
            ->hasPassed(false)
            ->children($grandchild)
            ->build();

        $parent = (new ResultBuilder())
            ->id(uniqid())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findById($grandchildId);

        self::assertNotNull($found);
        self::assertSame($formatter->format($grandchild, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_return_null_when_id_not_found(): void
    {
        $result = (new ResultBuilder())
            ->id(uniqid())
            ->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertNull($resultQuery->findById(uniqid()));
    }

    #[Test]
    public function should_return_null_when_find_by_id_on_result_with_no_children(): void
    {
        $result = (new ResultBuilder())
            ->id(uniqid())
            ->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertNull($resultQuery->findById(uniqid()));
    }

    #[Test]
    public function should_find_by_name_when_name_matches_current_result(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $name = uniqid();
        $result = (new ResultBuilder())
            ->name($name)
            ->hasPassed(false)
            ->build();

        $resultQuery = $this->createResultQuery($result, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByName($name);

        self::assertNotNull($found);
        self::assertSame($formatter->format($result, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_find_by_name_in_direct_children(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $childName = uniqid();
        $child = (new ResultBuilder())
            ->name($childName)
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->name(uniqid())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByName($childName);

        self::assertNotNull($found);
        self::assertSame($formatter->format($child, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_find_by_name_in_nested_children(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $grandchildName = uniqid();
        $grandchild = (new ResultBuilder())
            ->name($grandchildName)
            ->hasPassed(false)
            ->build();

        $child = (new ResultBuilder())
            ->name(uniqid())
            ->hasPassed(false)
            ->children($grandchild)
            ->build();

        $parent = (new ResultBuilder())
            ->name(uniqid())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByName($grandchildName);

        self::assertNotNull($found);
        self::assertSame($formatter->format($grandchild, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_return_null_when_name_not_found(): void
    {
        $result = (new ResultBuilder())
            ->name(uniqid())
            ->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertNull($resultQuery->findByName(uniqid()));
    }

    #[Test]
    public function should_return_null_when_find_by_name_on_result_with_no_name(): void
    {
        $result = (new ResultBuilder())->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertNull($resultQuery->findByName(uniqid()));
    }

    #[Test]
    public function should_find_by_path_when_path_matches_current_result(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $path = uniqid();
        $result = (new ResultBuilder())
            ->path(new Path($path))
            ->hasPassed(false)
            ->build();

        $resultQuery = $this->createResultQuery($result, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByPath($path);

        self::assertNotNull($found);
        self::assertSame($formatter->format($result, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_find_by_path_in_direct_children(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $childPath = uniqid();
        $child = (new ResultBuilder())
            ->path(new Path($childPath))
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->path(new Path(uniqid()))
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByPath($childPath);

        self::assertNotNull($found);
        self::assertSame($formatter->format($child, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_find_by_dotted_path_in_nested_children(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $childPath = uniqid();
        $grandchildPath = uniqid();

        // Create path chain: grandchild path has parent pointing to child path
        $childPathObj = new Path($childPath);
        $grandchildPathObj = new Path($grandchildPath, $childPathObj);

        $grandchild = (new ResultBuilder())
            ->path($grandchildPathObj)
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($grandchild)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByPath($childPath . '.' . $grandchildPath);

        self::assertNotNull($found);
        self::assertSame($formatter->format($grandchild, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_find_by_integer_path(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $integerPath = 0;
        $child = (new ResultBuilder())
            ->path(new Path($integerPath))
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByPath($integerPath);

        self::assertNotNull($found);
        self::assertSame($formatter->format($child, $renderer, []), $found->getMessage());
    }

    #[Test]
    public function should_return_null_when_path_not_found(): void
    {
        $result = (new ResultBuilder())
            ->path(new Path(uniqid()))
            ->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertNull($resultQuery->findByPath(uniqid()));
    }

    #[Test]
    public function should_return_null_when_find_by_path_on_result_with_no_path(): void
    {
        $result = (new ResultBuilder())->build();

        $resultQuery = $this->createResultQuery($result);

        self::assertNull($resultQuery->findByPath(uniqid()));
    }

    #[Test]
    public function should_return_null_when_dotted_path_partially_matches(): void
    {
        $childPath = uniqid();
        $child = (new ResultBuilder())
            ->path(new Path($childPath))
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent);

        self::assertNull($resultQuery->findByPath($childPath . '.' . uniqid()));
    }

    #[Test]
    public function should_return_null_when_child_path_does_not_match(): void
    {
        $child = (new ResultBuilder())
            ->path(new Path(uniqid()))
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent);

        self::assertNull($resultQuery->findByPath(uniqid()));
    }

    #[Test]
    public function should_preserve_formatting_capabilities_after_find_by_id(): void
    {
        $renderer = new TestingMessageRenderer();
        $messageFormatter = new TestingStringFormatter(uniqid());
        $fullMessageFormatter = new TestingStringFormatter(uniqid());

        $childId = uniqid();
        $child = (new ResultBuilder())
            ->id($childId)
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->id(uniqid())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery(
            $parent,
            renderer: $renderer,
            messageFormatter: $messageFormatter,
            fullMessageFormatter: $fullMessageFormatter,
        );

        $found = $resultQuery->findById($childId);

        self::assertNotNull($found);
        self::assertSame($messageFormatter->format($child, $renderer, []), $found->getMessage());
        self::assertSame($fullMessageFormatter->format($child, $renderer, []), $found->getFullMessage());
    }

    #[Test]
    public function should_preserve_formatting_capabilities_after_find_by_name(): void
    {
        $renderer = new TestingMessageRenderer();
        $messagesFormatter = new TestingArrayFormatter();

        $childName = uniqid();
        $child = (new ResultBuilder())
            ->name($childName)
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->name(uniqid())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery(
            $parent,
            renderer: $renderer,
            messagesFormatter: $messagesFormatter,
        );

        $found = $resultQuery->findByName($childName);

        self::assertNotNull($found);
        self::assertSame($messagesFormatter->format($child, $renderer, []), $found->getMessages());
    }

    #[Test]
    public function should_preserve_formatting_capabilities_after_find_by_path(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $childPath = uniqid();
        $child = (new ResultBuilder())
            ->path(new Path($childPath))
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByPath($childPath);

        self::assertNotNull($found);
        self::assertSame($formatter->format($child, $renderer, []), (string) $found);
    }

    #[Test]
    public function should_find_by_path_with_wildcard(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $childPath = uniqid();
        $parentPath = uniqid();

        $child = (new ResultBuilder())
            ->path(new Path($childPath, new Path($parentPath)))
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByPath('*.' . $childPath);

        self::assertNotNull($found);
        self::assertSame($formatter->format($child, $renderer, []), (string) $found);
    }

    #[Test]
    public function should_find_by_path_with_wildcard_at_end(): void
    {
        $renderer = new TestingMessageRenderer();
        $formatter = new TestingStringFormatter(uniqid());

        $parentPath = uniqid();
        $child = (new ResultBuilder())
            ->path(new Path(uniqid(), new Path($parentPath)))
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent, renderer: $renderer, messageFormatter: $formatter);

        $found = $resultQuery->findByPath($parentPath . '.*');

        self::assertNotNull($found);
        self::assertSame($formatter->format($child, $renderer, []), (string) $found);
    }

    #[Test]
    public function should_return_null_when_path_with_wildcard_does_not_match(): void
    {
        $child = (new ResultBuilder())
            ->path(new Path(uniqid()))
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent);

        self::assertNull($resultQuery->findByPath(uniqid() . '.*'));
    }

    #[Test]
    public function should_return_null_when_path_length_does_not_match(): void
    {
        $child = (new ResultBuilder())
            ->path(new Path(uniqid()))
            ->hasPassed(false)
            ->build();

        $parent = (new ResultBuilder())
            ->hasPassed(false)
            ->children($child)
            ->build();

        $resultQuery = $this->createResultQuery($parent);

        self::assertNull($resultQuery->findByPath('*.*'));
    }

    private function createResultQuery(
        Result $result,
        TestingMessageRenderer|null $renderer = null,
        TestingStringFormatter|null $messageFormatter = null,
        TestingStringFormatter|null $fullMessageFormatter = null,
        TestingArrayFormatter|null $messagesFormatter = null,
    ): ResultQuery {
        return new ResultQuery(
            $result,
            $renderer ?? new TestingMessageRenderer(),
            $messageFormatter ?? new TestingStringFormatter(),
            $fullMessageFormatter ?? new TestingStringFormatter(),
            $messagesFormatter ?? new TestingArrayFormatter(),
            [],
        );
    }
}
