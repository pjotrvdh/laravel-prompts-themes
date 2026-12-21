<?php

namespace Pjotrvdh\LaravelPromptsThemes;

use Laravel\Prompts\Spinner;

/**
 * A Laravel Prompts spinner with its own frames, independent of the active Prompts theme.
 */
class ThemedSpinner extends Spinner
{
    private readonly SpinnerDefinition $definition;

    public function __construct(string $message, SpinnerTheme|SpinnerDefinition $spinner)
    {
        parent::__construct($message);

        $this->definition = $spinner instanceof SpinnerTheme ? $spinner->definition() : $spinner;
    }

    /**
     * Prompts looks up renderers by class in the active theme; this spinner always brings its own.
     */
    protected function getRenderer(): callable
    {
        return new ThemedSpinnerRenderer($this, $this->definition);
    }
}
