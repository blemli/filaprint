<?php

namespace Blemli\Filaprint\Actions;

use Blemli\Filaprint\FilaprintPlugin;
use Blemli\Filaprint\Printing\Concerns\HasPrintConfiguration;
use Blemli\Filaprint\Printing\PrintRenderer;
use Filament\Actions\Action;
use Filament\Tables\Columns\Column;

class PrintAction extends Action
{
    use HasPrintConfiguration;

    public static function getDefaultName(): ?string
    {
        return 'print';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(fn (): string => __('filaprint::filaprint.actions.print'));
        $this->icon('heroicon-o-printer');
        $this->color('gray');

        $this->action(function (PrintAction $action): void {
            $livewire = $action->getLivewire();
            $table = $action->getTable();

            $query = method_exists($livewire, 'getFilteredSortedTableQuery')
                ? $livewire->getFilteredSortedTableQuery()
                : null;

            $records = $query ? $query->get() : collect();

            $columns = static::stripExcludedColumns($table->getVisibleColumns());

            $modelLabel = method_exists($table, 'getPluralModelLabel')
                ? (string) $table->getPluralModelLabel()
                : (string) ($table->getHeading() ?? __('filaprint::filaprint.actions.print'));

            $title = $action->resolvePrintTitle($modelLabel);
            $orientation = $action->resolvePrintOrientation();
            $paper = $action->resolvePrintPaper();
            $margin = $action->resolvePrintMargin();
            $layoutView = $action->resolvePrintLayoutView();
            $footerView = $action->resolvePrintFooterView();
            $footerData = $action->resolvePrintFooterData([
                'url' => request()->fullUrl(),
                'records' => $records,
                'columns' => $columns,
            ]);

            $html = PrintRenderer::render(
                columns: PrintRenderer::describeColumns($columns),
                rows: PrintRenderer::buildRows($records, $columns),
                title: $title,
                orientation: $orientation,
                paper: $paper,
                margin: $margin,
                layoutView: $layoutView,
                footerView: $footerView,
                footerData: $footerData,
                locale: app()->getLocale(),
            );

            $livewire->dispatch('filaprint:print', html: $html);
        });
    }

    /**
     * @param  array<string, Column>  $columns
     * @return array<string, Column>
     */
    protected static function stripExcludedColumns(array $columns): array
    {
        $exclude = FilaprintPlugin::tryGet()?->getStripColumns() ?? [];

        if ($exclude === []) {
            return $columns;
        }

        return array_filter($columns, fn (Column $column, string $key) => ! in_array($key, $exclude, true), ARRAY_FILTER_USE_BOTH);
    }
}
