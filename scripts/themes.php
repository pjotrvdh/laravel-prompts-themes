<?php

/*
 * Prints every SpinnerTheme as JSON, for scripts/draw-gifs.py.
 */

use Pjotrvdh\LaravelPromptsThemes\SpinnerTheme;

require __DIR__.'/../vendor/autoload.php';

echo json_encode(array_map(fn (SpinnerTheme $theme) => [
    'value' => $theme->value,
    'name' => $theme->name,
    'frames' => $theme->definition()->frames,
    'interval' => $theme->definition()->interval,
], SpinnerTheme::cases()), JSON_UNESCAPED_UNICODE);
