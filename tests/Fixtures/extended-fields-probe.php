<?php

declare(strict_types=1);

// Loads the plugin next to one that replaces a list field after it.
use Kirby\Cms\App;
use Kirby\Form\Field;
use Kirby\Form\Field\PageListField;

$root = dirname(__DIR__, 2);
require $root . '/vendor/autoload.php';

class ForeignPageListField extends PageListField
{
    public function foreign(): string
    {
        return 'kept';
    }
}

final class ForeignFileListField extends Kirby\Form\Field\FileListField
{
}

require $root . '/index.php';
App::plugin('test/foreign-lists', [
    'fields' => [
        'filelist' => ForeignFileListField::class,
        'pagelist' => ForeignPageListField::class,
    ],
]);

$index = sys_get_temp_dir() . '/kirby-option-open-' . getmypid();
new App(['roots' => ['index' => $index, 'plugins' => $index . '/plugins']]);

echo json_encode([
    'pagelist' => Field::$types['pagelist'],
    'extends' => is_subclass_of(Field::$types['pagelist'], ForeignPageListField::class),
    'filelist' => Field::$types['filelist'],
], JSON_THROW_ON_ERROR);
