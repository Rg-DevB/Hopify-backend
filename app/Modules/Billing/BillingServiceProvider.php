<?php

declare(strict_types=1);

namespace App\Modules\Billing;

use App\Modules\Billing\Repositories\InvoiceRepository;
use App\Modules\Billing\Repositories\InvoiceRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class BillingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            InvoiceRepositoryInterface::class,
            InvoiceRepository::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/Routes/api.php');
    }
}
