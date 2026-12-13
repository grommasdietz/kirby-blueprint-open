<?php

namespace GrommasDietz\Open\Field;

use GrommasDietz\BatchActions\Field\PageListField as BatchActionsPageListField;

/**
 * The `pagelist` field of Batch Actions with the `open` option.
 * Kirby registers one class per field type, so the field keeps
 * the batch actions when both plugins are installed.
 */
final class BatchPageListField extends BatchActionsPageListField
{
    use OpensModels;
    use CreatesInDrawer;
}
