<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Finder\Finder;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $modulesPath = app_path('Modules');

        if (! is_dir($modulesPath)) {
            return;
        }

        $finder = new Finder();
        $finder->directories()->in($modulesPath)->depth(0);

        foreach ($finder as $moduleDir) {
            $moduleName = $moduleDir->getFilename();
            $providerClass = "App\\Modules\\{$moduleName}\\{$moduleName}ServiceProvider";

            if (class_exists($providerClass)) {
                $this->app->register($providerClass);
            }
        }
    }

    public function boot(): void
    {
        // Module models keep their factories inside the module:
        // App\Modules\<Module>\Models\<Model>
        //   -> App\Modules\<Module>\Database\Factories\<Model>Factory
        Factory::guessFactoryNamesUsing(function (string $modelName): string {
            if (preg_match('/^App\\\\Modules\\\\([^\\\\]+)\\\\Models\\\\([^\\\\]+)$/', $modelName, $matches)) {
                $moduleFactory = "App\\Modules\\{$matches[1]}\\Database\\Factories\\{$matches[2]}Factory";

                if (class_exists($moduleFactory)) {
                    return $moduleFactory;
                }
            }

            return 'Database\\Factories\\' . class_basename($modelName) . 'Factory';
        });
    }
}
