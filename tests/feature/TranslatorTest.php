<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\ContainerRegistry;
use Respect\Validation\Message\TemplateRegistry;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use Respect\Validation\Validators as vs;
use Symfony\Component\Translation\Loader\ArrayLoader;
use Symfony\Component\Translation\Translator;
use Symfony\Contracts\Translation\TranslatorInterface;

final class TranslatorTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();

        $templates = new TemplateRegistry();
        $translator = new Translator('pt_BR');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource(
            'array',
            [
                // Directly translating validator messages
                $templates->get(vs\AllOf::class, vs\AllOf::TEMPLATE_ALL)->default => 'Todas as regras requeridas devem passar para {{subject}}',
                $templates->get(vs\Length::class)->default => 'O comprimento de',
                $templates->get(vs\StringVal::class)->default => '{{subject}} deve ser uma string',
                $templates->get(vs\Between::class)->default => '{{subject}} deve possuir de {{minValue}} a {{maxValue}} caracteres',
                $templates->get(vs\Phone::class, vs\Phone::TEMPLATE_FOR_COUNTRY)->default => '{{subject}} deve ser um número de telefone válido para o país {{countryName|trans}}',
                $templates->get(vs\DateTimeDiff::class)->default => 'O número de {{type|trans}} entre agora e',
                $templates->get(vs\Equals::class)->default => '{{subject}} deve ser igual a {{compareTo}}',

                // Custom templates set during runtime
                'Your name must be {{haystack|list:or}}' => 'Seu nome deve ser {{haystack|list:or}}',
                '{{haystack|list:and}} are the only possible names' => '{{haystack|list:and}} são os únicos nomes possíveis',

                // Miscellaneous translations
                'United States' => 'Estados Unidos',
                'years' => 'anos',
                'or' => 'ou',
                'and' => 'e',
            ],
            'pt_BR',
        );
        $container = ContainerRegistry::createContainer();
        $container->set(TranslatorInterface::class, $translator);

        ContainerRegistry::setContainer($container);
    }

    public static function tearDownAfterClass(): void
    {
        parent::tearDownAfterClass();

        ContainerRegistry::setContainer(ContainerRegistry::createContainer());
    }

    #[Test]
    public function should_render_full_message_with_various_translations(): void
    {
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Todas as regras requeridas devem passar para `[]`
              - `[]` deve ser uma string
              - O comprimento de `[]` deve possuir de 2 a 15 caracteres
              - `[]` deve ser um número de telefone válido para o país Estados Unidos
            FULL_MESSAGE,
            self::catch(fn() => v::stringType()->lengthBetween(2, 15)->phone('US')->assert([]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_date_time_diff_is_translated(): void
    {
        self::assertSame(
            'O número de anos entre agora e "1972-02-09" deve ser igual a 2',
            self::catch(fn() => v::dateTimeDiff('years', v::equals(2))->assert('1972-02-09'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_using_list_or(): void
    {
        self::assertSame(
            'Seu nome deve ser "Respect" ou "Validation"',
            self::catch(fn() => v::templated('Your name must be {{haystack|list:or}}', v::in(['Respect', 'Validation']))->assert(''))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_using_list_and(): void
    {
        self::assertSame(
            '"Respect" e "Validation" são os únicos nomes possíveis',
            self::catch(fn() => v::templated('{{haystack|list:and}} are the only possible names', v::in(['Respect', 'Validation']))->assert(''))->getMessage(),
        );
    }
}
