<?php

namespace Blemli\Filaprint;

use Blemli\Filaprint\Actions\PrintAction;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Tables\Table;

class FilaprintPlugin implements Plugin
{
    protected ?string $orientation = null;

    protected ?string $paper = null;

    protected ?string $margin = null;

    protected string | Closure | null $footerView = null;

    protected ?Closure $footerDataResolver = null;

    protected ?string $layoutView = null;

    /** @var array<int, string> */
    protected array $stripColumns = [];

    protected ?bool $autoRegister = null;

    public function getId(): string
    {
        return 'filaprint';
    }

    public function register(Panel $panel): void
    {
        if ($this->isAutoRegisterEnabled()) {
            Table::configureUsing(function (Table $table): void {
                $table->headerActions([
                    ...$table->getHeaderActions(),
                    PrintAction::make(),
                ]);
            });
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public static function tryGet(): ?static
    {
        try {
            return static::get();
        } catch (\Throwable) {
            return null;
        }
    }

    public function orientation(string $orientation): static
    {
        $this->orientation = $orientation;

        return $this;
    }

    public function paper(string $paper): static
    {
        $this->paper = $paper;

        return $this;
    }

    public function margin(string $margin): static
    {
        $this->margin = $margin;

        return $this;
    }

    public function footer(string | Closure | null $view, ?Closure $data = null): static
    {
        $this->footerView = $view;
        $this->footerDataResolver = $data;

        return $this;
    }

    public function layoutView(string $view): static
    {
        $this->layoutView = $view;

        return $this;
    }

    /**
     * @param  array<int, string>  $columns
     */
    public function stripColumns(array $columns): static
    {
        $this->stripColumns = array_values(array_unique([...$this->stripColumns, ...$columns]));

        return $this;
    }

    public function autoRegister(bool $enabled = true): static
    {
        $this->autoRegister = $enabled;

        return $this;
    }

    public function getOrientation(): ?string
    {
        return $this->orientation;
    }

    public function getPaper(): ?string
    {
        return $this->paper;
    }

    public function getMargin(): ?string
    {
        return $this->margin;
    }

    public function getFooterView(): string | Closure | null
    {
        return $this->footerView;
    }

    public function getFooterDataResolver(): ?Closure
    {
        return $this->footerDataResolver;
    }

    public function getLayoutView(): ?string
    {
        return $this->layoutView;
    }

    /** @return array<int, string> */
    public function getStripColumns(): array
    {
        return $this->stripColumns;
    }

    public function isAutoRegisterEnabled(): bool
    {
        return $this->autoRegister ?? (bool) config('filaprint.auto_register', false);
    }
}
