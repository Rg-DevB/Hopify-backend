<?php

declare(strict_types=1);

namespace App\Modules\Hr;

use App\Modules\Hr\Repositories\EmployeeRepository;
use App\Modules\Hr\Repositories\EmployeeRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class HrServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            EmployeeRepositoryInterface::class,
            EmployeeRepository::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/Routes/api.php');
    }
}
