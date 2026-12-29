<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: dhyabi2 <dhyabi2@users.noreply.github.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Assurance;
use Respect\Validation\Message\Template;
use Respect\Validation\Validators\Core\Simple;

use function array_slice;
use function array_values;
use function bindec;
use function chr;
use function hash_equals;
use function is_string;
use function pack;
use function preg_match;
use function sprintf;
use function str_pad;
use function str_split;
use function strlen;
use function strpos;
use function strrev;
use function substr;
use function unpack;

use const PHP_INT_MAX;

/** @see https://docs.nano.org/integration-guides/the-basics/#account-public-address */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Template(
    '{{subject}} must be a Nano address',
    '{{subject}} must not be a Nano address',
)]
#[Assurance(type: 'string')]
final class NanoAddress extends Simple
{
    private const string ALPHABET = '13456789abcdefghijkmnopqrstuwxyz';

    private const array SIGMA = [
        [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15],
        [14, 10, 4, 8, 9, 15, 13, 6, 1, 12, 0, 2, 11, 7, 5, 3],
        [11, 8, 12, 0, 5, 2, 15, 13, 10, 14, 3, 6, 7, 1, 9, 4],
        [7, 9, 3, 1, 13, 12, 11, 14, 2, 6, 5, 10, 4, 0, 15, 8],
        [9, 0, 5, 7, 2, 4, 10, 15, 14, 1, 11, 12, 6, 8, 3, 13],
        [2, 12, 6, 10, 0, 11, 8, 3, 4, 13, 7, 5, 15, 14, 1, 9],
        [12, 5, 1, 15, 14, 13, 4, 10, 0, 7, 6, 3, 9, 2, 8, 11],
        [13, 11, 7, 14, 12, 1, 3, 9, 5, 0, 15, 4, 8, 6, 2, 10],
        [6, 15, 14, 9, 11, 3, 0, 8, 12, 2, 13, 7, 1, 4, 10, 5],
        [10, 2, 8, 4, 7, 6, 1, 5, 15, 11, 9, 14, 3, 12, 13, 0],
    ];

    public function isValid(mixed $input): bool
    {
        if (
            !is_string($input)
            || preg_match('/\A(?:nano|xrb)_([13][13456789abcdefghijkmnopqrstuwxyz]{59})\z/', $input, $matches) !== 1
        ) {
            return false;
        }

        // 60 base32 characters are 300 bits: 4 zero bits of padding, the 256-bit public key,
        // and a 40-bit checksum that is the 5-byte BLAKE2b hash of the key in reverse byte order.
        $bits = '';
        foreach (str_split($matches[1]) as $character) {
            $bits .= sprintf('%05b', strpos(self::ALPHABET, $character));
        }

        $bytes = '';
        foreach (str_split(substr($bits, 4), 8) as $byte) {
            $bytes .= chr((int) bindec($byte));
        }

        return hash_equals(strrev(self::blake2b(substr($bytes, 0, 32), 5)), substr($bytes, 32));
    }

    /**
     * BLAKE2b (RFC 7693) of a message of at most one block (128 bytes), unkeyed.
     *
     * Neither ext-hash nor libsodium offers it here: libsodium's generichash refuses
     * outputs shorter than 16 bytes, and a shorter output is a different hash, not a prefix.
     */
    private static function blake2b(string $message, int $length): string
    {
        $iv = [
            self::word(0x6a09e667, 0xf3bcc908),
            self::word(0xbb67ae85, 0x84caa73b),
            self::word(0x3c6ef372, 0xfe94f82b),
            self::word(0xa54ff53a, 0x5f1d36f1),
            self::word(0x510e527f, 0xade682d1),
            self::word(0x9b05688c, 0x2b3e6c1f),
            self::word(0x1f83d9ab, 0xfb41bd6b),
            self::word(0x5be0cd19, 0x137e2179),
        ];
        $h = $iv;
        $h[0] ^= 0x01010000 ^ $length;

        $v = [...$h, ...$iv];
        $v[12] ^= strlen($message);
        $v[14] = ~$v[14];

        /** @var list<int> $m */
        $m = array_values((array) unpack('P16', str_pad($message, 128, "\0")));

        for ($round = 0; $round < 12; ++$round) {
            $s = self::SIGMA[$round % 10];
            self::mix($v, 0, 4, 8, 12, $m[$s[0]], $m[$s[1]]);
            self::mix($v, 1, 5, 9, 13, $m[$s[2]], $m[$s[3]]);
            self::mix($v, 2, 6, 10, 14, $m[$s[4]], $m[$s[5]]);
            self::mix($v, 3, 7, 11, 15, $m[$s[6]], $m[$s[7]]);
            self::mix($v, 0, 5, 10, 15, $m[$s[8]], $m[$s[9]]);
            self::mix($v, 1, 6, 11, 12, $m[$s[10]], $m[$s[11]]);
            self::mix($v, 2, 7, 8, 13, $m[$s[12]], $m[$s[13]]);
            self::mix($v, 3, 4, 9, 14, $m[$s[14]], $m[$s[15]]);
        }

        for ($i = 0; $i < 8; ++$i) {
            $h[$i] ^= $v[$i] ^ $v[$i + 8];
        }

        return substr(pack('P8', ...array_slice($h, 0, 8)), 0, $length);
    }

    /** @param array<int, int> $v */
    private static function mix(array &$v, int $a, int $b, int $c, int $d, int $x, int $y): void
    {
        $v[$a] = self::add(self::add($v[$a], $v[$b]), $x);
        $v[$d] = self::rotr($v[$d] ^ $v[$a], 32);
        $v[$c] = self::add($v[$c], $v[$d]);
        $v[$b] = self::rotr($v[$b] ^ $v[$c], 24);
        $v[$a] = self::add(self::add($v[$a], $v[$b]), $y);
        $v[$d] = self::rotr($v[$d] ^ $v[$a], 16);
        $v[$c] = self::add($v[$c], $v[$d]);
        $v[$b] = self::rotr($v[$b] ^ $v[$c], 63);
    }

    /** Addition modulo 2^64 on PHP's signed integers, in 32-bit halves so nothing overflows to float. */
    private static function add(int $a, int $b): int
    {
        $low = ($a & 0xffffffff) + ($b & 0xffffffff);
        $high = (($a >> 32) & 0xffffffff) + (($b >> 32) & 0xffffffff) + ($low >> 32);

        return self::word($high & 0xffffffff, $low & 0xffffffff);
    }

    private static function rotr(int $x, int $n): int
    {
        return (($x >> $n) & (PHP_INT_MAX >> ($n - 1))) | ($x << (64 - $n));
    }

    private static function word(int $high, int $low): int
    {
        return ($high << 32) | $low;
    }
}
