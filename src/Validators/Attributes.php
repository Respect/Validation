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
use Respect\Fluent\Attributes\Assurance;
use Respect\Fluent\Attributes\Composable;
use Respect\Parameter\Resolver;
use Respect\Validation\BypassResolver;
use Respect\Validation\Id;
use Respect\Validation\Message\Template;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Resolvers\CompositeReflectionClassResolver;
use Respect\Validation\Resolvers\CompositeReflectionPropertyResolver;
use Respect\Validation\Resolvers\DeclaredTypeReflectionPropertyResolver;
use Respect\Validation\Resolvers\ExplicitAttributeReflectionClassResolver;
use Respect\Validation\Resolvers\ExplicitAttributeReflectionPropertyResolver;
use Respect\Validation\Resolvers\PropertiesReflectionClassResolver;
use Respect\Validation\Resolvers\ReflectionClassResolver;
use Respect\Validation\Result;
use Respect\Validation\Validator;
use Respect\Validation\Validators\Core\Reducer;

use function spl_object_id;

#[Composable(without: [All::class, Key::class, Property::class, Not::class, UndefOr::class])]
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Template(
    '{{subject}} must not contain a circular reference',
    '{{subject}} must contain a circular reference',
    Attributes::TEMPLATE_CIRCULAR_REFERENCE,
)]
#[Assurance(type: 'object')]
final readonly class Attributes implements Validator
{
    public const string TEMPLATE_CIRCULAR_REFERENCE = '__circular_reference__';

    /** @var array<int, true> */
    private array $path;

    private readonly ReflectionProvider $reflectionProvider;

    private readonly ReflectionClassResolver $classExtractor;

    public function __construct(
        private readonly Resolver|null $resolver = null,
        ReflectionClassResolver|null $reflectionClassResolver = null,
    ) {
        $parameterResolver = $this->resolver ?? new BypassResolver();
        $this->reflectionProvider = new ReflectionProvider();
        $this->classExtractor = $reflectionClassResolver ?? new CompositeReflectionClassResolver(
            new ExplicitAttributeReflectionClassResolver($parameterResolver, $this->reflectionProvider),
            new PropertiesReflectionClassResolver(
                new CompositeReflectionPropertyResolver(
                    new ExplicitAttributeReflectionPropertyResolver($parameterResolver, $this->reflectionProvider),
                    new DeclaredTypeReflectionPropertyResolver(),
                ),
                $this->reflectionProvider,
            ),
        );
        $this->path = self::rootPath();
    }

    public function evaluate(mixed $input): Result
    {
        $id = new Id('attributes');
        $objectType = (new ObjectType())->evaluate($input);
        if (!$objectType->hasPassed) {
            return $objectType->withId($id);
        }

        $objectId = spl_object_id($input);
        if (isset($this->path[$objectId])) {
            return Result::failed($input, $this, [], self::TEMPLATE_CIRCULAR_REFERENCE)->withId($id);
        }

        $path = $this->path + [$objectId => true];
        $child = clone ($this, ['path' => $path]);

        $validators = $child->classExtractor->resolve(
            $child->reflectionProvider->getClass($input::class),
            [self::class => $child],
        );
        $rule = $validators === [] ? new AlwaysValid() : new Reducer(...$validators);

        return $rule->evaluate($input)->withId($id);
    }

    /** @return array<int, true> */
    private static function rootPath(): array
    {
        return [];
    }
}
