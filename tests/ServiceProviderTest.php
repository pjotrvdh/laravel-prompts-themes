<?php

use Laravel\Prompts\Prompt;
use Laravel\Prompts\Spinner;
use Pjotrvdh\LaravelPromptsThemes\SpinnerDefinition;
use Pjotrvdh\LaravelPromptsThemes\SpinnerTheme;
use Pjotrvdh\LaravelPromptsThemes\ConfiguredSpinnerRenderer;

it('keeps the default Laravel Prompts spinner when no theme is configured', function () {
    expect(config('prompts-themes.spinner'))->toBeNull()
        ->and(Prompt::theme())->toBe('default')
        ->and(app()->bound(SpinnerDefinition::class))->toBeFalse();
});

it('renders the configured theme', function () {
    $this->bootWithSpinner(SpinnerTheme::Pong);

    $spinner = new Spinner('Loading');
    $output = renderFrame($spinner, 1);

    expect(Prompt::theme())->toBe('prompts-themes')
        ->and(renderer($spinner))->toBeInstanceOf(ConfiguredSpinnerRenderer::class)
        ->and($output)->toContain(SpinnerTheme::Pong->definition()->frames[1], 'Loading')
        ->and($spinner->interval)->toBe(SpinnerTheme::Pong->definition()->interval);
});

it('fails at boot on an invalid config', function () {
    expect(fn () => $this->bootWithSpinner('wobble'))
        ->toThrow(InvalidArgumentException::class, 'unknown theme [wobble]');
});
