<?php

namespace App\Http\Middleware;

use App\Filament\Playground\ThemePlayground;
use Closure;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Registers the palettes picked in the theme playground. A panel's `colors()` are registered when the panel boots,
 * before the session has started, so a closure there cannot read the session; this runs after `StartSession`, and
 * the colours are printed later, when the page renders.
 */
class ApplyThemePlaygroundColors
{
    public function handle(Request $request, Closure $next): Response
    {
        FilamentColor::register(ThemePlayground::getColors(ThemePlayground::current()));

        return $next($request);
    }
}
