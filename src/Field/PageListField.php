<?php

namespace GrommasDietz\Open\Field;

use GrommasDietz\Open\Dialog\PageCreateDialogController;
use Kirby\Form\Field\PageListField as NativePageListField;

/**
 * The native `pagelist` field with the `open` option. In drawer mode,
 * a new page opens in a drawer instead of its view.
 */
final class PageListField extends NativePageListField
{
    use OpensModels;

    public function dialogs(): array
    {
        if ($this->opensInDrawer() === false) {
            return parent::dialogs();
        }

        return [
            ...parent::dialogs(),
            'create' => [
                'action' => fn () => new PageCreateDialogController(
                    parent:     $this->parentModel(),
                    blueprints: $this->acceptedPageBlueprints()
                ),
            ],
        ];
    }
}
