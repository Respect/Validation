<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use ReflectionClass;
use Respect\Validation\Helpers\DataLoader;
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('validator')]
#[CoversClass(PublicDomainSuffix::class)]
final class PublicDomainSuffixTest extends TestCase
{
    protected function setUp(): void
    {
        $this->setDataLoaderCache([]);
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new PublicDomainSuffix(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new PublicDomainSuffix(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [''],
            ['co.uk'],
            ['CO.UK'],
            ['co.ck'],
            ['com.br'],
            ['blogspot.com'],
            ['ทหาร.ไทย'],
            ['個人.香港'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [[]],
            [null],
            [new stdClass()],
            ['NONONONONONONONONON'],
            ['NONONONONONONONONON.uk'],
            ['invalid.com'],
            ['www.ck'],
            ['nom.br'],
            ['tk'],
        ];
    }

    #[Test]
    public function should_reject_input_with_empty_tld(): void
    {
        self::assertInvalidInput(new PublicDomainSuffix(), 'co.');
    }

    #[Test]
    public function should_fallback_to_unicode_when_ascii_normalization_fails(): void
    {
        $this->setDataLoaderCache([
            'domain/public-suffix/ZZTEST.php' => [
                'rules' => [],
                'wildcards' => [],
                'exceptions' => [],
            ],
        ]);

        self::assertInvalidInput(new PublicDomainSuffix(), 'a..zztest');
    }

    #[Test]
    public function should_validate_using_unicode_rule_on_second_pass(): void
    {
        $this->setDataLoaderCache([
            'domain/public-suffix/XN--J6W193G.php' => [
                'rules' => ['個人.香港'],
                'wildcards' => [],
                'exceptions' => [],
            ],
        ]);

        self::assertValidInput(new PublicDomainSuffix(), '個人.香港');
    }

    #[Test]
    public function should_validate_parent_of_exception_and_ignore_malformed_exception_rule(): void
    {
        $this->setDataLoaderCache([
            'domain/public-suffix/ZZTEST.php' => [
                'rules' => [],
                'wildcards' => ['CITY.ZZTEST'],
                'exceptions' => ['MALFORMED', 'A.CITY.ZZTEST'],
            ],
        ]);

        self::assertValidInput(new PublicDomainSuffix(), 'city.zztest');
    }

    /** @param array<string, array{rules: list<string>, wildcards: list<string>, exceptions: list<string>}> $cache */
    private function setDataLoaderCache(array $cache): void
    {
        $reflection = new ReflectionClass(DataLoader::class);
        $property = $reflection->getProperty('runtimeCache');
        $property->setValue(null, $cache);
    }
}
