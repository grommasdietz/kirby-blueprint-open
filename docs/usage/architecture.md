# Architecture

## PHP

- `Field\OpensModels` adds the `open`, `dialog` and `drawer` props. `open()` returns `drawer` or `dialog` only if the plugin for it is installed
- `Field\PageListField`, `Field\FileListField`, `Field\PagePickerField` and `Field\FilePickerField` replace the native field classes with the trait
- `Field\CreatesInDrawer` gives `Field\PageListField` its own create dialog in drawer mode. `Dialog\PageCreateDialogController` extends Kirby's create dialog. It always shows the form and adds the ID of the new page to the response
- With [kirby-batch-actions](https://github.com/grommasdietz/kirby-batch-actions#readme), `Field\BatchPageListField` and `Field\BatchFileListField` replace the list fields instead. They extend the classes of that plugin with the same traits, as Kirby registers one class per field type
- `Field\ButtonsField` replaces the `link` of a button with a `drawer` or `dialog` when the link is the Panel URL of a page, or with a `drawer` for a file

## Panel

- `opensModels(entries)` is a mixin for a native list or picker field. A click on an entry opens the drawer at the path of the entry's view, e.g. `pages/notes+idea`
- `opensPaths` opens a path in a drawer or dialog. In a drawer, it uses the methods that [kirby-model-drawer](https://github.com/grommasdietz/kirby-model-drawer/blob/main/docs/usage/index.md#in-fields-and-buttons) provides
- `opensTags` adds the option to the tags of a `pagepicker` column. `k-open-tags` shows them as links, as Kirby only prints their text
- `createsInDrawer` keeps the create dialog of `k-pagelist-field` and opens the new page in a drawer
- `refreshesEntries` loads the entries of a picker again after a page was saved in a drawer or dialog, as its title, link or image may have changed
- `refreshesTags` does the same for the pages that a `pagepicker` column shows as tags in a table. Kirby keeps them, also when the list loads again
- `marksChanges(entries)` gives the image of an entry the class `has-changes` while its model has unsaved changes in a drawer. It listens to the event `model.changes` and loads nothing. The blueprint sets the same class for the first load. The plugin gives the class no look, so the Panel CSS of a site or plugin styles it

---

Next: Continue with [Contributions](../contributions/index.md)
