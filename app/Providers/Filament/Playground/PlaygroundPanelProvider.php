<?php

namespace App\Providers\Filament\Playground;

use App\Filament\Pages\Auth\Login;
use App\Filament\Playground\Pages\ThemePlaygroundPage;
use App\Filament\Playground\ThemePlayground;
use App\Http\Middleware\ApplyThemePlaygroundColors;
use App\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Inertia\Assets\ReactComponent;
use Filament\Inertia\Assets\VueComponent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * A theme playground panel: the same page (`ThemePlaygroundPage`) served by one front end. The React and Vue panels
 * differ only in `frontend()`; each links to the other (a full page load, since the panel is part of the Inertia
 * asset version) and to the full demo.
 */
abstract class PlaygroundPanelProvider extends PanelProvider
{
    abstract protected function getId(): string;

    abstract protected function getLabel(): string;

    abstract protected function frontend(Panel $panel): Panel;

    abstract protected function getOtherPanel(): PlaygroundPanelProvider;

    public function panel(Panel $panel): Panel
    {
        $panel = $this->frontend($panel)
            ->id($this->getId())
            ->path("playground/{$this->getId()}")
            ->brandName("Theme playground ({$this->getLabel()})")
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login(Login::class)
            ->pages([
                ThemePlaygroundPage::class,
            ])
            ->navigationItems([
                NavigationItem::make("Open in {$this->getOtherPanel()->getLabel()}")
                    ->url(url("playground/{$this->getOtherPanel()->getId()}/theme"))
                    ->icon(Heroicon::OutlinedArrowsRightLeft)
                    ->sort(0),
                NavigationItem::make('Full demo')
                    ->url(url('/'))
                    ->icon(Heroicon::OutlinedArrowUturnLeft)
                    ->sort(1),
            ])
            ->maxContentWidth(Width::Full)
            // The demo's own front-end component for the customizer, one per front end; the panel loads its own.
            ->assets([
                ReactComponent::make('demo.token-customizer', public_path('filament/components/react/token-customizer.js')),
                VueComponent::make('demo.token-customizer', public_path('filament/components/vue/token-customizer.js')),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ApplyThemePlaygroundColors::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);

        // The colours, font and theming tokens the visitor picked in the customizer, from the session.
        return ThemePlayground::configurePanel($panel);
    }
}
