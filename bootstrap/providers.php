<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\Playground\ReactPlaygroundPanelProvider;
use App\Providers\Filament\Playground\VuePlaygroundPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    ReactPlaygroundPanelProvider::class,
    VuePlaygroundPanelProvider::class,
    // The `app` panel (tenancy) is disabled: the Inertia driver does not support tenancy yet (tenant registration
    // fails building the navigation without a tenant, and there is no tenant menu).
    // App\Providers\Filament\AppPanelProvider::class,
];
