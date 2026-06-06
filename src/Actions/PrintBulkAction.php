<?php

namespace Blemli\Filaprint\Actions;

use Blemli\Filaprint\FilaprintPlugin;
use Blemli\Filaprint\Printing\Concerns\HasPrintConfiguration;
use Blemli\Filaprint\Printing\PrintRenderer;
use Filament\Actions\BulkAction;
use Filament\Tables\Columns\Column;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

class PrintBulkAction extends BulkAction
{
    use HasPrintConfiguration;

    public static function getDefaultName(): ?string
    {
        return 'print';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(fn (): string => __('filaprint::filaprint.actions.print_selected'));
        $this->icon('heroicon-o-printer');
        $this->color('gray');
        $this->deselectRecordsAfterCompletion();

        $this->action(function (PrintBulkAction $action, EloquentCollection | Collection | LazyCollection $records): void {
            $livewire = $action->getLivewire();
            $table = $action->getTable();

            $columns = static::stripExcludedColumns($table->getVisibleColumns());

            $modelLabel = method_exists($table, 'getPluralModelLabel')
                ? (string) $table->getPluralModelLabel()
                : (string) ($table->getHeading() ?? __('filaprint::filaprint.actions.print_selected'));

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
