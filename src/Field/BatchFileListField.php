<?php

namespace GrommasDietz\Open\Field;

use GrommasDietz\BatchActions\Field\FileListField as BatchActionsFileListField;

/**
 * The `filelist` field of Batch Actions with the `open` option.
 * Kirby registers one class per field type, so the field keeps
 * the batch actions when both plugins are installed.
 */
final class BatchFileListField extends BatchActionsFileListField
{
    use OpensModels;
}
