<?php

use GrommasDietz\BatchActions\Field\PageListField as BatchActionsPageListField;
use GrommasDietz\Open\Field\BatchFileListField;
use GrommasDietz\Open\Field\BatchPageListField;
use GrommasDietz\Open\Field\ButtonsField;
use GrommasDietz\Open\Field\FileListField;
use GrommasDietz\Open\Field\FilePickerField;
use GrommasDietz\Open\Field\PageListField;
use GrommasDietz\Open\Field\PagePickerField;
use Kirby\Cms\App;

// Composer installations and the development playground already autoload the plugin and
// its dependencies. Only a manual installation loads the plugin's own vendor folder, so the development
// packages of a checkout never replace the site's.
if (!class_exists(\GrommasDietz\Open\Dialog\PageCreateDialogController::class)) {
    $autoload = __DIR__ . '/vendor/autoload.php';

    if (is_file($autoload)) {
        require_once $autoload;
    } else {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'GrommasDietz\\Open\\';

            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = __DIR__ . '/lib/' . str_replace('\\', '/', $relative) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}

// Kirby registers one class per field type. With kirby-batch-actions,
// which loads before this plugin, the lists extend its classes.
$batchActions = class_exists(BatchActionsPageListField::class);

App::plugin(
    name: 'grommasdietz/blueprint-open',
    extends: [
        'fields' => [
            'buttons'    => ButtonsField::class,
            'filelist'   => $batchActions ? BatchFileListField::class : FileListField::class,
            'filepicker' => FilePickerField::class,
            'pagelist'   => $batchActions ? BatchPageListField::class : PageListField::class,
            'pagepicker' => PagePickerField::class,
        ],
    ]
);
