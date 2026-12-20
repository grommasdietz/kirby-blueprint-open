# Kirby Open

Adds the `open` option to the fields that link to pages and files: `pagelist`, `filelist`, `pagepicker`, `filepicker` and `buttons`. With `open: drawer`, a page or file opens in a drawer instead of its view, so editors stay where they came from. With `open: dialog`, the fields of a page open in a dialog. The tags of pages in tables have the same option.

The drawers come from [kirby-model-drawer](https://github.com/grommasdietz/kirby-model-drawer#readme), the dialogs from [kirby-model-dialog](https://github.com/grommasdietz/kirby-model-dialog#readme). Without them, the fields keep Kirby's navigation.

## Requirements

- Kirby 6.0.1 or later, below 7. Checked against Kirby 6.0.2
- PHP 8.3 or later
- kirby-model-drawer for `open: drawer`
- kirby-model-dialog for `open: dialog`

## Installation

The repository is private for now. Add it to the `composer.json` of the site and require the plugin:

```bash
composer config repositories.kirby-open vcs https://github.com/grommasdietz/kirby-open
composer require grommasdietz/kirby-open:dev-main
```

Composer suggests these plugins, which work together with this one:

- [kirby-model-drawer](https://github.com/grommasdietz/kirby-model-drawer#readme): Provides the drawers for `open: drawer`
- [kirby-model-dialog](https://github.com/grommasdietz/kirby-model-dialog#readme): Provides the dialogs for `open: dialog`
- [kirby-batch-actions](https://github.com/grommasdietz/kirby-batch-actions#readme): Keeps the batch actions of lists that open their entries elsewhere

---

## Usage

The default keeps Kirby's navigation:

```yaml
clients:
  type: pagelist
```

Open pages in a drawer:

```yaml
clients:
  type: pagelist
  open: drawer
```

Set the drawer width with `tiny`, `small`, `default`, `large` or `huge`. The default is `large`:

```yaml
clients:
  type: pagelist
  open: drawer
  drawer: huge
```

`drawer: { size: huge }` is the long form of the same option.

A button in the drawer opens the full view. Hide it with `expand: false`:

```yaml
clients:
  type: pagelist
  open: drawer
  drawer:
    expand: false
```

Open related pages in a dialog, to change a value without leaving the current page. See [Drawer or dialog](https://github.com/grommasdietz/kirby-model-dialog#drawer-or-dialog) for when to use which:

```yaml
clients:
  type: pagepicker
  open: dialog
```

The button “Open” in the dialog leads to the whole page in a drawer, with the options of `drawer`. If the field is in a drawer itself, the page takes the place of that drawer. Without kirby-model-drawer, it opens in its view. Hide the button with `expand: false`:

```yaml
clients:
  type: pagepicker
  open: dialog
  dialog:
    expand: false
```

| Value    | Effect                                                                       |
| -------- | ---------------------------------------------------------------------------- |
| `view`   | Pages and files open in their view. The default                              |
| `drawer` | Pages and files open in a drawer, if kirby-model-drawer runs                 |
| `dialog` | Pages open in a dialog, if kirby-model-dialog runs. Files open in their view |

Every other value counts as `view`, such as `area` from Kirby Blueprint Areas.

### Fields

| Field        | Opens in the drawer or dialog                                     |
| ------------ | ----------------------------------------------------------------- |
| `pagelist`   | Its pages. With `drawer`, also a page created with the Add button |
| `filelist`   | Its files                                                         |
| `pagepicker` | The selected pages                                                |
| `filepicker` | The selected files                                                |
| `buttons`    | Buttons whose `link` is the Panel URL of a page or file           |

Legacy blueprints work as well. Kirby turns the `pages` and `files` sections into `pagelist` and `filelist` fields, and the `pages` and `files` fields into `pagepicker` and `filepicker`, before it creates the field. The plugin therefore only replaces the Kirby 6 field types.

A button opens its drawer or dialog through Kirby's own `drawer` and `dialog` options. A button can set `open` itself, and one with its own `dialog` or `drawer` keeps it:

```yaml
client:
  type: buttons
  open: drawer
  buttons:
    - text: "{{ page.client.toPage.title }}"
      icon: users
      link: "{{ page.client.toPage.panel.url }}"
    - text: Website
      icon: globe
      link: "{{ page.client.toPage.website }}"
    - text: Invoices
      link: "{{ page.parent.panel.url }}"
      open: view
```

The website button keeps its link, as it does not point to a page or file view.

### Tags in tables

Kirby shows the pages of a picker as tags in a table, without a link. With `open` in the column, they open like the entries of a field. `dialog` and `drawer` work as well:

```yaml
projects:
  type: pagelist
  layout: table
  open: drawer
  columns:
    clients:
      label: Client
      open: dialog
```

The option belongs to the column, so the table opens its own pages in a drawer and the related ones in a dialog.

### In Blueprint Areas

[Kirby Blueprint Areas](https://github.com/grommasdietz/kirby-blueprint-areas) passes the `open` value of an area to these fields when they set none. `open: drawer` on the area therefore opens the pages of all its lists, pickers and buttons in drawers:

```yaml
# site/blueprints/areas/office.yml
query: site.find("office")
open: drawer
```

The area routes the create dialog of its fields, so creating a page works as in a page view. Neither plugin needs the other.

---

## Behavior

### Opening

- In `list`, `cardlets` and `cards` layouts, a click on the entry opens it. Status buttons, selection, sorting and the options dropdown keep their native behavior
- In `table` layout, the title link opens the entry. So does an `html` column that links to the page, e.g. `{< page.title.toLink(page.panel.url) >}`
- Links to pages or files that are not entries of the field keep their native behavior
- Clicks with a modifier key, such as Cmd or Ctrl, follow the link as usual, e.g. into a new tab

### Opening a dialog

- A page that is already open in a drawer behind is shown again instead of opening a dialog for it
- After saving, the field, the lists and the tags show the new values, also behind the drawer

### Creating pages

The `pagelist` field keeps Kirby's create dialog with its fields and validation. After the page is created, the field opens it in the drawer instead of redirecting to its view. The dialog also opens when the blueprint has no create fields, where Kirby would otherwise create the page right away and redirect.

---

## How it works

### PHP

- `Field\OpensModels` adds the `open`, `dialog` and `drawer` props. `open()` returns `drawer` or `dialog` only if the plugin for it is installed
- `Field\PageListField`, `Field\FileListField`, `Field\PagePickerField` and `Field\FilePickerField` replace the native field classes with the trait
- `Field\CreatesInDrawer` gives `Field\PageListField` its own create dialog in drawer mode. `Dialog\PageCreateDialogController` extends Kirby's create dialog. It always shows the form and adds the ID of the new page to the response
- With [kirby-batch-actions](https://github.com/grommasdietz/kirby-batch-actions#readme), `Field\BatchPageListField` and `Field\BatchFileListField` replace the list fields instead. They extend the classes of that plugin with the same traits, as Kirby registers one class per field type
- `Field\ButtonsField` replaces the `link` of a button with a `drawer` or `dialog` when the link is the Panel URL of a page, or with a `drawer` for a file

### Panel

- `opensModels(entries)` is a mixin for a native list or picker field. A click on an entry opens the drawer at the path of the entry's view, e.g. `pages/office+clients+acme`
- `opensPaths` opens a path in a drawer or dialog. In a drawer, it uses the methods that [kirby-model-drawer](https://github.com/grommasdietz/kirby-model-drawer#in-fields-and-buttons) provides
- `opensTags` adds the option to the tags of a `pagepicker` column. `k-open-tags` shows them as links, as Kirby only prints their text
- `createsInDrawer` keeps the create dialog of `k-pagelist-field` and opens the new page in a drawer
- `refreshesEntries` loads the entries of a picker again after a page was saved in a drawer or dialog, as its title, link or image may have changed
- `refreshesTags` does the same for the pages that a `pagepicker` column shows as tags in a table. Kirby keeps them, also when the list loads again
- `marksChanges(entries)` gives the image of an entry the class `has-changes` while its model has unsaved changes in a drawer. It listens to the event `model.changes` and loads nothing. The blueprint sets the same class for the first load, and CSS gives it a look, see [kirby-office](https://github.com/grommasdietz/kirby-office#unsaved-changes)

---

## Limitations

> [!IMPORTANT]
> The plugin replaces the classes of the `pagelist`, `filelist`, `pagepicker`, `filepicker` and `buttons` fields and extends their internal Panel components. Test it again after every Kirby update. Another plugin that replaces one of these field classes conflicts with it, except kirby-batch-actions, which the lists extend, [kirby-state-field](https://github.com/grommasdietz/kirby-state-field#readme), which extends the lists, and [kirby-picker](https://github.com/grommasdietz/kirby-picker#readme), which extends the page picker.

- Tags that do not fit into a cell are counted as “+2”, as in Kirby. This count cannot be clicked
- A list with `open: dialog` goes to the view of a page that was created with the Add button, as in Kirby
- Users have no drawer yet, so the `userpicker` field keeps Kirby’s navigation
- The lists detect kirby-batch-actions by its classes, so that plugin must load first. It does by its folder name, or through Composer's autoloader
