<?php

use Pjotrvdh\LaravelPromptsThemes\SpinnerDefinition;
use Pjotrvdh\LaravelPromptsThemes\SpinnerTheme;

it('has a valid definition for every theme', function (SpinnerTheme $theme) {
    $definition = $theme->definition();

    expect($definition->frames)->not->toBeEmpty()->each->toBeString()
        ->and($definition->staticFrame)->not->toBe('')
        ->and($definition->interval)->toBeGreaterThan(0);
})->with(SpinnerTheme::cases());

it('resolves a theme case and its value', function () {
    expect(SpinnerDefinition::fromConfig(SpinnerTheme::Dots))->toEqual(SpinnerTheme::Dots->definition())
        ->and(SpinnerDefinition::fromConfig('dots'))->toEqual(SpinnerTheme::Dots->definition());
});

it('resolves a custom spinner', function () {
    $definition = SpinnerDefinition::fromConfig([
        'frames' => ['a' => '-', 'b' => '|'],
        'static_frame' => '|',
        'interval' => 130,
    ]);

    expect($definition->frames)->toBe(['-', '|'])
        ->and($definition->staticFrame)->toBe('|')
        ->and($definition->interval)->toBe(130);
});

it('rejects an invalid config with a clear message', function (mixed $config, string $message) {
    expect(fn () => SpinnerDefinition::fromConfig($config))
        ->toThrow(InvalidArgumentException::class, $message);
})->with([
    'unknown theme' => ['wobble', 'unknown theme [wobble]'],
    'old renderer class' => ['Pjotrvdh\LaravelPromptsThemes\Themes\Spinner\SpinnerRendererDots', 'see Upgrading in the README'],
    'wrong type' => [80, 'expected a SpinnerTheme case'],
    'no frames' => [['static_frame' => '|', 'interval' => 80], "'frames' must be a non-empty list of strings"],
    'empty frames' => [['frames' => [], 'static_frame' => '|', 'interval' => 80], "'frames' must be a non-empty list of strings"],
    'non-string frame' => [['frames' => ['-', 1], 'static_frame' => '|', 'interval' => 80], "'frames' must be a non-empty list of strings"],
    'no static frame' => [['frames' => ['-'], 'interval' => 80], "'static_frame' must be a string"],
    'zero interval' => [['frames' => ['-'], 'static_frame' => '-', 'interval' => 0], "'interval' must be a positive number"],
]);
