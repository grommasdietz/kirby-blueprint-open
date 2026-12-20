<?php

namespace GrommasDietz\Open\Field;

use GrommasDietz\Open\Dialog\PageCreateDialogController;

/**
 * The create dialog of a page list in drawer mode,
 * which opens the new page in a drawer instead of its view
 */
trait CreatesInDrawer
{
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
