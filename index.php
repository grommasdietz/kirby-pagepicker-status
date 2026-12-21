<?php

use GrommasDietz\PagePickerStatus\PagePicker;
use Kirby\Cms\App;

// Composer installations and the development playground already autoload the plugin and
// its dependencies. Only a manual installation loads the plugin's own vendor folder, so the development
// packages of a checkout never replace the site's.
if (!class_exists(\GrommasDietz\PagePickerStatus\Dialog\PagePickerDialogController::class)) {
    $autoload = __DIR__ . '/vendor/autoload.php';

    if (is_file($autoload)) {
        require_once $autoload;
    } else {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'GrommasDietz\\PagePickerStatus\\';

            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = __DIR__ . '/lib/' . str_replace('\\', '/', $relative) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}

App::plugin(
    name: 'grommasdietz/pagepicker-status',
    extends: [
        'hooks' => [
            // extends the field of whichever plugin replaced it last
            'system.loadPlugins:after' => function (): void {
                PagePicker::extend();
            },
        ],
    ]
);
