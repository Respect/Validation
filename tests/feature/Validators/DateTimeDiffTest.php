<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class DateTimeDiffTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_type_is_years(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('years', v::equals(2))->assert('1 year ago'));

        self::assertSame(
            'The number of years between now and "1 year ago" must be equal to 2',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The number of years between now and "1 year ago" must be equal to 2',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['dateTimeDiffEquals' => 'The number of years between now and "1 year ago" must be equal to 2'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_type_is_months(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('months', v::equals(3))->assert('2 months ago'));

        self::assertSame(
            'The number of months between now and "2 months ago" must be equal to 3',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The number of months between now and "2 months ago" must be equal to 3',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['dateTimeDiffEquals' => 'The number of months between now and "2 months ago" must be equal to 3'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_type_is_days(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('days', v::equals(4))->assert('3 days ago'));

        self::assertSame(
            'The number of days between now and "3 days ago" must be equal to 4',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The number of days between now and "3 days ago" must be equal to 4',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['dateTimeDiffEquals' => 'The number of days between now and "3 days ago" must be equal to 4'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_type_is_hours(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('hours', v::equals(5))->assert('4 hours ago'));

        self::assertSame(
            'The number of hours between now and "4 hours ago" must be equal to 5',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The number of hours between now and "4 hours ago" must be equal to 5',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['dateTimeDiffEquals' => 'The number of hours between now and "4 hours ago" must be equal to 5'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_type_is_minutes(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('minutes', v::equals(6))->assert('5 minutes ago'));

        self::assertSame(
            'The number of minutes between now and "5 minutes ago" must be equal to 6',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The number of minutes between now and "5 minutes ago" must be equal to 6',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['dateTimeDiffEquals' => 'The number of minutes between now and "5 minutes ago" must be equal to 6'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_type_is_microseconds(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('microseconds', v::equals(7))->assert('6 microseconds ago'));

        self::assertSame(
            'The number of microseconds between now and "6 microseconds ago" must be equal to 7',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The number of microseconds between now and "6 microseconds ago" must be equal to 7',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['dateTimeDiffEquals' => 'The number of microseconds between now and "6 microseconds ago" must be equal to 7'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_a_custom_format_is_used(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('years', v::lessThan(8), 'd/m/Y')->assert('09/12/1988'));

        self::assertMatchesRegularExpression(
            '|The number of years between "\d+/\d+/\d+" and "09/12/1988" must be less than 8|',
            $exception->getMessage(),
        );
        self::assertMatchesRegularExpression(
            '|- The number of years between "\d+/\d+/\d+" and "09/12/1988" must be less than 8|',
            $exception->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_input_is_not_a_parseable_date(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('years', v::equals(2))->assert('not a date'));

        self::assertSame(
            'For comparison with now, "not a date" must be a datetime',
            $exception->getMessage(),
        );
        self::assertSame(
            '- For comparison with now, "not a date" must be a datetime',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['dateTimeDiffEquals' => 'For comparison with now, "not a date" must be a datetime'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_input_is_in_an_incorrect_format(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('years', v::equals(2), 'Y-m-d')->assert('1 year ago'));

        self::assertMatchesRegularExpression(
            '/For comparison with \d+-\d+-\d+, "1 year ago" must be a datetime in the format \d+-\d+-\d+/',
            $exception->getMessage(),
        );
        self::assertMatchesRegularExpression(
            '/- For comparison with \d+-\d+-\d+, "1 year ago" must be a datetime in the format \d+-\d+-\d+/',
            $exception->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_a_custom_now_is_used(): void
    {
        $exception = self::catch(
            fn() => v::dateTimeDiff('years', v::lessThan(9), null, new DateTimeImmutable())->assert('09/12/1988'),
        );

        self::assertMatchesRegularExpression(
            '/The number of years between "\d+-\d+-\d+ \d+:\d+:\d+.\d+" and "09\/12\/1988" must be less than 9/',
            $exception->getMessage(),
        );
        self::assertMatchesRegularExpression(
            '/- The number of years between "\d+-\d+-\d+ \d+:\d+:\d+.\d+" and "09\/12\/1988" must be less than 9/',
            $exception->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_a_custom_template_is_used(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('years', v::templated('Custom template', v::equals(2)))->assert('1 year ago'));

        self::assertSame('Custom template', $exception->getMessage());
        self::assertSame('- Custom template', $exception->getFullMessage());
        self::assertSame(['equals' => 'Custom template'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_wrapped_by_not(): void
    {
        $exception = self::catch(fn() => v::not(v::dateTimeDiff('years', v::lessThan(8)))->assert('7 year ago'));

        self::assertSame(
            'The number of years between now and "7 year ago" must not be less than 8',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The number of years between now and "7 year ago" must not be less than 8',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notDateTimeDiffLessThan' => 'The number of years between now and "7 year ago" must not be less than 8'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_wrapping_not(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('years', v::not(v::lessThan(9)))->assert('8 year ago'));

        self::assertSame(
            'The number of years between now and "8 year ago" must not be less than 9',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The number of years between now and "8 year ago" must not be less than 9',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['dateTimeDiffNotLessThan' => 'The number of years between now and "8 year ago" must not be less than 9'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_wrapped_with_a_custom_template(): void
    {
        $exception = self::catch(
            fn() => v::dateTimeDiff('years', v::templated('Wrapped with custom template', v::equals(2)))->assert('1 year ago'),
        );

        self::assertSame('Wrapped with custom template', $exception->getMessage());
        self::assertSame('- Wrapped with custom template', $exception->getFullMessage());
        self::assertSame(['equals' => 'Wrapped with custom template'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_wrapper_has_a_custom_template(): void
    {
        $exception = self::catch(
            fn() => v::templated('Wrapper with custom template', v::dateTimeDiff('years', v::equals(2)))->assert('1 year ago'),
        );

        self::assertSame('Wrapper with custom template', $exception->getMessage());
        self::assertSame('- Wrapper with custom template', $exception->getFullMessage());
        self::assertSame(
            ['dateTimeDiffEquals' => 'Wrapper with custom template'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_without_an_adjacent_result(): void
    {
        $exception = self::catch(fn() => v::dateTimeDiff('years', v::positive()->between(2, 5))->assert('1 year ago + 1 minute'));

        self::assertSame(
            'The number of years between now and "1 year ago + 1 minute" must be a positive number',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "1 year ago + 1 minute" must pass all the rules
              - The number of years between now and "1 year ago + 1 minute" must be a positive number
              - The number of years between now and "1 year ago + 1 minute" must be between 2 and 5
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"1 year ago + 1 minute" must pass all the rules',
                'dateTimeDiffPositive'
                    => 'The number of years between now and "1 year ago + 1 minute" must be a positive number',
                'dateTimeDiffBetween'
                    => 'The number of years between now and "1 year ago + 1 minute" must be between 2 and 5',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_without_an_adjacent_result_with_templates(): void
    {
        $templates = [
            'dateTimeDiff' => [
                'positive' => 'Interval must be a positive number',
                'between' => 'Interval must be between 2 and 5',
            ],
        ];

        $validator = v::dateTimeDiff('years', v::positive()->between(2, 5));

        $exception = self::catch(fn() => $validator->assert('1 year ago + 1 minute', $templates));

        self::assertSame(
            'The number of years between now and "1 year ago + 1 minute" must be a positive number',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "1 year ago + 1 minute" must pass all the rules
              - The number of years between now and "1 year ago + 1 minute" must be a positive number
              - The number of years between now and "1 year ago + 1 minute" must be between 2 and 5
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '"1 year ago + 1 minute" must pass all the rules',
                'dateTimeDiffPositive'
                    => 'The number of years between now and "1 year ago + 1 minute" must be a positive number',
                'dateTimeDiffBetween'
                    => 'The number of years between now and "1 year ago + 1 minute" must be between 2 and 5',
            ],
            $exception->getMessages(),
        );
    }
}
