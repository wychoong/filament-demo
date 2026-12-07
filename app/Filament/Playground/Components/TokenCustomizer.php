<?php

namespace App\Filament\Playground\Components;

use App\Filament\Playground\ThemePlayground;
use Filament\Schemas\Components\Component;
use Filament\Support\Components\Attributes\Exposed;
use Filament\Support\Frontend\Frontend;
use Filament\Support\Icons\Heroicon;

/**
 * The theme playground's side panel: rendered by the demo's own components (`resources/js/filament/token-customizer.tsx`
 * for React panels, `token-customizer.vue` for Vue panels), which preview a change at once by setting the CSS
 * variables in the browser and save it with `save()`.
 */
class TokenCustomizer extends Component
{
    protected string $view = 'demo.token-customizer';

    public static function make(): static
    {
        $static = app(static::class);
        $static->configure();

        return $static;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->key('token-customizer');
    }

    /**
     * Saves the settings in the session, where the playground panels read them, and answers them with the PHP code
     * that configures a panel the same way.
     *
     * @param  array<mixed>  $settings
     * @return array{settings: array<string, string>, code: string}
     */
    #[Exposed]
    public function save(array $settings = []): array
    {
        $settings = ThemePlayground::save($settings);

        return [
            'settings' => $settings,
            'code' => ThemePlayground::getCode($settings),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getFrontendProps(): array
    {
        $settings = ThemePlayground::current();

        return [
            ...parent::getFrontendProps(),
            'settings' => $settings,
            'defaults' => ThemePlayground::PRESETS['filament']['settings'],
            'options' => ThemePlayground::getOptions(),
            'code' => ThemePlayground::getCode($settings),
            'icons' => [
                'shuffle' => Frontend::icon(Heroicon::OutlinedSparkles),
                'reset' => Frontend::icon(Heroicon::OutlinedArrowUturnLeft),
                'light' => Frontend::icon(Heroicon::OutlinedSun),
                'dark' => Frontend::icon(Heroicon::OutlinedMoon),
                'copy' => Frontend::icon(Heroicon::OutlinedClipboardDocument),
                'copied' => Frontend::icon(Heroicon::OutlinedCheck),
            ],
        ];
    }
}
