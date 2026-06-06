<?php

namespace Blemli\Filaprint\Printing;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class PrintRenderer
{
    /**
     * @param  array<int, array{key: string, label: string, align?: string}>  $columns
     * @param  array<int, array<string, string>>  $rows
     */
    public static function render(
        array $columns,
        array $rows,
        string $title,
        string $orientation,
        string $paper,
        string $margin,
        string $layoutView,
        ?string $footerView,
        array $footerData,
        string $locale,
    ): string {
        return view($layoutView, [
            'title' => $title,
            'orientation' => $orientation,
            'paper' => $paper,
            'margin' => $margin,
            'locale' => $locale,
            'columns' => $columns,
            'rows' => $rows,
            'footerView' => $footerView,
            'footerData' => $footerData,
        ])->render();
    }

    /**
     * @param  array<string, Column>  $columns
     * @return array<int, array{key: string, label: string, align: string}>
     */
    public static function describeColumns(array $columns): array
    {
        $out = [];
        foreach ($columns as $key => $column) {
            $label = $column->getLabel();
            $alignment = $column->getAlignment();
            $out[] = [
                'key' => $key,
                'label' => $label instanceof Htmlable ? strip_tags((string) $label->toHtml()) : (string) $label,
                'align' => $alignment !== null ? (string) $alignment : 'start',
            ];
        }

        return $out;
    }

    /**
     * @param  iterable<int, Model>  $records
     * @param  array<string, Column>  $columns
     * @return array<int, array<string, string>>
     */
    public static function buildRows(iterable $records, array $columns): array
    {
        $rows = [];
        $iterable = $records instanceof Collection ? $records : collect($records);
        foreach ($iterable as $record) {
            $row = [];
            foreach ($columns as $key => $column) {
                $row[$key] = static::renderCell($column, $record);
            }
            $rows[] = $row;
        }

        return $rows;
    }

    protected static function renderCell(Column $column, Model $record): string
    {
        $column->record($record);

        $state = $column->getState();

        if ($column instanceof TextColumn) {
            try {
                return static::stringify($column->formatState($state));
            } catch (\Throwable) {
                return static::stringify($state);
            }
        }

        if (is_array($state) || $state instanceof Collection) {
            return collect($state)->map(fn ($value): string => static::stringify($value))->implode(', ');
        }

        return static::stringify($state);
    }

    protected static function stringify(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if ($value instanceof Htmlable) {
            return strip_tags((string) $value->toHtml());
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_object($value) && method_exists($value, '__toString')) {
            return (string) $value;
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        return '';
    }
}
