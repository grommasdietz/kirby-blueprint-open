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

load([
    'GrommasDietz\\Open\\Dialog\\PageCreateDialogController' => 'src/Dialog/PageCreateDialogController.php',
    'GrommasDietz\\Open\\Field\\BatchFileListField'          => 'src/Field/BatchFileListField.php',
    'GrommasDietz\\Open\\Field\\BatchPageListField'          => 'src/Field/BatchPageListField.php',
    'GrommasDietz\\Open\\Field\\CreatesInDrawer'             => 'src/Field/CreatesInDrawer.php',
    'GrommasDietz\\Open\\Field\\OpensModels'                 => 'src/Field/OpensModels.php',
    'GrommasDietz\\Open\\Field\\ButtonsField'                => 'src/Field/ButtonsField.php',
    'GrommasDietz\\Open\\Field\\FileListField'               => 'src/Field/FileListField.php',
    'GrommasDietz\\Open\\Field\\FilePickerField'             => 'src/Field/FilePickerField.php',
    'GrommasDietz\\Open\\Field\\PageListField'               => 'src/Field/PageListField.php',
    'GrommasDietz\\Open\\Field\\PagePickerField'             => 'src/Field/PagePickerField.php',
], __DIR__);

// Kirby registers one class per field type. With custom-batch-actions,
// which loads before this plugin, the lists extend its classes.
$batchActions = class_exists(BatchActionsPageListField::class);

App::plugin(
    name: 'grommasdietz/open',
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
