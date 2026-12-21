<?php

namespace Pjotrvdh\LaravelPromptsThemes;

use InvalidArgumentException;

final class SpinnerDefinition
{
    /**
     * @param  list<string>  $frames
     */
    public function __construct(
        public readonly array $frames,
        public readonly string $staticFrame,
        public readonly int $interval,
    ) {
        if ($frames === [] || $interval <= 0) {
            throw new InvalidArgumentException('A spinner needs at least one frame and a positive interval.');
        }
    }

    /**
     * Resolve the `prompts-themes.spinner` config value: a SpinnerTheme case, its string value (e.g. 'dots'),
     * or a custom spinner as ['frames' => [...], 'static_frame' => '...', 'interval' => 80].
     */
    public static function fromConfig(mixed $config): self
    {
        return match (true) {
            $config instanceof SpinnerTheme => $config->definition(),
            is_string($config) => (SpinnerTheme::tryFrom($config) ?? throw self::invalid(
                "unknown theme [{$config}]. Use a SpinnerTheme case, e.g. SpinnerTheme::Dots (see Upgrading in the README)"
            ))->definition(),
            is_array($config) => self::fromArray($config),
            default => throw self::invalid('expected a SpinnerTheme case, a theme value or a custom spinner array'),
        };
    }

    private static function fromArray(array $config): self
    {
        $frames = $config['frames'] ?? null;

        if (! is_array($frames) || $frames === [] || array_filter($frames, 'is_string') !== $frames) {
            throw self::invalid("'frames' must be a non-empty list of strings");
        }

        if (! is_string($config['static_frame'] ?? null)) {
            throw self::invalid("'static_frame' must be a string");
        }

        if (! is_int($config['interval'] ?? null) || $config['interval'] <= 0) {
            throw self::invalid("'interval' must be a positive number of milliseconds");
        }

        return new self(array_values($frames), $config['static_frame'], $config['interval']);
    }

    private static function invalid(string $reason): InvalidArgumentException
    {
        return new InvalidArgumentException("Invalid prompts-themes.spinner config: {$reason}.");
    }
}
