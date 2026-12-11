<?php

namespace GrommasDietz\Open\Dialog;

use Kirby\Cms\Page;
use Kirby\Cms\Url;
use Kirby\Panel\Controller\Dialog\PageCreateDialogController as NativePageCreateDialogController;
use Kirby\Panel\Ui\Dialog;
use Kirby\Panel\Ui\Dialog\FormDialog;

/**
 * The native page create dialog for fields that open their pages in a
 * drawer. It reports the new page, so the field can open it in place
 * of the redirect to the full view.
 */
final class PageCreateDialogController extends NativePageCreateDialogController
{
    /**
     * Slug and UUID of the page created by this request
     *
     * @var array{slug?: mixed, uuid?: mixed}
     */
    protected array $created = [];

    /**
     * Shows the form even without editable fields. The native dialog
     * submits itself in that case and redirects to the new page,
     * which would leave the view behind the drawer.
     */
    public function load(): Dialog
    {
        $status  = $this->blueprint()->create()['status'] ?? 'draft';
        $label   = $this->blueprint()->status()[$status]['label'] ?? null;
        $label ??= $this->i18n('page.status.' . $status);

        return new FormDialog(
            component:    'k-page-create-dialog',
            blueprints:   $this->blueprints(),
            fields:       $this->fields(),
            submitButton: $this->i18n('page.create', ['status' => $label]),
            template:     $this->template(),
            value:        $this->value()
        );
    }

    public function sanitize(array $input): array
    {
        $input = parent::sanitize($input);

        // Page::create() slugifies the slug the same way
        $this->created = [
            'slug' => Url::slug($input['slug'] ?? null),
            'uuid' => $input['content']['uuid'] ?? null,
        ];

        return $input;
    }

    public function submit(): array
    {
        $response = parent::submit();

        if ($page = $this->createdPage()) {
            $response['created'] = $page->id();
        }

        return $response;
    }

    protected function createdPage(): Page|null
    {
        $slug = $this->created['slug'] ?? null;
        $uuid = $this->created['uuid'] ?? null;

        if (
            is_string($slug) === true &&
            $slug !== '' &&
            ($page = $this->parent->findPageOrDraft($slug)) !== null
        ) {
            return $page;
        }

        if (is_string($uuid) === true && $uuid !== '') {
            return $this->kirby->page('page://' . $uuid);
        }

        return null;
    }
}
