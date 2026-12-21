<?php

use Laravel\Prompts\Prompt;
use Pjotrvdh\LaravelPromptsThemes\SpinnerDefinition;
use Pjotrvdh\LaravelPromptsThemes\SpinnerTheme;
use Pjotrvdh\LaravelPromptsThemes\ThemedSpinner;

use function Pjotrvdh\LaravelPromptsThemes\spin;

it('renders the theme it was given', function () {
    $spinner = new ThemedSpinner('Loading', SpinnerTheme::Pong);

    expect(renderFrame($spinner, 1))->toContain(SpinnerTheme::Pong->definition()->frames[1], 'Loading')
        ->and($spinner->interval)->toBe(SpinnerTheme::Pong->definition()->interval);
});

it('renders a custom spinner definition', function () {
    $spinner = new ThemedSpinner('Loading', new SpinnerDefinition(['<1>', '<2>'], '<0>', 50));

    expect(renderFrame($spinner, 1))->toContain('<2>', 'Loading')->not->toContain('<1>')
        ->and($spinner->interval)->toBe(50);
});

it('keeps its own theme while the configured theme is active', function () {
    $this->bootWithSpinner(SpinnerTheme::Pong);

    $spinner = new ThemedSpinner('Loading', SpinnerTheme::Arrows);

    expect(Prompt::theme())->toBe('prompts-themes')
        ->and(renderFrame($spinner, 1))->toContain(SpinnerTheme::Arrows->definition()->frames[1])
        ->and($spinner->interval)->toBe(SpinnerTheme::Arrows->definition()->interval);
});

it('spins with the given theme and returns the callback result', function () {
    Prompt::fake();

    $result = spin(static fn () => 'done', 'Fetching response...', spinner: SpinnerTheme::Pong);

    expect($result)->toBe('done');
    Prompt::assertStrippedOutputContains(SpinnerTheme::Pong->definition()->staticFrame.' Fetching response...');
});

it('spins like Laravel Prompts without a spinner', function () {
    Prompt::fake();

    $result = spin(static fn () => 'done', 'Fetching response...');

    expect($result)->toBe('done');
    Prompt::assertStrippedOutputContains('⠶ Fetching response...');
});
