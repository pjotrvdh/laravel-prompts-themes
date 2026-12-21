<?php

use Laravel\Prompts\Spinner;
use Pjotrvdh\LaravelPromptsThemes\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

/**
 * The renderer Laravel Prompts would use for this spinner right now.
 */
function renderer(Spinner $spinner): callable
{
    return (fn () => $this->getRenderer())->call($spinner);
}

/**
 * Render the spinner's given animation frame, as Laravel Prompts would.
 */
function renderFrame(Spinner $spinner, int $count): string
{
    $spinner->count = $count;

    return renderer($spinner)($spinner);
}
