<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use org\bovigo\vfs\content\LargeFileContent;
use org\bovigo\vfs\vfsStream;
use org\bovigo\vfs\vfsStreamDirectory;
use org\bovigo\vfs\vfsStreamFile;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\Stubs\StreamStub;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;
use stdClass;

final class SizeTest extends TestCase
{
    private vfsStreamDirectory $root;

    private vfsStreamFile $file2Kb;

    private vfsStreamFile $file2Mb;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = vfsStream::setup();

        $this->file2Kb = vfsStream::newFile('2kb.txt')
            ->withContent(LargeFileContent::withKilobytes(2))
            ->at($this->root);

        $this->file2Mb = vfsStream::newFile('3mb.txt')
            ->withContent(LargeFileContent::withMegabytes(3))
            ->at($this->root);
    }

    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::size('KB', v::lessThan(2))->assert($this->file2Kb->url()));

        self::assertSame(
            'The size in kilobytes of "vfs://root/2kb.txt" must be less than 2',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The size in kilobytes of "vfs://root/2kb.txt" must be less than 2',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['sizeLessThan' => 'The size in kilobytes of "vfs://root/2kb.txt" must be less than 2'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_input_has_a_wrong_type(): void
    {
        $exception = self::catch(fn() => v::size('KB', v::lessThan(2))->assert(new stdClass()));

        self::assertSame(
            '`stdClass {}` must be a filename, an instance of SplFileInfo or a PSR-7 interface',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `stdClass {}` must be a filename, an instance of SplFileInfo or a PSR-7 interface',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['sizeLessThan' => '`stdClass {}` must be a filename, an instance of SplFileInfo or a PSR-7 interface'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_size_is_unknown_for_a_filename_that_does_not_exist(): void
    {
        $exception = self::catch(fn() => v::size('KB', v::lessThan(2))->assert('vfs://root/does-not-exist.txt'));

        self::assertSame(
            'It is not possible to determine the size of "vfs://root/does-not-exist.txt"',
            $exception->getMessage(),
        );
        self::assertSame(
            '- It is not possible to determine the size of "vfs://root/does-not-exist.txt"',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['sizeLessThan' => 'It is not possible to determine the size of "vfs://root/does-not-exist.txt"'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_size_is_unknown_for_a_stream(): void
    {
        $exception = self::catch(fn() => v::size('KB', v::lessThan(2))->assert(StreamStub::create()));

        self::assertSame(
            'It is not possible to determine the size of `Respect\Validation\Test\Stubs\StreamStub { __toString() => "" }`',
            $exception->getMessage(),
        );
        self::assertSame(
            '- It is not possible to determine the size of '
            . '`Respect\Validation\Test\Stubs\StreamStub { __toString() => "" }`',
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                'sizeLessThan' => 'It is not possible to determine the size of '
                    . '`Respect\Validation\Test\Stubs\StreamStub { __toString() => "" }`',
            ],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_size_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::size('MB', v::not(v::equals(3)))->assert($this->file2Mb->url()));

        self::assertSame(
            'The size in megabytes of "vfs://root/3mb.txt" must not be equal to 3',
            $exception->getMessage(),
        );
        self::assertSame(
            '- The size in megabytes of "vfs://root/3mb.txt" must not be equal to 3',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['sizeNotEquals' => 'The size in megabytes of "vfs://root/3mb.txt" must not be equal to 3'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_the_wrapped_rule_has_a_name(): void
    {
        $exception = self::catch(fn() => v::size('KB', v::named('Wrapped', v::lessThan(2)))->assert($this->file2Kb->url()));

        self::assertSame('The size in kilobytes of Wrapped must be less than 2', $exception->getMessage());
        self::assertSame('- The size in kilobytes of Wrapped must be less than 2', $exception->getFullMessage());
        self::assertSame(['sizeLessThan' => 'The size in kilobytes of Wrapped must be less than 2'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_wrapper_has_a_name(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::size('KB', v::lessThan(2)))->assert($this->file2Kb->url()));

        self::assertSame('The size in kilobytes of Wrapper must be less than 2', $exception->getMessage());
        self::assertSame('- The size in kilobytes of Wrapper must be less than 2', $exception->getFullMessage());
        self::assertSame(['sizeLessThan' => 'The size in kilobytes of Wrapper must be less than 2'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_wrapped_rule_is_chained(): void
    {
        $exception = self::catch(fn() => v::size('KB', v::between(5, 7)->odd())->assert($this->file2Kb->url()));

        self::assertSame(
            'The size in kilobytes of "vfs://root/2kb.txt" must be between 5 and 7',
            $exception->getMessage(),
        );
        self::assertSame(
            <<<'FULL_MESSAGE'
            - "vfs://root/2kb.txt" must pass all the rules
              - The size in kilobytes of "vfs://root/2kb.txt" must be between 5 and 7
              - The size in kilobytes of "vfs://root/2kb.txt" must be an odd number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            '__root__' => '"vfs://root/2kb.txt" must pass all the rules',
            'sizeBetween' => 'The size in kilobytes of "vfs://root/2kb.txt" must be between 5 and 7',
            'sizeOdd' => 'The size in kilobytes of "vfs://root/2kb.txt" must be an odd number',
        ], $exception->getMessages());
    }
}
