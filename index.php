<?php

use GrommasDietz\Open\Field\ButtonsField;
use GrommasDietz\Open\Field\FileListField;
use GrommasDietz\Open\Field\FilePickerField;
use GrommasDietz\Open\Field\PageListField;
use GrommasDietz\Open\Field\PagePickerField;
use Kirby\Cms\App;

load([
    'GrommasDietz\\Open\\Dialog\\PageCreateDialogController' => 'src/Dialog/PageCreateDialogController.php',
    'GrommasDietz\\Open\\Field\\OpensModels'                 => 'src/Field/OpensModels.php',
    'GrommasDietz\\Open\\Field\\ButtonsField'                => 'src/Field/ButtonsField.php',
    'GrommasDietz\\Open\\Field\\FileListField'               => 'src/Field/FileListField.php',
    'GrommasDietz\\Open\\Field\\FilePickerField'             => 'src/Field/FilePickerField.php',
    'GrommasDietz\\Open\\Field\\PageListField'               => 'src/Field/PageListField.php',
    'GrommasDietz\\Open\\Field\\PagePickerField'             => 'src/Field/PagePickerField.php',
], __DIR__);

App::plugin(
    name: 'grommasdietz/open',
    extends: [
        'fields' => [
            'buttons'    => ButtonsField::class,
            'filelist'   => FileListField::class,
            'filepicker' => FilePickerField::class,
            'pagelist'   => PageListField::class,
            'pagepicker' => PagePickerField::class,
        ],
    ]
);
