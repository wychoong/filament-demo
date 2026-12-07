<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    // The `app` panel (tenancy) is disabled: the Inertia driver does not support tenancy yet (tenant registration
    // fails building the navigation without a tenant, and there is no tenant menu).
    // App\Providers\Filament\AppPanelProvider::class,
];
