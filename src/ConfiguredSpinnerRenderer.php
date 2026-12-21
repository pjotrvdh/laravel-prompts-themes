<?php

namespace Pjotrvdh\LaravelPromptsThemes;

use Laravel\Prompts\Prompt;

/**
 * The renderer of this package's Prompts theme: Prompts passes only the prompt, so the spinner comes from the config.
 */
class ConfiguredSpinnerRenderer extends ThemedSpinnerRenderer
{
    public function __construct(Prompt $prompt)
    {
        parent::__construct($prompt, app(SpinnerDefinition::class));
    }
}
