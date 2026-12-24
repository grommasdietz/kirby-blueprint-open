<?php

declare(strict_types=1);

namespace GrommasDietz\Open\Tests\Integration;

use GrommasDietz\Open\Field\ButtonsField;
use GrommasDietz\Open\Field\FileListField;
use GrommasDietz\Open\Field\FilePickerField;
use GrommasDietz\Open\Field\PageListField;
use GrommasDietz\Open\Field\PagePickerField;
use GrommasDietz\Open\Tests\TestCase;
use Kirby\Form\Field;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;

/**
 * Kirby registers one class per field type, so this plugin
 * and others have to extend the registered ones.
 */
final class FieldsTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function fields(): array
    {
        return [
            'buttons'    => ['buttons', ButtonsField::class],
            'filelist'   => ['filelist', FileListField::class],
            'filepicker' => ['filepicker', FilePickerField::class],
            'pagelist'   => ['pagelist', PageListField::class],
            'pagepicker' => ['pagepicker', PagePickerField::class],
        ];
    }

    #[DataProvider('fields')]
    public function testOtherPluginsCanExtendTheField(string $type, string $class): void
    {
        $this->bootKirby();

        $registered = Field::$types[$type];
        $this->assertTrue(is_a($registered, $class, true));
        $this->assertTrue(method_exists($registered, 'opensInDrawer'));
        $this->assertFalse((new ReflectionClass($registered))->isFinal());
    }

    public function testTheFieldsKeepWhatOtherPluginsAdded(): void
    {
        // Classes and their aliases last for a whole PHP process.
        $process = proc_open(
            [PHP_BINARY, dirname(__DIR__) . '/Fixtures/extended-fields-probe.php'],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes
        );
        self::assertIsResource($process);
        $output = (string) stream_get_contents($pipes[1]) . (string) stream_get_contents($pipes[2]);
        proc_close($process);

        $this->assertSame([
            'pagelist' => PageListField::class,
            'extends' => true,
            'filelist' => 'ForeignFileListField',
        ], json_decode($output, true), $output);
    }
}
