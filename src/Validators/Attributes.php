<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Fabio Ribeiro <faabiosr@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Composable;
use Respect\Validation\BypassResolver;
use Respect\Validation\Resolvers\CompositeReflectionClassResolver;
use Respect\Validation\Resolvers\CompositeReflectionPropertyResolver;
use Respect\Validation\Resolvers\DeclaredTypeReflectionPropertyResolver;
use Respect\Validation\Resolvers\ExplicitAttributeReflectionClassResolver;
use Respect\Validation\Resolvers\ExplicitAttributeReflectionPropertyResolver;
use Respect\Validation\Resolvers\PropertiesReflectionClassResolver;
use Respect\Validation\Resolvers\ReflectionClassResolver;
use Respect\Validation\Id;
use Respect\Validation\Message\Template;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Result;
use Respect\Validation\Validator;
use Respect\Validation\Validators\Core\Reducer;
use WeakMap;

#[Composable(without: [All::class, Key::class, Property::class, Not::class, UndefOr::class])]
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Template(
    '{{subject}} must not contain a circular reference',
    '{{subject}} must contain a circular reference',
    Attributes::TEMPLATE_CIRCULAR_REFERENCE,
)]
final class Attributes implements Validator
{
    public const string TEMPLATE_CIRCULAR_REFERENCE = '__circular_reference__';

    /** @var WeakMap<object, true> */
    private WeakMap $visited;

    private ReflectionClassResolver $classExtractor;

    public function __construct(
        ReflectionClassResolver|null $reflectionClassResolver = null,
    ) {
        $resolver = new BypassResolver();
        $reflectionProvider = new ReflectionProvider();
        $this->classExtractor = $reflectionClassResolver ?? new CompositeReflectionClassResolver(
            new ExplicitAttributeReflectionClassResolver($resolver, $reflectionProvider),
            new PropertiesReflectionClassResolver(
                new CompositeReflectionPropertyResolver(
                    new ExplicitAttributeReflectionPropertyResolver($resolver, $reflectionProvider),
                    new DeclaredTypeReflectionPropertyResolver(),
                ),
                $reflectionProvider,
            ),
        );
        $this->visited = new WeakMap();
    }

    public function evaluate(mixed $input): Result
    {
        $id = new Id('attributes');
        $objectType = (new ObjectType())->evaluate($input);
        if (!$objectType->hasPassed) {
            return $objectType->withId($id);
        }

        if ($this->visited->offsetExists($input)) {
            return Result::failed($input, $this, [], self::TEMPLATE_CIRCULAR_REFERENCE)->withId($id);
        }

        $this->visited->offsetSet($input, true);

        $validators = $this->classExtractor->resolve($input::class, [self::class => $this]);
        if ($validators === []) {
            return (new AlwaysValid())->evaluate($input)->withId($id);
        }

        return (new Reducer(...$validators))->evaluate($input)->withId($id);
    }

    /** @return list<string> */
    public function __sleep(): array
    {
        return ['classExtractor'];
    }

    public function __wakeup(): void
    {
        $this->visited = new WeakMap();
    }
}
