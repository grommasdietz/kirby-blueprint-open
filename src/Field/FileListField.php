<?php

namespace GrommasDietz\Open\Field;

use Kirby\Form\Field\FileListField as NativeFileListField;

/**
 * The native `filelist` field with the `open` option
 */
class FileListField extends NativeFileListField
{
    use OpensModels;
}
