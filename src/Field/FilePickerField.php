<?php

namespace GrommasDietz\Open\Field;

use Kirby\Form\Field\FilePickerField as NativeFilePickerField;

/**
 * The native `filepicker` field with the `open` option
 */
final class FilePickerField extends NativeFilePickerField
{
    use OpensModels;
}
