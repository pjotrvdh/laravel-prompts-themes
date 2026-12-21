<?php

namespace Pjotrvdh\LaravelPromptsThemes;

use Laravel\Prompts\Prompt;
use Laravel\Prompts\Spinner;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class PromptsThemesServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('prompts-themes')
            ->hasConfigFile();
    }

    public function packageBooted(): void
    {
        $spinner = config('prompts-themes.spinner');

        if ($spinner === null) {
            return;
        }

        // Resolved once here, so a wrong config fails at boot instead of when a spinner first shows.
        $this->app->instance(SpinnerDefinition::class, SpinnerDefinition::fromConfig($spinner));

        Prompt::addTheme('prompts-themes', [
            Spinner::class => ConfiguredSpinnerRenderer::class,
        ]);
        Prompt::theme('prompts-themes');
    }
}
