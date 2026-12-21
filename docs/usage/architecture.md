# Architecture

## PHP

- `PagePicker` extends the class that is registered for `pagepicker` once all plugins are loaded, in the hook `system.loadPlugins:after`. `Field\PagePickerField` extends that class through an alias, so the options of other plugins stay
- `Field\PagePickerField` adds `status` and opens the dialog of the plugin when it is set. Without it, the field keeps Kirby's dialog
- `Dialog\PagePickerDialogController` extends Kirby's page picker dialog. Its collector reads the pages of the current level that have the status or, for a search, those of all levels below it. It starts at the query without checking access to its view and gives a page an arrow only if one of its subpages has the status. `except` leaves out one page with all pages below it

## Panel

The plugin has no Panel code. Kirby's `k-page-picker-dialog` shows the pages, the arrows and the way back.

> [!IMPORTANT]
> The dialog extends Kirby's page picker dialog, which Kirby marks as unstable. Check the plugin again after every Kirby update.

---

Next: Continue with [Contributions](../contributions/index.md)
