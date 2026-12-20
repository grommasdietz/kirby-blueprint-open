# Usage

Adds the `open` option to the fields that link to pages and files: `pagelist`, `filelist`, `pagepicker`, `filepicker` and `buttons`. With `open: drawer`, a page or file opens in a drawer instead of its view, so editors stay where they came from. With `open: dialog`, the fields of a page open in a dialog. The tags of pages in tables have the same option.

The drawers come from [kirby-model-drawer](https://github.com/grommasdietz/kirby-model-drawer#readme), the dialogs from [kirby-model-dialog](https://github.com/grommasdietz/kirby-model-dialog#readme). Without them, the fields keep Kirby's navigation.

---

## The `open` option

The default keeps Kirby's navigation:

```yaml
notes:
  type: pagelist
```

Open pages in a drawer:

```yaml
notes:
  type: pagelist
  open: drawer
```

Set the drawer width with `tiny`, `small`, `default`, `large` or `huge`. The default is `large`:

```yaml
notes:
  type: pagelist
  open: drawer
  drawer: huge
```

`drawer: { size: huge }` is the long form of the same option.

A button in the drawer opens the full view. Hide it with `expand: false`:

```yaml
notes:
  type: pagelist
  open: drawer
  drawer:
    expand: false
```

Open related pages in a dialog, to change a value without leaving the current page. See [Drawer or dialog](https://github.com/grommasdietz/kirby-model-dialog/blob/main/docs/usage/index.md#drawer-or-dialog) for when to use which:

```yaml
author:
  type: pagepicker
  open: dialog
```

The button “Open” in the dialog leads to the whole page in a drawer, with the options of `drawer`. If the field is in a drawer itself, the page takes the place of that drawer. Without kirby-model-drawer, it opens in its view. Hide the button with `expand: false`:

```yaml
author:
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
author:
  type: buttons
  open: drawer
  buttons:
    - text: "{{ page.author.toPage.title }}"
      icon: users
      link: "{{ page.author.toPage.panel.url }}"
    - text: Website
      icon: globe
      link: "{{ page.author.toPage.website }}"
    - text: All books
      link: "{{ page.parent.panel.url }}"
      open: view
```

The website button keeps its link, as it does not point to a page or file view.

### Tags in tables

Kirby shows the pages of a picker as tags in a table, without a link. With `open` in the column, they open like the entries of a field. `dialog` and `drawer` work as well:

```yaml
books:
  type: pagelist
  layout: table
  open: drawer
  columns:
    author:
      label: Author
      open: dialog
```

The option belongs to the column, so the table opens its own pages in a drawer and the related ones in a dialog.

### In Blueprint Areas

[Kirby Blueprint Areas](https://github.com/grommasdietz/kirby-blueprint-areas) passes the `open` value of an area to these fields when they set none. `open: drawer` on the area therefore opens the pages of all its lists, pickers and buttons in drawers:

```yaml
# site/blueprints/areas/library.yml
query: site.find("library")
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

## Limitations

> [!IMPORTANT]
> The plugin replaces the classes of the `pagelist`, `filelist`, `pagepicker`, `filepicker` and `buttons` fields and extends their internal Panel components. Test it again after every Kirby update. Another plugin that replaces one of these field classes conflicts with it, except [kirby-batch-actions](https://github.com/grommasdietz/kirby-batch-actions), which the lists extend, and [kirby-field-state](https://github.com/grommasdietz/kirby-field-state), which extends the lists.

- Tags that do not fit into a cell are counted as “+2”, as in Kirby. This count cannot be clicked
- A list with `open: dialog` goes to the view of a page that was created with the Add button, as in Kirby
- Users have no drawer yet, so the `userpicker` field keeps Kirby’s navigation
- The lists detect kirby-batch-actions by its classes, so that plugin must load first. It does by its folder name, or through Composer's autoloader

---

Next: Read the [architecture](./architecture.md)
