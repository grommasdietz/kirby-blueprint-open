<?php

namespace GrommasDietz\Open;

use GrommasDietz\Open\Field\ButtonsField;
use GrommasDietz\Open\Field\FileListField;
use GrommasDietz\Open\Field\FilePickerField;
use GrommasDietz\Open\Field\PageListField;
use GrommasDietz\Open\Field\PagePickerField;
use Kirby\Form\Field;
use ReflectionClass;

/**
 * Adds the `open` option to the fields that link to pages or files.
 *
 * Kirby keeps one class per field type and other plugins replace these
 * as well. Once all plugins are loaded, the classes of this plugin
 * extend the registered ones and so keep what those plugins added.
 */
final class Fields
{
    private const array FIELDS = [
        'buttons'    => ButtonsField::class,
        'filelist'   => FileListField::class,
        'filepicker' => FilePickerField::class,
        'pagelist'   => PageListField::class,
        'pagepicker' => PagePickerField::class,
    ];

    public static function extend(): void
    {
        foreach (self::FIELDS as $type => $class) {
            $registered = Field::$types[$type] ?? null;

            // a final class keeps Kirby's navigation
            if (
                $registered === null ||
                $registered === $class ||
                (new ReflectionClass($registered))->isFinal() === true
            ) {
                continue;
            }

            // `PageListField` extends `PageListFieldParent`,
            // which only exists as this alias
            if (class_exists($class . 'Parent', false) === false) {
                class_alias($registered, $class . 'Parent');
            }

            Field::$types[$type] = $class;
        }
    }
}
