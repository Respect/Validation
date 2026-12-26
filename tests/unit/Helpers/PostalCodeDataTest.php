<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Mradul Singh <msingh@dealmeridian.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Helpers;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use function preg_match;
use function sprintf;

#[CoversClass(DataLoader::class)]
final class PostalCodeDataTest extends TestCase
{
    #[Test]
    public function shouldHaveCompilablePatternsForEveryCountryCode(): void
    {
        $data = DataLoader::load('postal-code.php');

        foreach ($data as $countryCode => $patterns) {
            self::assertIsArray($patterns, sprintf('Country "%s" has invalid postal code patterns', $countryCode));
            foreach ($patterns as $body) {
                self::assertIsString($body);
                self::assertNotFalse(
                    @preg_match('/\A(?:' . $body . ')\z/', ''),
                    sprintf('Country "%s" stores a pattern that does not compile', $countryCode),
                );
            }
        }
    }

    #[Test]
    public function shouldStoreSpacesInsteadOfWhitespaceClassesInEveryPattern(): void
    {
        $data = DataLoader::load('postal-code.php');

        foreach ($data as $countryCode => $patterns) {
            foreach ($patterns as $body) {
                self::assertStringNotContainsString(
                    '\s',
                    $body,
                    sprintf('Country "%s" stores a whitespace class in a postal code pattern', $countryCode),
                );
            }
        }
    }
}
