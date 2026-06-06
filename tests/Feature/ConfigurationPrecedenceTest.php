<?php

use Blemli\Filaprint\Actions\PrintAction;

it('falls back to config default_orientation when nothing else is set', function (): void {
    config()->set('filaprint.default_orientation', 'landscape');

    $action = PrintAction::make();

    expect($action->resolvePrintOrientation())->toBe('landscape');
});

it('lets the action override config orientation via ->landscape()/->portrait()', function (): void {
    config()->set('filaprint.default_orientation', 'portrait');

    expect(PrintAction::make()->landscape()->resolvePrintOrientation())->toBe('landscape')
        ->and(PrintAction::make()->portrait()->resolvePrintOrientation())->toBe('portrait');
});

it('uses explicit config paper when set', function (): void {
    config()->set('filaprint.paper', 'A3');
    app()->setLocale('en_US');

    expect(PrintAction::make()->resolvePrintPaper())->toBe('A3');
});

it('derives Letter from an en_US locale when no explicit paper is set', function (): void {
    config()->set('filaprint.paper', null);
    config()->set('filaprint.paper_by_locale', ['US' => 'Letter']);
    config()->set('filaprint.paper_fallback', 'A4');
    app()->setLocale('en_US');

    expect(PrintAction::make()->resolvePrintPaper())->toBe('Letter');
});

it('falls back to paper_fallback (A4) for a region not in the locale map', function (): void {
    config()->set('filaprint.paper', null);
    config()->set('filaprint.paper_by_locale', ['US' => 'Letter']);
    config()->set('filaprint.paper_fallback', 'A4');
    app()->setLocale('de_DE');

    expect(PrintAction::make()->resolvePrintPaper())->toBe('A4');
});

it('falls back to paper_fallback when the locale has no region', function (): void {
    config()->set('filaprint.paper', null);
    config()->set('filaprint.paper_by_locale', ['US' => 'Letter']);
    config()->set('filaprint.paper_fallback', 'A4');
    app()->setLocale('en');

    expect(PrintAction::make()->resolvePrintPaper())->toBe('A4');
});

it('honors an action-level ->paper() over locale and config', function (): void {
    config()->set('filaprint.paper', null);
    config()->set('filaprint.paper_by_locale', ['US' => 'Letter']);
    app()->setLocale('en_US');

    expect(PrintAction::make()->paper('A3')->resolvePrintPaper())->toBe('A3');
});

it('resolves margin from config or action override', function (): void {
    config()->set('filaprint.margin', '20mm');

    expect(PrintAction::make()->resolvePrintMargin())->toBe('20mm')
        ->and(PrintAction::make()->margin('5mm')->resolvePrintMargin())->toBe('5mm');
});

it('returns filaprint::footer by default and null when footer is disabled', function (): void {
    config()->set('filaprint.footer.enabled', true);
    config()->set('filaprint.footer.view', null);
    expect(PrintAction::make()->resolvePrintFooterView())->toBe('filaprint::footer');

    config()->set('filaprint.footer.enabled', false);
    expect(PrintAction::make()->resolvePrintFooterView())->toBeNull();
});

it('lets the action override the footer view name', function (): void {
    expect(PrintAction::make()->footer('app::custom-footer')->resolvePrintFooterView())
        ->toBe('app::custom-footer');
});
