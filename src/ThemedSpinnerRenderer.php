<?php

namespace Pjotrvdh\LaravelPromptsThemes;

use Laravel\Prompts\Prompt;
use Laravel\Prompts\Themes\Default\SpinnerRenderer;

class ThemedSpinnerRenderer extends SpinnerRenderer
{
    public function __construct(Prompt $prompt, SpinnerDefinition $definition)
    {
        parent::__construct($prompt);

        $this->frames = $definition->frames;
        $this->staticFrame = $definition->staticFrame;
        $this->interval = $definition->interval;
    }
}
