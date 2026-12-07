<?php

namespace App\Filament\Playground;

use Filament\Panel;
use Filament\Support\Colors\Color;
use Illuminate\Support\Str;

/**
 * The theme playground's settings: the choices the customizer offers, the ones the visitor picked (kept in the
 * session, so both playground panels share them), the panel configuration they make, and the PHP code for it.
 */
class ThemePlayground
{
    public const SESSION_KEY = 'theme-playground';

    /**
     * Accent colours (the `primary` palette). Amber is Filament's default.
     *
     * @var array<int, string>
     */
    public const PRIMARY_COLORS = ['amber', 'orange', 'red', 'rose', 'pink', 'fuchsia', 'purple', 'violet', 'indigo', 'blue', 'sky', 'cyan', 'teal', 'emerald', 'green', 'lime'];

    /**
     * Base colours (the `gray` palette: text, borders and muted surfaces). Zinc is Filament's default.
     *
     * @var array<int, string>
     */
    public const GRAY_COLORS = ['zinc', 'slate', 'gray', 'neutral', 'stone', 'mauve', 'olive', 'mist', 'taupe'];

    /**
     * Fonts, loaded from Bunny Fonts (the panel's default font provider).
     *
     * @var array<string, string>
     */
    public const FONTS = [
        'inter' => 'Inter',
        'albert-sans' => 'Albert Sans',
        'figtree' => 'Figtree',
        'geist' => 'Geist',
        'ibm-plex-sans' => 'IBM Plex Sans',
        'outfit' => 'Outfit',
        'lora' => 'Lora',
        'jetbrains-mono' => 'JetBrains Mono',
    ];

    /**
     * Page and card colours, light and dark. `default` keeps Filament's (`gray-50` / white, `gray-950` / `gray-900`).
     *
     * @var array<string, array{label: string, light: array{background: string, card: string} | null, dark: array{background: string, card: string} | null}>
     */
    public const SURFACES = [
        'default' => [
            'label' => 'Default',
            'light' => null,
            'dark' => null,
        ],
        'paper' => [
            'label' => 'Paper',
            'light' => ['background' => 'oklch(0.96 0.02 85)', 'card' => 'oklch(0.995 0.006 85)'],
            'dark' => ['background' => 'oklch(0.18 0.012 70)', 'card' => 'oklch(0.23 0.014 70)'],
        ],
        'frost' => [
            'label' => 'Frost',
            'light' => ['background' => 'oklch(0.97 0.012 240)', 'card' => 'oklch(1 0 0)'],
            'dark' => ['background' => 'oklch(0.17 0.03 250)', 'card' => 'oklch(0.23 0.035 250)'],
        ],
        'flat' => [
            'label' => 'Flat',
            'light' => ['background' => 'oklch(1 0 0)', 'card' => 'oklch(1 0 0)'],
            'dark' => ['background' => 'oklch(0.145 0 0)', 'card' => 'oklch(0.145 0 0)'],
        ],
        'contrast' => [
            'label' => 'Contrast',
            'light' => ['background' => 'oklch(0.92 0.004 286)', 'card' => 'oklch(1 0 0)'],
            'dark' => ['background' => 'oklch(0 0 0)', 'card' => 'oklch(0.2 0.006 286)'],
        ],
    ];

    /**
     * @var array<int, string>
     */
    public const RADII = ['none', 'sm', 'md', 'lg', 'xl', 'full'];

    /**
     * @var array<int, string>
     */
    public const DENSITIES = ['compact', 'default', 'comfortable'];

    /**
     * Starting points, each a full set of settings.
     *
     * @var array<string, array{label: string, settings: array<string, string>}>
     */
    public const PRESETS = [
        'filament' => [
            'label' => 'Filament',
            'settings' => ['primary' => 'amber', 'gray' => 'zinc', 'surface' => 'default', 'font' => 'inter', 'radius' => 'lg', 'density' => 'default'],
        ],
        'editorial' => [
            'label' => 'Editorial',
            'settings' => ['primary' => 'emerald', 'gray' => 'stone', 'surface' => 'paper', 'font' => 'lora', 'radius' => 'xl', 'density' => 'comfortable'],
        ],
        'console' => [
            'label' => 'Console',
            'settings' => ['primary' => 'indigo', 'gray' => 'slate', 'surface' => 'frost', 'font' => 'jetbrains-mono', 'radius' => 'sm', 'density' => 'compact'],
        ],
        'playful' => [
            'label' => 'Playful',
            'settings' => ['primary' => 'fuchsia', 'gray' => 'mauve', 'surface' => 'flat', 'font' => 'outfit', 'radius' => 'full', 'density' => 'comfortable'],
        ],
        'minimal' => [
            'label' => 'Minimal',
            'settings' => ['primary' => 'blue', 'gray' => 'neutral', 'surface' => 'contrast', 'font' => 'geist', 'radius' => 'none', 'density' => 'default'],
        ],
    ];

    /**
     * The visitor's settings: the session's, or Filament's defaults.
     *
     * @return array{primary: string, gray: string, surface: string, font: string, radius: string, density: string}
     */
    public static function current(): array
    {
        /** @var array<string, string> $settings */
        $settings = session(static::SESSION_KEY, []);

        return static::normalize($settings);
    }

    /**
     * Keeps only known settings and values, filling the rest from Filament's defaults.
     *
     * @param  array<mixed>  $settings
     * @return array{primary: string, gray: string, surface: string, font: string, radius: string, density: string}
     */
    public static function normalize(array $settings): array
    {
        $defaults = static::PRESETS['filament']['settings'];

        $pick = fn (string $key, array $allowed): string => in_array($settings[$key] ?? null, $allowed, strict: true) ? $settings[$key] : $defaults[$key];

        return [
            'primary' => $pick('primary', static::PRIMARY_COLORS),
            'gray' => $pick('gray', static::GRAY_COLORS),
            'surface' => $pick('surface', array_keys(static::SURFACES)),
            'font' => $pick('font', array_keys(static::FONTS)),
            'radius' => $pick('radius', static::RADII),
            'density' => $pick('density', static::DENSITIES),
        ];
    }

    /**
     * @param  array<mixed>  $settings
     * @return array{primary: string, gray: string, surface: string, font: string, radius: string, density: string}
     */
    public static function save(array $settings): array
    {
        $settings = static::normalize($settings);

        session()->put(static::SESSION_KEY, $settings);

        return $settings;
    }

    /**
     * Configures a panel from the visitor's settings. The closures are evaluated when the page renders, so the server
     * renders the saved theme on the next full page load (including a visit from the other playground panel). The
     * palettes are registered by the `ApplyThemePlaygroundColors` middleware instead: a panel's `colors()` are read
     * when the panel boots, before the session has started.
     */
    public static function configurePanel(Panel $panel): Panel
    {
        return $panel
            ->font(fn (): string => static::FONTS[static::current()['font']])
            ->tokens(
                fn (): array => static::getTokens(static::current())['light'],
                dark: fn (): array => static::getTokens(static::current())['dark'],
            );
    }

    /**
     * @param  array{surface: string, radius: string, density: string}  $settings
     * @return array{light: array<string, string>, dark: array<string, string>}
     */
    public static function getTokens(array $settings): array
    {
        $surface = static::SURFACES[$settings['surface']];

        return [
            'light' => [
                'radius' => $settings['radius'],
                'density' => $settings['density'],
                ...($surface['light'] ?? []),
            ],
            'dark' => $surface['dark'] ?? [],
        ];
    }

    /**
     * @param  array{primary: string, gray: string}  $settings
     * @return array<string, array<int | string, string>>
     */
    public static function getColors(array $settings): array
    {
        return [
            'primary' => static::getPalette($settings['primary']),
            'gray' => static::getPalette($settings['gray']),
        ];
    }

    /**
     * @return array<int | string, string>
     */
    public static function getPalette(string $name): array
    {
        return Color::all()[$name];
    }

    /**
     * The choices, with what the customizer needs to preview them in the browser without a request: palettes, the
     * font stylesheet URLs and the CSS values of each radius, density and surface.
     *
     * @return array<string, mixed>
     */
    public static function getOptions(): array
    {
        $palette = fn (string $name): array => [
            'key' => $name,
            'label' => Str::headline($name),
            'palette' => static::getPalette($name),
        ];

        return [
            'presets' => collect(static::PRESETS)
                ->map(fn (array $preset, string $key): array => [
                    'key' => $key,
                    'label' => $preset['label'],
                    'settings' => $preset['settings'],
                    'swatches' => [
                        static::getPalette($preset['settings']['primary'])[500],
                        static::getPalette($preset['settings']['gray'])[500],
                        static::SURFACES[$preset['settings']['surface']]['light']['background'] ?? static::getPalette($preset['settings']['gray'])[50],
                    ],
                ])
                ->values()
                ->all(),
            'primary' => array_map($palette, static::PRIMARY_COLORS),
            'gray' => array_map($palette, static::GRAY_COLORS),
            'surfaces' => collect(static::SURFACES)
                ->map(fn (array $surface, string $key): array => ['key' => $key, ...$surface])
                ->values()
                ->all(),
            'fonts' => collect(static::FONTS)
                ->map(fn (string $family, string $key): array => [
                    'key' => $key,
                    'label' => $family,
                    'family' => $family,
                    // The URL `BunnyFontProvider` loads, so the preview loads the same stylesheet the server would.
                    'url' => 'https://fonts.bunny.net/css?family=' . Str::kebab($family) . ':400,500,600,700&display=swap',
                ])
                ->values()
                ->all(),
            'radii' => collect(static::RADII)
                ->map(fn (string $radius): array => ['key' => $radius, 'label' => Str::headline($radius), 'value' => Panel::RADII[$radius]])
                ->all(),
            'densities' => collect(static::DENSITIES)
                ->map(fn (string $density): array => ['key' => $density, 'label' => Str::headline($density), 'value' => Panel::DENSITIES[$density]])
                ->all(),
        ];
    }

    /**
     * The panel configuration for the settings, as PHP, leaving out what is Filament's default.
     *
     * @param  array{primary: string, gray: string, surface: string, font: string, radius: string, density: string}  $settings
     */
    public static function getCode(array $settings): string
    {
        $defaults = static::PRESETS['filament']['settings'];
        $lines = ['$panel'];

        $colors = collect(['primary', 'gray'])
            ->reject(fn (string $key): bool => $settings[$key] === $defaults[$key])
            ->map(fn (string $key): string => "        '{$key}' => Color::" . Str::studly($settings[$key]) . ',');

        if ($colors->isNotEmpty()) {
            $lines[] = '    ->colors([';
            array_push($lines, ...$colors->all());
            $lines[] = '    ])';
        }

        if ($settings['font'] !== $defaults['font']) {
            $lines[] = "    ->font('" . static::FONTS[$settings['font']] . "')";
        }

        $tokens = static::getTokens($settings);
        $light = collect($tokens['light'])
            ->reject(fn (string $value, string $name): bool => in_array($name, ['radius', 'density'], strict: true) && $value === $defaults[$name]);
        $format = fn ($tokens): string => '[' . $tokens->map(fn (string $value, string $name): string => "'{$name}' => '{$value}'")->implode(', ') . ']';

        if ($light->isNotEmpty() || filled($tokens['dark'])) {
            $lines[] = '    ->tokens(';
            $lines[] = '        ' . $format($light) . ',';

            if (filled($tokens['dark'])) {
                $lines[] = '        dark: ' . $format(collect($tokens['dark'])) . ',';
            }

            $lines[] = '    )';
        }

        if (count($lines) === 1) {
            return "\$panel; // Filament's defaults";
        }

        return implode("\n", $lines) . ';';
    }
}
