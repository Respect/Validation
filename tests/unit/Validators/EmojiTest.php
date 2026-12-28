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
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('validator')]
#[CoversClass(Emoji::class)]
final class EmojiTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Emoji(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Emoji(), $input);
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            // Basic categories
            'Smileys & People' => ['🤣'],
            'Animals & Nature' => ['🐵'],
            'Food & Drink' => ['🍎'],
            'Travel & Places' => ['⛰️'],
            'Activities' => ['🎈'],
            'Objects' => ['📢'],

            // Skin tone modifiers
            'Backhand Index Pointing Right with modifier' => ['👉🏿'],
            'Santa Claus with modifier' => ['🎅🏾'],
            'Man Frowning with modifier' => ['🙍🏻‍♂️'],
            'Woman with skin tone' => ['👩🏽'],

            // Symbols from various Unicode versions
            'Symbols from Unicode 4.0' => ['⚠️'],
            'Symbols from Unicode 6.0' => ['✅'],
            'Symbols from Unicode 7.0' => ['⏺️'],

            // Flags
            'Flags Emoji 1.0' => ['🇹🇳'],
            'Flags Emoji 4.0' => ['🏳️‍🌈'],
            'Flags Emoji 5.0' => ['🏴󠁧󠁢󠁥󠁮󠁧󠁿'],
            'Flags Emoji 11.0' => ['🏴‍☠️'],
            'Country flag USA' => ['🇺🇸'],
            'Country flag Japan' => ['🇯🇵'],
            'Scotland subdivision flag' => ['🏴󠁧󠁢󠁳󠁣󠁴󠁿'],
            'Wales subdivision flag' => ['🏴󠁧󠁢󠁷󠁬󠁳󠁿'],

            // Keycap sequences
            'Keycap digit one' => ['1️⃣'],
            'Keycap digit zero' => ['0️⃣'],
            'Keycap hash' => ['#️⃣'],
            'Keycap asterisk' => ['*️⃣'],

            // ZWJ sequences - families
            'Family man woman girl boy' => ['👨‍👩‍👧‍👦'],
            'Couple with heart' => ['👩‍❤️‍👨'],
            'Kiss' => ['👩‍❤️‍💋‍👨'],

            // ZWJ sequences - professions
            'Woman health worker' => ['👩‍⚕️'],
            'Man technologist' => ['👨‍💻'],
            'Woman firefighter' => ['👩‍🚒'],

            // Emoji 13.0 (2020)
            'Emoji 13.0 Smiling Face with Tear' => ['🥲'],
            'Emoji 13.0 Ninja' => ['🥷'],
            'Emoji 13.0 Anatomical Heart' => ['🫀'],
            'Emoji 13.0 Lungs' => ['🫁'],
            'Emoji 13.0 Pinched Fingers' => ['🤌'],
            'Emoji 13.0 Beaver' => ['🦫'],
            'Emoji 13.0 Polar Bear' => ['🐻‍❄️'],

            // Emoji 13.1 (2021)
            'Emoji 13.1 Heart on Fire' => ['❤️‍🔥'],
            'Emoji 13.1 Mending Heart' => ['❤️‍🩹'],
            'Emoji 13.1 Face Exhaling' => ['😮‍💨'],
            'Emoji 13.1 Face in Clouds' => ['😶‍🌫️'],
            'Emoji 13.1 Woman with Beard' => ['🧔‍♀️'],

            // Emoji 14.0 (2021)
            'Emoji 14.0 Melting Face' => ['🫠'],
            'Emoji 14.0 Saluting Face' => ['🫡'],
            'Emoji 14.0 Face with Open Eyes and Hand Over Mouth' => ['🫢'],
            'Emoji 14.0 Face with Peeking Eye' => ['🫣'],
            'Emoji 14.0 Dotted Line Face' => ['🫥'],
            'Emoji 14.0 Biting Lip' => ['🫦'],
            'Emoji 14.0 Coral' => ['🪸'],
            'Emoji 14.0 Lotus' => ['🪷'],

            // Emoji 15.0 (2022)
            'Emoji 15.0 Shaking Face' => ['🫨'],
            'Emoji 15.0 Pink Heart' => ['🩷'],
            'Emoji 15.0 Light Blue Heart' => ['🩵'],
            'Emoji 15.0 Grey Heart' => ['🩶'],
            'Emoji 15.0 Moose' => ['🫎'],
            'Emoji 15.0 Donkey' => ['🫏'],
            'Emoji 15.0 Wing' => ['🪽'],
            'Emoji 15.0 Goose' => ['🪿'],
            'Emoji 15.0 Jellyfish' => ['🪼'],
            'Emoji 15.0 Hyacinth' => ['🪻'],
            'Emoji 15.0 Pea Pod' => ['🫛'],
            'Emoji 15.0 Folding Hand Fan' => ['🪭'],
            'Emoji 15.0 Hair Pick' => ['🪮'],
            'Emoji 15.0 Maracas' => ['🪇'],
            'Emoji 15.0 Flute' => ['🪈'],
            'Emoji 15.0 Khanda' => ['🪯'],

            // Emoji 15.1 (2023)
            'Emoji 15.1 Head Shaking Horizontally' => ['🙂‍↔️'],
            'Emoji 15.1 Head Shaking Vertically' => ['🙂‍↕️'],
            'Emoji 15.1 Phoenix' => ['🐦‍🔥'],
            'Emoji 15.1 Lime' => ['🍋‍🟩'],
            'Emoji 15.1 Brown Mushroom' => ['🍄‍🟫'],

            // Emoji 16.0 (2024)
            'Emoji 16.0 Face with Bags Under Eyes' => ['🫟'],
            'Emoji 16.0 Fingerprint' => ['🪬'],
            'Emoji 16.0 Leafless Tree' => ['🪾'],
            'Emoji 16.0 Root Vegetable' => ['🫜'],
            'Emoji 16.0 Harp' => ['🪉'],
            'Emoji 16.0 Shovel' => ['🪏'],

            // Multiple emojis in sequence
            'Multiple basic emojis' => ['😀😃😄'],
            'Multiple flags' => ['🇺🇸🇬🇧🇯🇵'],
            'Multiple keycaps' => ['1️⃣2️⃣3️⃣'],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'Numbers' => ['0123456789'],
            'Alpha' => ['ABCDEFGHIKLMNOPQRSTVXYZabcdefghiklmnopqrstvxyz'],
            'Symbols' => ['&"\'(-_)@-*/+.'],
            'Unicode symbols' => ['çàéè⁊ǷÞÐÆ'],
            'Arabic' => ['ضصثقفغعهخحجشسيبلاتنمكطئءؤرلاىةوزظذ'],
            'Russian' => ['русский'],
            'Japanese' => ['ろぬふあうえおやゆよわ゛へちついすかんなにらせれせ゜たqとしはきくまのりもろむてさそひこみねるめ!'],
            'Mixed with text' => ['this is a pizza 🍕'],
            'Emoji with trailing newline' => ["😀\n"],
            'Array' => [[]],
            'Bool' => [true],
            'Object' => [new stdClass()],
        ];
    }
}
