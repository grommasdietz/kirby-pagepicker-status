<?php

use GrommasDietz\PagePickerStatus\Dialog\PagePickerDialogController;
use GrommasDietz\PagePickerStatus\Field\PagePickerField;
use Kirby\Cms\App;
use Kirby\Filesystem\Dir;
use Kirby\Form\Field;
use Kirby\Form\Form;

// Runs the field with the plugins it is installed with for development,
// so plugins that replace the same field take part.
require dirname(__DIR__) . '/vendor/autoload.php';
$plugins = require __DIR__ . '/Support/plugins.php';
$root = sys_get_temp_dir() . '/pagepicker-status-' . bin2hex(random_bytes(6));

$check = static function (bool $condition, string $message): void {
    if ($condition === false) {
        throw new RuntimeException($message);
    }
};

$page = static fn (string $slug, int|null $num, array $children = [], array $drafts = []): array => [
    'slug'     => $slug,
    'num'      => $num,
    'template' => 'entry',
    'content'  => ['title' => ucfirst($slug), 'uuid' => $slug . '-uuid'],
    'children' => $children,
    'drafts'   => $drafts,
];

// the dialog for each query of the Panel
$dialog = static function (array $query = [], array $field = []) use ($plugins, $root, $page): array {
    $app = new App([
        'roots' => ['index' => $root, 'plugins' => $plugins, 'runtime' => $root . '/runtime'],
        'blueprints' => [
            // only holds the entries, as the collections of the office
            'pages/folder' => ['title' => 'Folder', 'options' => ['access' => false]],
            'pages/entry'  => ['title' => 'Entry'],
            'pages/form'   => [
                'fields' => [
                    'entries' => [
                        'type'  => 'pagepicker',
                        'query' => 'kirby.page("folder")',
                        ...$field,
                    ],
                ],
            ],
        ],
        'site' => [
            'children' => [
                ['slug' => 'form', 'num' => 1, 'template' => 'form'],
                ['slug' => 'folder', 'template' => 'folder', 'children' => [
                    $page('acme', 1, [
                        $page('design', 1, [$page('lee', 1)]),
                        $page('closed', null, [$page('hidden', 1)]),
                    ], [$page('draft', null)]),
                    $page('empty', 2, [$page('former', null)]),
                    $page('old', null, [$page('orphan', 1)]),
                ]],
            ],
        ],
        'users'   => [['id' => 'admin', 'email' => 'admin@example.test', 'role' => 'admin']],
        'request' => ['query' => $query],
    ]);
    $app->impersonate('admin');

    $picker     = Form::for($app->page('form'))->fields()->get('entries');
    $controller = $picker->dialogs()['picker']();

    return [$picker, $controller, $controller->props()];
};

$ids = static fn (array $props): array => array_map(basename(...), array_column($props['items'], 'id'));

$listed = ['status' => 'listed'];

try {
    [$picker, $controller, $props] = $dialog(field: $listed);
    $check(Field::$types['pagepicker'] === PagePickerField::class, 'The plugin must register the field');
    $check($controller instanceof PagePickerDialogController, 'The status must use the dialog of the plugin');
    $check(property_exists($picker, 'open') === true, 'The field must keep the options of other plugins');

    $check($ids($props) === ['acme', 'empty'], 'The first level must only offer listed pages');
    $check($props['parent']['id'] === null, 'The query must be the top, without access to its view');
    $check(array_column($props['items'], 'hasChildren') === [true, false], 'Only listed subpages must lead to another level');

    [, , $props] = $dialog(['parent' => 'folder/acme'], $listed);
    $check($ids($props) === ['design'], 'Other levels must only offer listed pages');
    $check($props['parent']['parent'] === 'folder', 'Other levels must lead back');

    [, , $props] = $dialog(['parent' => 'folder'], $listed);
    $check($ids($props) === ['acme', 'empty'], 'The way back must end at the query');

    [, , $props] = $dialog(['search' => 'lee'], $listed);
    $check($ids($props) === ['lee'], 'The search must find pages on all levels');

    foreach (['hidden', 'orphan', 'draft', 'former'] as $search) {
        [, , $props] = $dialog(['search' => $search], $listed);
        $check($props['items'] === [], 'The search must not find "' . $search . '"');
    }

    [, , $props] = $dialog(['search' => 'lee'], [...$listed, 'subpages' => false]);
    $check($props['items'] === [] && $props['parent'] === null, 'Without subpages, the search must stay on the first level');

    [, , $props] = $dialog(field: [...$listed, 'query' => 'kirby.page("folder").children.not("folder/empty")']);
    $check($ids($props) === ['acme'], 'The query may return pages instead of their parent');

    [, $controller] = $dialog(field: ['subpages' => false]);
    $check($controller instanceof PagePickerDialogController === false, 'Without a status, the field must keep the dialog of Kirby');
} finally {
    Dir::remove($root);
}

echo "Page picker checks passed.\n";
