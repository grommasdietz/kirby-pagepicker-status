<?php

use GrommasDietz\Picker\Picker;
use Kirby\Cms\App;

load([
    'GrommasDietz\\Picker\\Dialog\\PagePickerDialogController' => 'src/Dialog/PagePickerDialogController.php',
    'GrommasDietz\\Picker\\Field\\PagePickerField'             => 'src/Field/PagePickerField.php',
    'GrommasDietz\\Picker\\Picker'                             => 'src/Picker.php',
], __DIR__);

App::plugin(
    name: 'grommasdietz/picker',
    extends: [
        'hooks' => [
            // extends the field of whichever plugin replaced it last
            'system.loadPlugins:after' => function (): void {
                Picker::extend();
            },
        ],
    ]
);
