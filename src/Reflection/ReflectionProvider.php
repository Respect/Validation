<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Reflection;

use AllowDynamicProperties;
use ReflectionClass;
use ReflectionObject;
use ReflectionProperty;
use WeakMap;

use function array_combine;
use function array_key_exists;
use function array_map;
use function get_parent_class;

/**
 * Provides memoized reflection classes for objects and class-strings.
 *
 * Reflection is comparatively expensive, and several hot paths in this
 * library re-reflect on every call (e.g. per-property during a validation
 * walk). This provider hands out a single {@see ReflectionClass} per
 * class-string and caches per-instance dynamic properties via a
 * {@see WeakMap}, so callers pay the reflection cost once.
 *
 * Declared properties are class-level and safe to cache by class-string.
 * Dynamic properties (added at runtime to a {@see \stdClass} or
 * <code>#[\AllowDynamicProperties]</code> instance) are per-object and
 * cannot share the class cache; they are cached per object identity
 * instead.
 */
final class ReflectionProvider
{
    /** @var array<class-string, array{
     *     reflection: ReflectionClass<*>,
     *     properties?: array<string, ReflectionProperty>,
     *     inheritedProperties?: array<string, ReflectionProperty>,
     *     allowsDynamicProperties?: bool,
     *     parent?: ReflectionClass<*>,
     *  }> */
    private array $memory = [];

    /** @var WeakMap<object, array<string, ReflectionProperty>> */
    private WeakMap $objectProperties;

    public function __construct()
    {
        $this->objectProperties = new WeakMap();
    }

    /**
     * @param class-string $class
     *
     * @return array<string, ReflectionProperty>
     */
    public function getProperties(string $class): array
    {
        if (!array_key_exists('properties', $this->memory[$class] ?? [])) {
            $reflection = $this->getClass($class);
            $properties = $reflection->getProperties();
            $this->memory[$class]['properties'] = array_combine(
                array_map(static fn(ReflectionProperty $property) => $property->getName(), $properties),
                $properties,
            );
        }

        return $this->memory[$class]['properties'];
    }

    /** @param class-string $class */
    public function getProperty(string $class, string $property): ReflectionProperty|null
    {
        return $this->getProperties($class)[$property] ?? null;
    }

    /**
     * Returns all declared properties across the full class hierarchy,
     * keyed by property name.
     *
     * The result is memoized per class-string. Child properties shadow
     * parent properties with the same name (PHP's `+` array operator
     * semantics), matching the behavior of {@see ReflectionClass::getProperties()}
     * which includes inherited properties.
     *
     * @param class-string $class
     *
     * @return array<string, ReflectionProperty>
     */
    public function getInheritedProperties(string $class): array
    {
        if (!array_key_exists('inheritedProperties', $this->memory[$class] ?? [])) {
            $properties = [];
            $current = $class;
            while ($current) {
                $properties += $this->getProperties($current);
                $current = get_parent_class($current) ?: null;
            }

            $this->memory[$class]['inheritedProperties'] = $properties;
        }

        return $this->memory[$class]['inheritedProperties'];
    }

    /**
     * Returns a property that exists on the object, whether declared on the
     * class or dynamically added at runtime.
     *
     * Declared properties are looked up via the memoized
     * {@see getInheritedProperties()} (which walks the class hierarchy once
     * and caches the merged set). Only when no declared property matches is
     * the per-instance dynamic-property cache consulted, which is backed by
     * a {@see ReflectionObject}.
     */
    public function getObjectProperty(object $object, string $property): ReflectionProperty|null
    {
        return $this->getInheritedProperties($object::class)[$property] ?? $this->getDynamicProperties($object)[$property] ?? null;
    }

    /**
     * @param class-string<T> $class
     *
     * @return ReflectionClass<T>
     *
     * @template T of object
     */
    public function getClass(string $class): ReflectionClass
    {
        if (!isset($this->memory[$class])) {
            $this->memory[$class] = ['reflection' => new ReflectionClass($class)];
        }

        return $this->memory[$class]['reflection'];
    }

    /**
     * @param class-string<T> $class
     *
     * @return ReflectionClass<T>
     *
     * @template T of object
     */
    public function getParent(string $class): ReflectionClass
    {
        if (!array_key_exists('parent', $this->memory[$class] ?? [])) {
            $reflection = $this->getClass($class);
            $this->memory[$class]['parent'] = $reflection->getParentClass();
        }

        return $this->memory[$class]['parent'];
    }

    /** @return array<string, ReflectionProperty> */
    private function getDynamicProperties(object $object): array
    {
        if (!isset($this->objectProperties[$object])) {
            $properties = [];
            if ($this->allowsDynamicProperties($object::class)) {
                foreach ((new ReflectionObject($object))->getProperties() as $property) {
                    if (!$property->isDynamic()) {
                        continue;
                    }

                    $properties[$property->getName()] = $property;
                }
            }

            $this->objectProperties[$object] = $properties;
        }

        return $this->objectProperties[$object];
    }

    /**
     * Checks whether the class (or any ancestor) is annotated with
     * {@see AllowDynamicProperties}, which is the only way — besides
     * {@see stdClass}, which carries the attribute natively — that PHP
     * permits dynamic properties on an instance.
     *
     * The result is memoized per class-string.
     *
     * @param class-string $class
     */
    private function allowsDynamicProperties(string $class): bool
    {
        if (!array_key_exists('allowsDynamicProperties', $this->memory[$class] ?? [])) {
            $allows = false;
            $current = $class;
            while ($current) {
                $reflection = $this->getClass($current);
                if ($reflection->getAttributes(AllowDynamicProperties::class) !== []) {
                    $allows = true;
                    break;
                }

                $current = get_parent_class($current) ?: null;
            }

            $this->memory[$class]['allowsDynamicProperties'] = $allows;
        }

        return $this->memory[$class]['allowsDynamicProperties'];
    }

    /** @return list<string> */
    public function __sleep(): array
    {
        return [];
    }

    public function __wakeup(): void
    {
        $this->memory = [];
        $this->objectProperties = new WeakMap();
    }
}
