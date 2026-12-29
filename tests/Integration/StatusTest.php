<?php

declare(strict_types = 1);

namespace GrommasDietz\PagePickerStatus\Tests\Integration;

use GrommasDietz\PagePickerStatus\Dialog\PagePickerDialogController;
use GrommasDietz\PagePickerStatus\Tests\TestCase;
use Kirby\Exception\InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;

final class StatusTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->bootKirby()->impersonate('kirby');
    }

    /**
     * @return array<string, array{string}>
     */
    public static function statuses(): array
    {
        return [
            'listed'   => ['listed'],
            'unlisted' => ['unlisted'],
        ];
    }

    #[DataProvider('statuses')]
    public function testTheDialogTakesAStatusOfChildren(string $status): void
    {
        $dialog = new PagePickerDialogController(model: $this->kirby->site(), status: $status);

        $this->assertSame($status, $dialog->status);
    }

    public function testTheDialogRejectsOtherStatuses(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The status of a page picker must be "listed" or "unlisted", not "draft"');

        new PagePickerDialogController(model: $this->kirby->site(), status: 'draft');
    }
}
