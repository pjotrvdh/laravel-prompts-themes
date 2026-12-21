<?php

use Pjotrvdh\LaravelPromptsThemes\SpinnerTheme;

return [
    /*
     * The spinner to use. Leave null to keep the default Laravel Prompts spinner.
     *
     * Use a SpinnerTheme case, e.g. SpinnerTheme::Dots, its value, e.g. env('PROMPTS_SPINNER', 'dots'),
     * or a custom spinner:
     * ['frames' => ['-', '\\', '|', '/'], 'static_frame' => '|', 'interval' => 130]
     */
    'spinner' => null,
];
