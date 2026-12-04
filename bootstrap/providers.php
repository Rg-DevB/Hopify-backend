<?php

use App\Providers\AppServiceProvider;
use App\Providers\ModuleServiceProvider;
use App\Providers\TenancyServiceProvider;

return [
    AppServiceProvider::class,
    TenancyServiceProvider::class,

    // Auto-discovers and registers every module provider found in
    // app/Modules/<Module>/<Module>ServiceProvider.php
    ModuleServiceProvider::class,
];
