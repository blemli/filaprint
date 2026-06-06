<?php

use Blemli\Filaprint\Printing\PrintRenderer;
use Filament\Tables\Columns\TextColumn;

beforeEach(function (): void {
    $this->columns = [
        ['key' => 'name', 'label' => 'Name', 'align' => 'start'],
        ['key' => 'sku', 'label' => 'SKU', 'align' => 'start'],
    ];

    $this->rows = [
        ['name' => 'Widget A', 'sku' => 'W-001'],
        ['name' => 'Widget B', 'sku' => 'W-002'],
    ];
});

it('renders the document title in <title> and <h1>', function (): void {
    $html = PrintRenderer::render(
        columns: $this->columns,
        rows: $this->rows,
        title: 'Widgets',
        orientation: 'portrait',
        paper: 'A4',
        margin: '15mm',
        layoutView: 'filaprint::layout',
        footerView: null,
        footerData: [],
        locale: 'en',
    );

    expect($html)
        ->toContain('<title>Widgets</title>')
        ->toContain('<h1 class="filaprint-title">Widgets</h1>');
});

it('declares the @page size and orientation from arguments', function (): void {
    $html = PrintRenderer::render(
        columns: [],
        rows: [],
        title: 't',
        orientation: 'landscape',
        paper: 'Letter',
        margin: '10mm',
        layoutView: 'filaprint::layout',
        footerView: null,
        footerData: [],
        locale: 'en',
    );

    expect($html)
        ->toContain('size: Letter landscape;')
        ->toContain('margin: 10mm;');
});

it('forces white background and black text for dark-mode-safe printing', function (): void {
    $html = PrintRenderer::render(
        columns: [],
        rows: [],
        title: 't',
        orientation: 'portrait',
        paper: 'A4',
        margin: '15mm',
        layoutView: 'filaprint::layout',
        footerView: null,
        footerData: [],
        locale: 'en',
    );

    expect($html)
        ->toContain('background: #ffffff !important;')
        ->toContain('color: #000000 !important;');
});

it('renders one <th> per column with the column label', function (): void {
    $html = PrintRenderer::render(
        columns: $this->columns,
        rows: [],
        title: 't',
        orientation: 'portrait',
        paper: 'A4',
        margin: '15mm',
        layoutView: 'filaprint::layout',
        footerView: null,
        footerData: [],
        locale: 'en',
    );

    expect($html)
        ->toContain('<th class="filaprint-align-start">Name</th>')
        ->toContain('<th class="filaprint-align-start">SKU</th>');
});

it('renders one <tr> per record with cell values per column', function (): void {
    $html = PrintRenderer::render(
        columns: $this->columns,
        rows: $this->rows,
        title: 'Widgets',
        orientation: 'portrait',
        paper: 'A4',
        margin: '15mm',
        layoutView: 'filaprint::layout',
        footerView: null,
        footerData: [],
        locale: 'en',
    );

    expect($html)
        ->toContain('>Widget A<')
        ->toContain('>Widget B<')
        ->toContain('>W-001<')
        ->toContain('>W-002<');
});

it('emits an empty-state row when no records are provided', function (): void {
    $html = PrintRenderer::render(
        columns: $this->columns,
        rows: [],
        title: 't',
        orientation: 'portrait',
        paper: 'A4',
        margin: '15mm',
        layoutView: 'filaprint::layout',
        footerView: null,
        footerData: [],
        locale: 'en',
    );

    expect($html)->toContain('No records to print.');
});

it('includes the footer view when provided', function (): void {
    $html = PrintRenderer::render(
        columns: [],
        rows: [],
        title: 't',
        orientation: 'portrait',
        paper: 'A4',
        margin: '15mm',
        layoutView: 'filaprint::layout',
        footerView: 'filaprint::footer',
        footerData: ['url' => 'https://example.test/x', 'date' => now(), 'user' => 'Stephan'],
        locale: 'en',
    );

    expect($html)
        ->toContain('class="filaprint-footer"')
        ->toContain('https://example.test/x')
        ->toContain('Stephan');
});

it('omits the footer block when no footer view is given', function (): void {
    $html = PrintRenderer::render(
        columns: [],
        rows: [],
        title: 't',
        orientation: 'portrait',
        paper: 'A4',
        margin: '15mm',
        layoutView: 'filaprint::layout',
        footerView: null,
        footerData: [],
        locale: 'en',
    );

    expect($html)->not->toContain('class="filaprint-footer"');
});

it('describes Filament Column instances into key/label/align descriptors', function (): void {
    $columns = [
        'name' => TextColumn::make('name'),
        'sku' => TextColumn::make('sku')->label('SKU'),
    ];

    $describe = PrintRenderer::describeColumns($columns);

    expect($describe)->toBe([
        ['key' => 'name', 'label' => 'Name', 'align' => 'start'],
        ['key' => 'sku', 'label' => 'SKU', 'align' => 'start'],
    ]);
});
