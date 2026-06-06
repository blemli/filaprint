<?php

use Blemli\Filaprint\Actions\PrintAction;
use Blemli\Filaprint\Actions\PrintBulkAction;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;

it('PrintAction is a Filament Action and has the default name "print"', function (): void {
    expect(PrintAction::make())->toBeInstanceOf(Action::class)
        ->and(PrintAction::getDefaultName())->toBe('print');
});

it('PrintAction defaults to the printer icon', function (): void {
    expect(PrintAction::make()->getIcon())->toBe('heroicon-o-printer');
});

it('PrintAction uses the translated label', function (): void {
    expect((string) PrintAction::make()->getLabel())->toBe(__('filaprint::filaprint.actions.print'));
});

it('PrintBulkAction is a Filament BulkAction with a translated selected-label', function (): void {
    expect(PrintBulkAction::make())->toBeInstanceOf(BulkAction::class)
        ->and((string) PrintBulkAction::make()->getLabel())->toBe(__('filaprint::filaprint.actions.print_selected'));
});

it('PrintAction passes through fluent helpers without exploding', function (): void {
    $action = PrintAction::make()
        ->landscape()
        ->paper('A4')
        ->margin('20mm')
        ->title('My Report')
        ->footer('app::footer', fn () => ['extra' => 'yes']);

    expect($action->resolvePrintOrientation())->toBe('landscape')
        ->and($action->resolvePrintPaper())->toBe('A4')
        ->and($action->resolvePrintMargin())->toBe('20mm')
        ->and($action->resolvePrintTitle('fallback'))->toBe('My Report')
        ->and($action->resolvePrintFooterView())->toBe('app::footer');
});
