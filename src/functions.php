<?php

namespace Pjotrvdh\LaravelPromptsThemes;

use Closure;
use Laravel\Prompts\Spinner;

/**
 * Drop-in for Laravel\Prompts\spin() that can pick a spinner per call.
 * Without one it behaves like the Prompts version: the configured or default spinner.
 *
 * @template TReturn of mixed
 *
 * @param  Closure(): TReturn  $callback
 * @return TReturn
 */
function spin(Closure $callback, string $message = '', SpinnerTheme|SpinnerDefinition|null $spinner = null): mixed
{
    $prompt = $spinner === null ? new Spinner($message) : new ThemedSpinner($message, $spinner);

    return $prompt->spin($callback);
}
