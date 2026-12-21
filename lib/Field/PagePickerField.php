<?php

namespace GrommasDietz\PagePickerStatus\Field;

use GrommasDietz\PagePickerStatus\Dialog\PagePickerDialogController;
use Kirby\Reflection\Attributes\Prop;

/**
 * The registered `pagepicker` field with the `status` option.
 * Its parent is an alias, see `GrommasDietz\PagePickerStatus\PagePicker`.
 */
class PagePickerField extends PagePickerFieldParent
{
    /**
     * Only offers pages with this status: `listed` or `unlisted`.
     * Pages that are already selected stay in the field.
     */
    #[Prop(export: false)]
    protected string|null $status = null;

    public function dialogs(): array
    {
        if ($this->status === null) {
            return parent::dialogs();
        }

        return [
            'picker' => fn () => new PagePickerDialogController(...[
                'status'    => $this->status,
                'model'     => $this->model(),
                'hasSearch' => $this->search(),
                'image'     => $this->image(),
                'info'      => $this->info(),
                'max'       => $this->max(),
                'multiple'  => $this->multiple(),
                'query'     => $this->query(),
                'subpages'  => $this->subpages(),
                'text'      => $this->text(),
                ...$this->picker(),
            ]),
        ];
    }
}
