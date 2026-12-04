<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy;

use App\Modules\Pharmacy\Repositories\MedicationInventoryRepository;
use App\Modules\Pharmacy\Repositories\MedicationInventoryRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class PharmacyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            MedicationInventoryRepositoryInterface::class,
            MedicationInventoryRepository::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/Routes/api.php');
    }
}
