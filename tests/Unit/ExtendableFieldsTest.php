<?php

declare(strict_types=1);

namespace GrommasDietz\Open\Tests\Unit;

use GrommasDietz\Open\Field\FileListField;
use GrommasDietz\Open\Field\PageListField;
use GrommasDietz\Open\Field\PagePickerField;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Kirby registers one class per field type. Other plugins extend the
 * registered one to add options of their own, so it must not be final.
 */
final class ExtendableFieldsTest extends TestCase
{
    /**
     * @return array<string, array{class-string}>
     */
    public static function fields(): array
    {
        return [
            'filelist'   => [FileListField::class],
            'pagelist'   => [PageListField::class],
            'pagepicker' => [PagePickerField::class],
        ];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('fields')]
    public function testOtherPluginsCanExtendTheField(string $class): void
    {
        $this->assertFalse((new ReflectionClass($class))->isFinal());
    }
}
