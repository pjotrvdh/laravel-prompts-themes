<?php

namespace Pjotrvdh\LaravelPromptsThemes\Tests;

use Laravel\Prompts\Prompt;
use Orchestra\Testbench\TestCase as Orchestra;
use Pjotrvdh\LaravelPromptsThemes\PromptsThemesServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [PromptsThemesServiceProvider::class];
    }

    protected function tearDown(): void
    {
        Prompt::theme('default');

        parent::tearDown();
    }

    /**
     * Boot the package again with the given spinner config, as the app would with that config.
     */
    protected function bootWithSpinner(mixed $spinner): void
    {
        config()->set('prompts-themes.spinner', $spinner);

        $this->app->getProvider(PromptsThemesServiceProvider::class)->packageBooted();
    }
}
