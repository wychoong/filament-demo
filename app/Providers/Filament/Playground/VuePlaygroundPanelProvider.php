<?php

namespace App\Providers\Filament\Playground;

use Filament\Panel;

class VuePlaygroundPanelProvider extends PlaygroundPanelProvider
{
    protected function getId(): string
    {
        return 'vue';
    }

    protected function getLabel(): string
    {
        return 'Vue';
    }

    protected function frontend(Panel $panel): Panel
    {
        return $panel->vue();
    }

    protected function getOtherPanel(): PlaygroundPanelProvider
    {
        return new ReactPlaygroundPanelProvider($this->app);
    }
}
