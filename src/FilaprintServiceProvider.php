<?php

namespace Blemli\Filaprint;

use Blemli\Filaprint\Testing\TestsFilaprint;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Livewire\Features\SupportTesting\Testable;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilaprintServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filaprint';

    public static string $viewNamespace = 'filaprint';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasConfigFile()
            ->hasViews(static::$viewNamespace)
            ->hasTranslations()
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command
                    ->publishConfigFile()
                    ->endWith(fn (InstallCommand $command) => $this->promptAutoRegister($command))
                    ->askToStarRepoOnGitHub('blemli/filaprint');
            });
    }

    public function packageBooted(): void
    {
        FilamentAsset::register($this->getAssets(), $this->getAssetPackageName());

        if (class_exists(Testable::class)) {
            Testable::mixin(new TestsFilaprint);
        }
    }

    protected function getAssetPackageName(): string
    {
        return 'blemli/filaprint';
    }

    /**
     * @return array<int, Asset>
     */
    protected function getAssets(): array
    {
        return [
            Js::make('filaprint', __DIR__ . '/../resources/js/index.js'),
        ];
    }

    protected function promptAutoRegister(InstallCommand $command): void
    {
        $enable = $command->confirm(
            'Should Filaprint register a Print action on every table by default?',
            false,
        );

        $configPath = config_path('filaprint.php');

        if (! is_file($configPath)) {
            $command->warn('config/filaprint.php was not found — publish the config first to persist this choice.');

            return;
        }

        $contents = (string) file_get_contents($configPath);
        $value = $enable ? 'true' : 'false';

        $replaced = preg_replace(
            "/('auto_register'\\s*=>\\s*)(true|false)/",
            "$1{$value}",
            $contents,
            1,
            $count,
        );

        if ($count > 0 && $replaced !== null) {
            file_put_contents($configPath, $replaced);
            $command->info("Filaprint auto_register set to {$value}.");
        } else {
            $command->warn("Could not update config/filaprint.php — set 'auto_register' => {$value} manually.");
        }
    }
}
