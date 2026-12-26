<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Dev\Commands;

use Respect\Dev\Helpers\DataSaver;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

use function array_sum;
use function count;
use function file_get_contents;
use function in_array;
use function is_array;
use function is_int;
use function is_string;
use function json_decode;
use function preg_match_all;
use function sprintf;

#[AsCommand(
    name: 'update:iban-country-lengths',
    description: 'Update the list of ISO 13616 registry country lengths in the Iban validator',
)]
final class UpdateIbanCountryLengthsCommand extends Command
{
    /**
     * Territories whose accounts use the format of another country, like
     * French Guiana with France, or the Isle of Man with the United
     * Kingdom. They have no format registered in the ISO 13616 registry.
     */
    private const array TERRITORIES = [
        'AX',
        'BL',
        'GF',
        'GG',
        'GP',
        'IM',
        'JE',
        'MF',
        'MQ',
        'NC',
        'PF',
        'PM',
        'RE',
        'TF',
        'WF',
        'YT',
    ];

    /**
     * Countries whose lengths are known and stable, used to detect changes
     * in the source registry and parsing mistakes.
     */
    private const array EXPECTED_LENGTHS = [
        'BR' => 29,
        'CR' => 22,
        'DE' => 22,
        'FK' => 18,
        'FR' => 27,
        'GB' => 22,
        'RU' => 33,
    ];

    /**
     * The IBAN registry that the schwifty library generates from the
     * official SWIFT specification.
     */
    // phpcs:disable Generic.Files.LineLength.TooLong
    private const string REGISTRY_URL = 'https://raw.githubusercontent.com/mdomke/schwifty/master/schwifty/iban_registry/generated.json';
    // phpcs:enable Generic.Files.LineLength.TooLong

    public function __construct(
        private readonly DataSaver $dataSaver,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Updating IBAN country lengths');

        // Download the registry
        $io->section('Downloading registry');
        $io->text(sprintf('Fetching from: %s', self::REGISTRY_URL));

        $registryContent = file_get_contents(self::REGISTRY_URL);
        if ($registryContent === false) {
            $io->error('Failed to download the IBAN registry');

            return Command::FAILURE;
        }

        $io->success('Downloaded successfully');

        // Process the registry
        $io->section('Processing IBAN countries');

        $countriesLengths = $this->parseCountriesLengths($registryContent, $io);
        if ($countriesLengths === null) {
            return Command::FAILURE;
        }

        $this->dataSaver->save(
            $countriesLengths,
            '(c) Martin Domke <https://github.com/mdomke/schwifty>',
            'MIT',
            'iban-country.php',
        );

        $io->success('Updated successfully');
        $io->text(sprintf('Total countries: %d', count($countriesLengths)));

        return Command::SUCCESS;
    }

    /** @return array<string, int>|null */
    private function parseCountriesLengths(string $registryContent, SymfonyStyle $io): array|null
    {
        $registry = json_decode($registryContent, true);
        if (!is_array($registry)) {
            $io->error('The IBAN registry is not a valid JSON document');

            return null;
        }

        $countriesLengths = [];
        foreach ($registry as $countryCode => $country) {
            if (in_array($countryCode, self::TERRITORIES, true)) {
                continue;
            }

            $length = $this->extractLength($countryCode, $country);
            if ($length === null) {
                $io->error(sprintf('Country "%s" has an inconsistent entry in the registry', $countryCode));

                return null;
            }

            $countriesLengths[$countryCode] = $length;
        }

        if (count($countriesLengths) < 80) {
            $io->error(sprintf('Expected at least 80 countries, got %d', count($countriesLengths)));

            return null;
        }

        foreach (self::EXPECTED_LENGTHS as $countryCode => $expectedLength) {
            $length = $countriesLengths[$countryCode] ?? null;
            if ($length !== $expectedLength) {
                $io->error(sprintf(
                    'Country "%s" has length %s, expected %d',
                    $countryCode,
                    $length === null ? 'no entry' : (string) $length,
                    $expectedLength,
                ));

                return null;
            }
        }

        return $countriesLengths;
    }

    /**
     * Extracts the IBAN length of a country, checking that the length, the
     * IBAN specification and the country code in the entry are consistent.
     */
    private function extractLength(string $countryCode, mixed $country): int|null
    {
        if (!is_array($country)) {
            return null;
        }

        $length = $country['iban_length'] ?? null;
        $specification = $country['iban_spec'] ?? null;
        $entryCountryCode = $country['country'] ?? null;

        if (!is_int($length) || !is_string($specification) || $entryCountryCode !== $countryCode) {
            return null;
        }

        preg_match_all('/(\d+)![nac]/', $specification, $specificationParts);
        if (preg_match_all('/^[A-Z]{2}(?:\d+![nac])+$/', $specification) !== 1) {
            return null;
        }

        if (array_sum($specificationParts[1]) + 2 !== $length) {
            return null;
        }

        return $length;
    }
}
