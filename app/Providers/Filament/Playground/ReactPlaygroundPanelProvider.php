<?php

namespace App\Providers\Filament\Playground;

use Filament\Panel;

class ReactPlaygroundPanelProvider extends PlaygroundPanelProvider
{
    protected function getId(): string
    {
        return 'react';
    }

    protected function getLabel(): string
    {
        return 'React';
    }

    protected function frontend(Panel $panel): Panel
    {
        return $panel->react();
    }

    protected function getOtherPanel(): PlaygroundPanelProvider
    {
        return new VuePlaygroundPanelProvider($this->app);
    }
}
