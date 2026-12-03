<?php

declare(strict_types=1);

namespace App\Modules\Foundation;

use App\Modules\Foundation\Repositories\DepartmentRepository;
use App\Modules\Foundation\Repositories\DepartmentRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class FoundationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            DepartmentRepositoryInterface::class,
            DepartmentRepository::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/Routes/api.php');
    }
}
