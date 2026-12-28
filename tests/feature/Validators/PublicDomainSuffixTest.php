<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class PublicDomainSuffixTest extends TestCase
{
    #[Test]
    public function should_render_message_when_value_is_not_a_public_domain_suffix(): void
    {
        self::assertSame(
            '"invalid.com" must be a public domain suffix',
            self::catch(fn() => v::publicDomainSuffix()->assert('invalid.com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_value_is_an_exact_psl_rule_on_negated_rule(): void
    {
        self::assertSame(
            '"co.uk" must not be a public domain suffix',
            self::catch(fn() => v::not(v::publicDomainSuffix())->assert('co.uk'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_value_is_a_psl_rule_in_uppercase_on_negated_rule(): void
    {
        self::assertSame(
            '"CO.UK" must not be a public domain suffix',
            self::catch(fn() => v::not(v::publicDomainSuffix())->assert('CO.UK'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_value_matches_a_wildcard_rule_on_negated_rule(): void
    {
        self::assertSame(
            '- "co.ck" must not be a public domain suffix',
            self::catch(fn() => v::not(v::publicDomainSuffix())->assert('co.ck'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_value_is_a_wildcard_exception(): void
    {
        self::assertSame(
            '- "www.ck" must be a public domain suffix',
            self::catch(fn() => v::publicDomainSuffix()->assert('www.ck'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_value_is_a_private_suffix_entry_on_negated_rule(): void
    {
        self::assertSame(
            '"blogspot.com" must not be a public domain suffix',
            self::catch(fn() => v::not(v::publicDomainSuffix())->assert('blogspot.com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_value_is_a_tld_only(): void
    {
        self::assertSame(
            '"tk" must be a public domain suffix',
            self::catch(fn() => v::publicDomainSuffix()->assert('tk'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_value_is_an_idn_psl_rule_on_negated_rule(): void
    {
        self::assertSame(
            '"個人.香港" must not be a public domain suffix',
            self::catch(fn() => v::not(v::publicDomainSuffix())->assert('個人.香港'))->getMessage(),
        );
    }
}
