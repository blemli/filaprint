<?php

namespace Blemli\Filaprint\Printing\Concerns;

use Blemli\Filaprint\FilaprintPlugin;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait HasPrintConfiguration
{
    protected ?string $printOrientation = null;

    protected ?string $printPaper = null;

    protected ?string $printMargin = null;

    protected string | Closure | null $printTitle = null;

    protected string | Closure | null $printFooterView = null;

    protected ?Closure $printFooterData = null;

    protected ?string $printLayoutView = null;

    public function landscape(): static
    {
        $this->printOrientation = 'landscape';

        return $this;
    }

    public function portrait(): static
    {
        $this->printOrientation = 'portrait';

        return $this;
    }

    public function orientation(string $orientation): static
    {
        $this->printOrientation = $orientation;

        return $this;
    }

    public function paper(string $paper): static
    {
        $this->printPaper = $paper;

        return $this;
    }

    public function margin(string $margin): static
    {
        $this->printMargin = $margin;

        return $this;
    }

    public function title(string | Closure $title): static
    {
        $this->printTitle = $title;

        return $this;
    }

    public function footer(string | Closure | null $view, ?Closure $data = null): static
    {
        $this->printFooterView = $view;
        $this->printFooterData = $data;

        return $this;
    }

    public function layoutView(string $view): static
    {
        $this->printLayoutView = $view;

        return $this;
    }

    public function resolvePrintOrientation(): string
    {
        return $this->printOrientation
            ?? FilaprintPlugin::tryGet()?->getOrientation()
            ?? config('filaprint.default_orientation')
            ?? 'portrait';
    }

    public function resolvePrintPaper(): string
    {
        return $this->printPaper
            ?? FilaprintPlugin::tryGet()?->getPaper()
            ?? config('filaprint.paper')
            ?? self::resolvePaperFromLocale();
    }

    public function resolvePrintMargin(): string
    {
        return $this->printMargin
            ?? FilaprintPlugin::tryGet()?->getMargin()
            ?? config('filaprint.margin')
            ?? '15mm';
    }

    public function resolvePrintLayoutView(): string
    {
        return $this->printLayoutView
            ?? FilaprintPlugin::tryGet()?->getLayoutView()
            ?? 'filaprint::layout';
    }

    public function resolvePrintFooterView(): ?string
    {
        $candidate = $this->printFooterView
            ?? FilaprintPlugin::tryGet()?->getFooterView()
            ?? config('filaprint.footer.view');

        if ($candidate instanceof Closure) {
            return null;
        }

        if ($candidate !== null) {
            return $candidate;
        }

        return config('filaprint.footer.enabled', true)
            ? 'filaprint::footer'
            : null;
    }

    public function resolvePrintFooterData(array $context = []): array
    {
        $closure = $this->printFooterData
            ?? FilaprintPlugin::tryGet()?->getFooterDataResolver();

        $user = Auth::user();
        $userName = ($user instanceof Model) ? $user->getAttribute('name') : null;

        $base = [
            'url' => config('filaprint.footer.show_url', true) ? ($context['url'] ?? request()->fullUrl()) : null,
            'date' => config('filaprint.footer.show_date', true) ? now() : null,
            'user' => config('filaprint.footer.show_user', true) ? $userName : null,
        ];

        if ($closure instanceof Closure) {
            $extra = (array) $closure($context);

            return array_merge($base, $extra);
        }

        return $base;
    }

    public function resolvePrintTitle(string $fallback): string
    {
        $title = $this->printTitle;

        if ($title instanceof Closure) {
            $title = $title();
        }

        return $title ?? $fallback;
    }

    protected static function resolvePaperFromLocale(): string
    {
        $locale = app()->getLocale();
        $region = strtoupper(last(preg_split('/[-_]/', $locale)) ?: '');

        $map = config('filaprint.paper_by_locale', []);

        return $map[$region] ?? config('filaprint.paper_fallback', 'A4');
    }
}
