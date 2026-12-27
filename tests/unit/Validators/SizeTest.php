<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use org\bovigo\vfs\content\LargeFileContent;
use org\bovigo\vfs\vfsStream;
use org\bovigo\vfs\vfsStreamDirectory;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\Stubs\SplFileInfoStub;
use Respect\Validation\Test\Stubs\StreamStub;
use Respect\Validation\Test\Stubs\UploadedFileStub;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;
use SplFileInfo;

use function uniqid;

#[Group('validator')]
#[CoversClass(Size::class)]
final class SizeTest extends TestCase
{
    private vfsStreamDirectory $root;

    #[Before]
    public function setUpVfsStream(): void
    {
        $this->root = vfsStream::setup();
    }

    #[Test]
    public function should_throws_an_exception_when_size_is_not_valid(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('"whatever" is not a recognized data storage unit');

        // @phpstan-ignore-next-line
        new Size('whatever', Stub::daze());
    }

    #[Test]
    public function should_get_the_size_of_file_passed_as_string(): void
    {
        $file = vfsStream::newFile(uniqid())
            ->withContent(LargeFileContent::withKilobytes(2))
            ->at($this->root);

        $wrapped = Stub::pass(1);
        $validator = new Size('KB', $wrapped);
        $validator->evaluate($file->url());

        self::assertSame([2], $wrapped->inputs);
    }

    #[Test]
    public function should_get_the_size_of_file_passed_as_spl_file_info(): void
    {
        $file = vfsStream::newFile(uniqid())
            ->withContent(LargeFileContent::withGigabytes(1))
            ->at($this->root);

        $wrapped = Stub::pass(1);
        $validator = new Size('GB', $wrapped);
        $validator->evaluate(new SplFileInfo($file->url()));

        self::assertSame([1], $wrapped->inputs);
    }

    #[Test]
    public function should_get_the_size_of_file_passed_as_uploaded_file_interface(): void
    {
        $file = UploadedFileStub::createWithSize(1024);

        $wrapped = Stub::pass(1);
        $validator = new Size('KB', $wrapped);
        $validator->evaluate($file);

        self::assertSame([1], $wrapped->inputs);
    }

    #[Test]
    public function should_get_the_size_of_file_passed_as_stream_interface(): void
    {
        $file = StreamStub::createWithSize(2 * 1024 ** 2);

        $wrapped = Stub::pass(1);
        $validator = new Size('MB', $wrapped);
        $validator->evaluate($file);

        self::assertSame([2], $wrapped->inputs);
    }

    #[Test]
    public function should_get_the_size_of_file_passed_as_spl_file_info_overriding_get_size(): void
    {
        $wrapped = Stub::pass(1);
        $validator = new Size('KB', $wrapped);
        $validator->evaluate(SplFileInfoStub::createWithSize(uniqid(), 3 * 1024));

        self::assertSame([3], $wrapped->inputs);
    }

    #[Test]
    public function should_report_wrong_type_when_the_input_type_is_not_supported(): void
    {
        $input = 1;

        $wrapped = Stub::pass(1);
        $result = (new Size('KB', $wrapped))->evaluate($input);

        self::assertFalse($result->hasPassed);
        self::assertSame(Size::TEMPLATE_WRONG_TYPE, $result->template);
        self::assertSame([$input], $wrapped->inputs);
    }

    #[Test]
    #[DataProvider('providerForInputWithUndeterminableSize')]
    public function should_report_unknown_size_when_the_size_cannot_be_determined(mixed $input): void
    {
        $wrapped = Stub::pass(1);
        $result = (new Size('KB', $wrapped))->evaluate($input);

        self::assertFalse($result->hasPassed);
        self::assertSame(Size::TEMPLATE_UNKNOWN_SIZE, $result->template);
        self::assertSame([$input], $wrapped->inputs, 'The inner validator must not be given a size');
    }

    /** @return array<string, array{mixed}> */
    public static function providerForInputWithUndeterminableSize(): array
    {
        $missingFilename = 'vfs://root/' . uniqid();

        return [
            'filename that does not exist' => [$missingFilename],
            'SplFileInfo whose "stat" fails' => [new SplFileInfo($missingFilename)],
            'SplFileInfo whose "getSize()" returns FALSE' => [SplFileInfoStub::createWithoutSize($missingFilename)],
            'UploadedFileInterface with an unknown size' => [UploadedFileStub::create()],
            'StreamInterface with an unknown size' => [StreamStub::create()],
        ];
    }
}
