# Usage

Adds the `status` option to the `pagepicker` field. The picker then only offers pages of one status, on every level. Without the option, the field keeps Kirby's picker.

---

## The `status` option

```yaml
authors:
  type: pagepicker
  query: site.find("authors")
  status: listed
```

| `status`   | Offers                                         |
| ---------- | ---------------------------------------------- |
| none       | All pages but drafts, as in Kirby. The default |
| `listed`   | Only listed pages, on every level              |
| `unlisted` | Only unlisted pages, on every level            |

Any other value opens the picker with an error. Drafts are not children of their parent, so the picker cannot offer them by status.

Pages that are already selected stay in the field when their status changes. Only the picker leaves them out.

---

## Levels

The status applies to every level. A page is only offered when all pages above it, up to the query, have the status as well. With `status: listed`, a listed page below an unlisted one is not offered.

- A page only has an arrow to its subpages if one of them can be picked
- The way back ends at the query
- The query can point to a page that editors cannot open, such as a page with `access: false` that only holds others. Kirby's picker shows an error there

`query` returns either a page, whose children are the first level, or pages:

```yaml
authors:
  type: pagepicker
  query: site.find("authors").children.not("authors/guests")
  status: listed
```

With `subpages: false`, the picker only shows the first level, as in Kirby.

---

## Search

The search goes through the current level and all levels below it, with the same rule for the status. Kirby's picker only searches the current level. With `subpages: false`, the search stays on the first level.

---

## With other plugins

The plugin extends the class that is registered for `pagepicker` once all plugins are loaded. Options that other plugins add to the field therefore keep working, such as `open` of [Kirby Open Option](https://github.com/grommasdietz/kirby-option-open#readme). A class that another plugin declares `final` cannot be extended, and `status` then has no effect. Composer therefore refuses Kirby Blueprint Open 1.0.0, the former name of Kirby Open Option, whose class is final.

---

## In other fields

A field of another plugin can offer the same picker. `GrommasDietz\PagePickerStatus\Dialog\PagePickerDialogController` takes the arguments of Kirby's page picker dialog, `status` and `except`, a page to leave out together with all pages below it:

```php
use GrommasDietz\PagePickerStatus\Dialog\PagePickerDialogController;

public function dialogs(): array
{
    return [
        'picker' => fn () => new PagePickerDialogController(
            model:  $this->model(),
            status: 'listed',
            query:  'site.find("authors")',
        ),
    ];
}
```

---

Next: Continue with [Architecture](architecture.md)
