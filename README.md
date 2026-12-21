# Laravel Prompt Themes

[![Latest Version on Packagist](https://img.shields.io/packagist/v/pjotrvdh/laravel-prompts-themes.svg?style=flat-square)](https://packagist.org/packages/pjotrvdh/laravel-prompts-themes)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)
[![Total Downloads](https://img.shields.io/packagist/dt/pjotrvdh/laravel-prompts-themes.svg?style=flat-square)](https://packagist.org/packages/pjotrvdh/laravel-prompts-themes)

Extra spinners for [Laravel Prompts](https://laravel.com/docs/prompts): set one for your whole app, or pick one per `spin()` call.

## Getting Started

### 1. Install

Run the following command:

```bash
composer require pjotrvdh/laravel-prompts-themes
```

### 2. Publish

Publish the config file. You only need it to change the spinner for your whole app; picking one per call (step 4) works without it.

```bash
php artisan vendor:publish --tag=prompts-themes-config
```

### 3. Configure

Nothing changes until you pick a theme. Set the spinner in `config/prompts-themes.php`:

```php
use Pjotrvdh\LaravelPromptsThemes\SpinnerTheme;

return [
    'spinner' => SpinnerTheme::Dots,
];
```

The theme's value works too, which is handy with an environment variable:

```php
return [
    'spinner' => env('PROMPTS_SPINNER', 'dots'),
];
```

Or define your own spinner:

```php
return [
    'spinner' => [
        'frames' => ['-', '\\', '|', '/'],
        'static_frame' => '|',
        'interval' => 130,
    ],
];
```

Leave it `null` to keep the default Laravel Prompts spinner. An invalid value throws an exception when the app boots.

Setting a spinner activates this package's own Laravel Prompts theme. It replaces a theme your app set with `Prompt::theme()`; all other prompts keep the default renderers.

### 4. Pick a spinner per call

To use different spinners side by side, import this package's `spin()` instead of the one from Laravel Prompts. It takes the same arguments, plus an optional `spinner`:

```php
use Pjotrvdh\LaravelPromptsThemes\SpinnerTheme;

use function Pjotrvdh\LaravelPromptsThemes\spin;

spin(static fn () => sleep(3), 'Fetching response...', spinner: SpinnerTheme::Dots);
spin(static fn () => sleep(3), 'Uploading...', spinner: SpinnerTheme::Pong);
spin(static fn () => sleep(3), 'Working...'); // the configured spinner, or the Laravel Prompts default
```

A custom spinner works too:

```php
use Pjotrvdh\LaravelPromptsThemes\SpinnerDefinition;

spin(static fn () => sleep(3), 'Working...', spinner: new SpinnerDefinition(
    frames: ['-', '\\', '|', '/'],
    staticFrame: '|',
    interval: 130,
));
```

This needs no config and doesn't touch the active Prompts theme. If you work with prompt objects, use `ThemedSpinner`:

```php
use Pjotrvdh\LaravelPromptsThemes\ThemedSpinner;

(new ThemedSpinner('Uploading...', SpinnerTheme::Pong))->spin($callback);
```

### 5. Examples
| Theme                               | Example                                                                                       |
|:------------------------------------|:----------------------------------------------------------------------------------------------|
| `SpinnerTheme::Aesthetic`           | ![aesthetic.gif](docs-assets/aesthetic.gif)                                                   |
| `SpinnerTheme::Arrows`              | ![arrows.gif](docs-assets/arrows.gif)                                                         |
| `SpinnerTheme::Bounce`              | ![bounce.gif](docs-assets/bounce.gif)                                                         |
| `SpinnerTheme::BouncingBall`        | ![bouncing-ball.gif](docs-assets/bouncing-ball.gif)                                           |
| `SpinnerTheme::BouncingBar`         | ![bouncing-bar.gif](docs-assets/bouncing-bar.gif)                                             |
| `SpinnerTheme::Clock`               | ![clock.gif](docs-assets/clock.gif)                                                           |
| `SpinnerTheme::Dots`                | ![dots.gif](docs-assets/dots.gif)                                                             |
| `SpinnerTheme::Dots2`               | ![dots-2.gif](docs-assets/dots-2.gif)                                                         |
| `SpinnerTheme::Dots3`               | ![dots-3.gif](docs-assets/dots-3.gif)                                                         |
| `SpinnerTheme::Dots4`               | ![dots-4.gif](docs-assets/dots-4.gif)                                                         |
| `SpinnerTheme::Dots5`               | ![dots-5.gif](docs-assets/dots-5.gif)                                                         |
| `SpinnerTheme::Dots6`               | ![dots-6.gif](docs-assets/dots-6.gif)                                                         |
| `SpinnerTheme::Dots7`               | ![dots-7.gif](docs-assets/dots-7.gif)                                                         |
| `SpinnerTheme::Dots8`               | ![dots-8.gif](docs-assets/dots-8.gif)                                                         |
| `SpinnerTheme::Dots9`               | ![dots-9.gif](docs-assets/dots-9.gif)                                                         |
| `SpinnerTheme::Dots10`              | ![dots-10.gif](docs-assets/dots-10.gif)                                                       |
| `SpinnerTheme::Dots11`              | ![dots-11.gif](docs-assets/dots-11.gif)                                                       |
| `SpinnerTheme::Dots12`              | ![dots-12.gif](docs-assets/dots-12.gif)                                                       |
| `SpinnerTheme::Dots13`              | ![dots-13.gif](docs-assets/dots-13.gif)                                                       |
| `SpinnerTheme::GrowHorizontal`      | ![grow-horizontal.gif](docs-assets/grow-horizontal.gif)                                       |
| `SpinnerTheme::GrowPulseHorizontal` | ![grow-pulse-horizontal.gif](docs-assets/grow-pulse-horizontal.gif)                           |
| `SpinnerTheme::GrowPulseVertical`   | ![grow-pulse-vertical.gif](docs-assets/grow-pulse-vertical.gif)                               |
| `SpinnerTheme::GrowVertical`        | ![grow-vertical.gif](docs-assets/grow-vertical.gif)                                           |
| `SpinnerTheme::Hearts`              | ![hearts.gif](docs-assets/hearts.gif)                                                         |
| `SpinnerTheme::Line`                | ![line.gif](docs-assets/line.gif)                                                             |
| `SpinnerTheme::Material`            | ![material.gif](docs-assets/material.gif)                                                     |
| `SpinnerTheme::Moon`                | ![moon.gif](docs-assets/moon.gif)                                                             |
| `SpinnerTheme::Noise`               | ![noise.gif](docs-assets/noise.gif)                                                           |
| `SpinnerTheme::Point`               | ![point.gif](docs-assets/point.gif)                                                           |
| `SpinnerTheme::Pong`                | ![pong.gif](docs-assets/pong.gif)                                                             |
| `SpinnerTheme::Sand`                | ![sand.gif](docs-assets/sand.gif)                                                             |
| `SpinnerTheme::SimpleDots`          | ![simple-dots.gif](docs-assets/simple-dots.gif)                                               |
| `SpinnerTheme::SimpleDotsScrolling` | ![simple-dots-scrolling.gif](docs-assets/simple-dots-scrolling.gif)                           |
| `SpinnerTheme::SquareCorners`       | ![square-corners.gif](docs-assets/square-corners.gif)                                         |
| `SpinnerTheme::TimeTravel`          | ![time-travel.gif](docs-assets/time-travel.gif)                                               |
| `SpinnerTheme::Triangle`            | ![triangle.gif](docs-assets/triangle.gif)                                                     |

## Upgrading

The `SpinnerRenderer*` classes are replaced by the `SpinnerTheme` enum. If you published the config, change the class to its case:

```php
// Before
'spinner' => Spinner\SpinnerRendererDots::class,

// After
'spinner' => SpinnerTheme::Dots,
```

Without a published config the spinner no longer changes to Dots: publish the config and set a theme to keep it.

## Contributing

Pull requests are more than welcome. You must follow the PSR coding standards.

The example GIFs are drawn with Pillow inside ddev, one exact spinner cycle per GIF. Run `ddev exec python3 scripts/draw-gifs.py` to draw all themes, or pass theme values (e.g. `ddev exec python3 scripts/draw-gifs.py dots pong`) to draw only those.

## License

The MIT License (MIT). Please see [LICENSE](LICENSE.md) for more information.
