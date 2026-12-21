<?php

namespace GrommasDietz\PagePickerStatus\Dialog;

use Kirby\Cms\ModelWithContent;
use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Cms\Site;
use Kirby\Exception\InvalidArgumentException;
use Kirby\Panel\Collector\PagesCollector;
use Kirby\Panel\Controller\Dialog\PagePickerDialogController as NativePagePickerDialogController;

/**
 * The page picker dialog for pages of one status
 *
 * The status applies to every level, so a page is only offered when all
 * pages above it have the status as well. The search looks through
 * the current level and all levels below it.
 */
class PagePickerDialogController extends NativePagePickerDialogController
{
    /**
     * Drafts are no children, so they cannot be offered
     */
    public const array STATUSES = ['listed', 'unlisted'];

    public function __construct(
        ModelWithContent $model,
        public string $status = 'listed',
        // a page to leave out with all pages below it
        public Page|null $except = null,
        mixed ...$args
    ) {
        if (in_array($status, self::STATUSES, true) === false) {
            throw new InvalidArgumentException(
                message: 'The status of a page picker must be "' . implode('" or "', self::STATUSES) . '", not "' . $status . '"'
            );
        }

        parent::__construct($model, ...$args);
    }

    public function collector(): PagesCollector
    {
        return $this->collector ??= new class (
            pages:  $this->pages(),
            limit:  $this->limit,
            page:   $this->page,
            search: $this->search,
        ) extends PagesCollector {
            public function __construct(private Pages $pages, mixed ...$args)
            {
                parent::__construct(...$args);
            }

            protected function collect(): Pages
            {
                return $this->pages;
            }
        };
    }

    /**
     * @param Page $model
     */
    public function item(ModelWithContent $model): array
    {
        return [
            ...parent::item($model),
            'hasChildren' => $this->filter($model->children())->findBy('isListable', true) !== null,
        ];
    }

    /**
     * Starts at the page of the query even if its own view is not
     * accessible, as for pages that only hold other ones
     */
    public function parent(): Page|Site|null
    {
        if ($this->subpages === false) {
            return null;
        }

        $parent = $this->find((string)$this->request->get('parent'));

        return $parent?->isAccessible() === true ? $parent : $this->root();
    }

    /**
     * Pages of the current level, for a search with all pages below
     */
    private function pages(): Pages
    {
        $parent = $this->parent();

        if ($parent === null || $parent->id() === $this->root()->id()) {
            $parent = $this->model->query($this->query ?? 'site.children');
        }

        $pages = match (true) {
            $parent instanceof Pages => $parent,
            $parent instanceof Page,
            $parent instanceof Site  => $parent->children(),
            default                  => new Pages([]),
        };

        $searches = $this->subpages !== false && trim((string)$this->search) !== '';

        return $searches === true ? $this->index($pages) : $this->filter($pages);
    }

    private function filter(Pages $pages): Pages
    {
        $pages = $pages->filterBy('status', $this->status);

        return $this->except !== null ? $pages->not($this->except) : $pages;
    }

    private function index(Pages $pages): Pages
    {
        $index = new Pages([]);

        foreach ($this->filter($pages) as $page) {
            $index->add($page);
            $index->add($this->index($page->children()));
        }

        return $index;
    }
}
